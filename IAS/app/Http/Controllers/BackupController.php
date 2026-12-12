<?php

namespace App\Http\Controllers;

use App\Models\BackupHistory;
use App\Models\BackupSetting;
use App\Services\BackupScheduleService;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use SQLite3;
use Throwable;

class BackupController extends Controller
{
    /**
     * List backups. Each item is a BackupHistory model with two extra
     * properties used by the view: ->date and ->formatted_size.
     */
    public function index(BackupService $backupService)
    {
        $settings = BackupSetting::current();

        $backups = BackupHistory::whereNull('deleted_at')
            ->latest()
            ->get()
            ->map(function (BackupHistory $backup) use ($backupService) {
                $path = $this->backupPath($backupService, $backup);

                $backup->date = $backup->completed_at ?? $backup->created_at;
                $backup->formatted_size = File::exists($path)
                    ? number_format(File::size($path) / 1024, 2) . ' KB'
                    : 'Unavailable';

                return $backup;
            });

        return view('backups.index', compact('backups', 'settings'));
    }

    public function store(BackupService $backupService)
    {
        try {
            $backupService->create('manual', auth()->id());

            return back()->with('success', 'Backup created successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to create database backup.');
        }
    }

    public function updateSettings(
        Request $request,
        BackupScheduleService $scheduleService
    ) {
        $validated = $request->validate([
            'enabled'        => ['required', 'boolean'],
            'frequency'      => ['required', 'in:daily,weekly,monthly'],
            'backup_time'    => ['required', 'date_format:H:i'],
            'day_of_week'    => ['nullable', 'required_if:frequency,weekly', 'integer', 'between:0,6'],
            'day_of_month'   => ['nullable', 'required_if:frequency,monthly', 'integer', 'between:1,31'],
            'retention_days' => ['required', 'in:7,15,30,60,90,forever'],
        ]);

        try {
            $settings = BackupSetting::current();

            $settings->update([
                'enabled'        => $request->boolean('enabled'),
                'frequency'      => $validated['frequency'],
                'backup_time'    => $validated['backup_time'] . ':00',
                'day_of_week'    => $validated['frequency'] === 'weekly'
                    ? $validated['day_of_week']
                    : null,
                'day_of_month'   => $validated['frequency'] === 'monthly'
                    ? $validated['day_of_month']
                    : null,
                'retention_days' => $validated['retention_days'] === 'forever'
                    ? null
                    : (int) $validated['retention_days'],
                'timezone'       => 'Asia/Manila',
            ]);

            $scheduleService->refreshNextRun($settings);

            return back()->with('success', 'Automatic backup settings updated successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to update automatic backup settings.');
        }
    }

    public function download(int $backup, BackupService $backupService)
    {
        $record = $this->findBackup($backup);

        abort_unless($record->status === 'success', 404);

        $path = $this->backupPath($backupService, $record);

        abort_unless(File::isFile($path), 404, 'Backup file not found.');

        return response()->download($path);
    }

    public function restore(
        Request $request,
        int $backup,
        BackupService $backupService
    ) {
        // Confirm the logged-in user's password (the field in the Restore form).
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($request->input('password'), $request->user()->password)) {
            return back()->with('error', 'Incorrect password. Restore cancelled.');
        }

        $record = $this->findBackup($backup);

        abort_unless($record->status === 'success', 404);

        $backupPath    = $this->backupPath($backupService, $record);
        $connection    = 'sqlite';
        $temporaryPath = null;

        try {
            $this->validateBackup($backupPath);

            $databasePath = $this->databasePath();

            // Safety backup of the current database before replacing it.
            $backupService->create('safety', auth()->id());

            $temporaryPath = $databasePath . '.restore';

            if (! File::copy($backupPath, $temporaryPath)) {
                throw new RuntimeException('Unable to prepare restore file.');
            }

            $this->validateBackup($temporaryPath);

            // Release the active SQLite connection before replacing the file.
            DB::disconnect($connection);
            DB::purge($connection);

            File::delete($databasePath . '-wal');
            File::delete($databasePath . '-shm');

            if (! File::move($temporaryPath, $databasePath)) {
                throw new RuntimeException('Unable to replace database.');
            }

            DB::purge($connection);
            DB::connection($connection)->getPdo();

            return redirect()
                ->route('backups.index')
                ->with('success', 'Database restored successfully. A safety backup was created.');
        } catch (Throwable $e) {
            report($e);

            if ($temporaryPath && File::exists($temporaryPath)) {
                File::delete($temporaryPath);
            }

            return back()->with(
                'error',
                'Database restore failed. Check storage/logs/laravel.log. '
                . 'If needed, recover from the safety backup.'
            );
        }
    }

    public function destroy(int $backup, BackupService $backupService)
    {
        $record = $this->findBackup($backup);

        try {
            $path = $this->backupPath($backupService, $record);

            if (File::exists($path) && ! File::delete($path)) {
                throw new RuntimeException('Unable to delete backup file.');
            }

            $record->update(['deleted_at' => now()]);

            return back()->with('success', 'Backup deleted successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to delete backup.');
        }
    }

    public function upload(Request $request, BackupService $backupService)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'max:51200'],
        ]);

        $file = $request->file('backup_file');

        if (strtolower($file->getClientOriginalExtension()) !== 'sqlite') {
            return back()->with('error', 'Only SQLite files are allowed.');
        }

        $filename = 'uploaded_'
            . now()->format('Y-m-d_His') . '_'
            . Str::random(8) . '.sqlite';

        $destination = $backupService->directory()
            . DIRECTORY_SEPARATOR
            . $filename;

        try {
            $file->move($backupService->directory(), $filename);

            $this->validateBackup($destination);

            BackupHistory::create([
                'filename'        => $filename,
                'type'            => 'manual',
                'status'          => 'success',
                'file_size'       => File::size($destination),
                'created_by'      => auth()->id(),
                'created_by_name' => auth()->user()->name,
                'created_by_role' => auth()->user()->role,
                'completed_at'    => now(),
            ]);

            return back()->with('success', 'Backup uploaded successfully.');
        } catch (Throwable $e) {
            File::delete($destination);

            report($e);

            return back()->with('error', 'Invalid or incompatible SQLite backup file.');
        }
    }

    /* ------------------------------------------------------------------ */
    /* Helpers                                                            */
    /* ------------------------------------------------------------------ */

    private function findBackup(int $id): BackupHistory
    {
        return BackupHistory::whereNull('deleted_at')->findOrFail($id);
    }

    /** Full path to a backup file. basename() blocks any "../" tricks. */
    private function backupPath(BackupService $backupService, BackupHistory $record): string
    {
        return $backupService->directory()
            . DIRECTORY_SEPARATOR
            . basename($record->filename);
    }

    /** Absolute path to the live SQLite database file. */
    private function databasePath(): string
    {
        $path = config('database.connections.sqlite.database');

        if (! $path || $path === ':memory:') {
            throw new RuntimeException('Invalid SQLite database path.');
        }

        if (! Str::startsWith($path, ['/', '\\'])
            && ! preg_match('/^[A-Za-z]:[\\\\\/]/', $path)) {
            $path = base_path($path);
        }

        if (! File::isFile($path)) {
            throw new RuntimeException('Current database file not found.');
        }

        return $path;
    }

    private function validateBackup(string $path): void
    {
        if (! File::isFile($path)) {
            throw new RuntimeException('Backup file does not exist.');
        }

        $database = new SQLite3($path, SQLITE3_OPEN_READONLY);
        $database->enableExceptions(true);

        try {
            if ($database->querySingle('PRAGMA integrity_check') !== 'ok') {
                throw new RuntimeException('Database integrity check failed.');
            }

            $requiredTables = [
                'users',
                'items',
                'categories',
                'activity_logs',
                'migrations',
            ];

            foreach ($requiredTables as $table) {
                $exists = $database->querySingle(
                    "SELECT COUNT(*) FROM sqlite_master
                     WHERE type = 'table' AND name = '{$table}'"
                );

                if (! $exists) {
                    throw new RuntimeException("Required table missing: {$table}");
                }
            }
        } finally {
            $database->close();
        }
    }
}