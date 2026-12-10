<?php

namespace App\Http\Controllers;
use App\Models\BackupSetting;
use App\Services\BackupService;
use App\Services\BackupScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use SQLite3;
use RuntimeException;
use Throwable;

class BackupController extends Controller
{
    private function initialize(): void
    {
        File::ensureDirectoryExists(database_path('backups'));

        $path = database_path('backup_history.sqlite');

        if (!File::exists($path)) {
            File::put($path, '');
        }

        DB::connection('backup')->statement("
            CREATE TABLE IF NOT EXISTS backups (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                filename TEXT NOT NULL UNIQUE,
                size INTEGER NOT NULL,
                created_by TEXT NOT NULL,
                type TEXT NOT NULL DEFAULT 'manual',
                checksum TEXT NOT NULL,
                created_at TEXT NOT NULL
            )
        ");
    }

   public function index(BackupService $backupService)
{
    $settings = BackupSetting::current();

    $backups = collect(File::files($backupService->directory()))
        ->filter(function ($file) {
            return strtolower($file->getExtension()) === 'sqlite';
        })
        ->map(function ($file) {
            return [
                'name' => $file->getFilename(),
                'date' => Carbon::createFromTimestamp(
                    $file->getMTime(),
                    'Asia/Manila'
                ),
                'size' => number_format(
                    $file->getSize() / 1024,
                    2
                ) . ' KB',
            ];
        })
        ->sortByDesc('date')
        ->values();

    return view('backups.index', compact('backups', 'settings'));
}
   
    public function store(BackupService $backupService)
    {
        try {
            $backupService->create(
                'manual',
                auth()->id()
            );

            return back()->with(
                'status',
                'Backup created successfully.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'backup' => 'Unable to create database backup.',
            ]);
        }
    }

    public function updateSettings(
    Request $request,
    BackupScheduleService $scheduleService
) {
    $validated = $request->validate([
        'enabled' => ['required', 'boolean'],
        'frequency' => ['required', 'in:daily,weekly,monthly'],
        'backup_time' => ['required', 'date_format:H:i'],
        'day_of_week' => ['nullable', 'required_if:frequency,weekly', 'integer', 'between:0,6'],
        'day_of_month' => ['nullable', 'required_if:frequency,monthly', 'integer', 'between:1,31'],
        'retention_days' => ['required', 'in:7,15,30,60,90,forever'],
    ]);

    try {
        $settings = BackupSetting::current();

        $settings->update([
            'enabled' => $request->boolean('enabled'),
            'frequency' => $validated['frequency'],
            'backup_time' => $validated['backup_time'] . ':00',
            'day_of_week' => $validated['frequency'] === 'weekly'
                ? $validated['day_of_week']
                : null,
            'day_of_month' => $validated['frequency'] === 'monthly'
                ? $validated['day_of_month']
                : null,
            'retention_days' => $validated['retention_days'] === 'forever'
                ? null
                : (int) $validated['retention_days'],
           'timezone' => 'Asia/Manila',
        ]);

        $scheduleService->refreshNextRun($settings);

        return back()->with(
            'status',
            'Automatic backup settings updated successfully.'
        );

    } catch (Throwable $e) {
        report($e);

        return back()->withErrors([
            'backup' => 'Unable to update automatic backup settings.',
        ]);
    }
}

    private function validateBackup(string $path): void
{
    $database = new SQLite3($path, SQLITE3_OPEN_READONLY);
    $database->enableExceptions(true);

    try {
        $database->exec('PRAGMA trusted_schema = OFF');

        if ($database->querySingle('PRAGMA integrity_check') !== 'ok') {
            throw new RuntimeException('Invalid database integrity.');
        }

        $requiredTables = [
            'users',
            'items',
            'categories',
            'activity_logs',
            'audit_logs',
            'migrations',
        ];

        foreach ($requiredTables as $table) {
            $exists = $database->querySingle(
                "SELECT COUNT(*) FROM sqlite_master
                 WHERE type = 'table' AND name = '$table'"
            );

            if (!$exists) {
                throw new RuntimeException(
                    "Required table missing: $table"
                );
            }
        }
    } finally {
        $database->close();
    }
}
       private function findBackup(int $id)
    {
        $this->initialize();

        $backup = DB::connection('backup')
            ->table('backups')
            ->where('id', $id)
            ->first();

        abort_unless($backup, 404);

        return $backup;
    }

    public function download(int $backup)
    {
        $record = $this->findBackup($backup);

        $path = database_path('backups/' . $record->filename);

        abort_unless(File::isFile($path), 404, 'Backup file not found.');

        if (hash_file('sha256', $path) !== $record->checksum) {
            return back()->with('error', 'Backup integrity check failed.');
        }

        return response()->download($path);
    }

    public function destroy(int $backup)
    {
        $record = $this->findBackup($backup);

        $path = database_path('backups/' . $record->filename);

        try {
            if (File::exists($path) && !File::delete($path)) {
                throw new RuntimeException('Unable to delete backup file.');
            }

            DB::connection('backup')
                ->table('backups')
                ->where('id', $backup)
                ->delete();

            return back()->with('success', 'Backup deleted successfully.');

        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to delete backup.');
        }
    }
    public function upload(Request $request)
{
    $request->validate([
        'backup_file' => ['required', 'file', 'max:51200'],
    ]);

    $this->initialize();

    $file = $request->file('backup_file');

    if (strtolower($file->getClientOriginalExtension()) !== 'sqlite') {
        return back()->with('error', 'Only SQLite files are allowed.');
    }

    $filename = 'uploaded_' . now()->format('Y-m-d_His')
        . '_' . Str::random(8) . '.sqlite';

    $destination = database_path('backups/' . $filename);

    try {
        $file->move(database_path('backups'), $filename);

        $this->validateBackup($destination);

        $checksum = hash_file('sha256', $destination);

        if ($checksum === false) {
            throw new RuntimeException('Checksum generation failed.');
        }

        DB::connection('backup')->table('backups')->insert([
            'filename'   => $filename,
            'size'       => File::size($destination),
            'created_by' => auth()->user()->name,
            'type'       => 'uploaded',
            'checksum'   => $checksum,
            'created_at' => now()->toDateTimeString(),
        ]);

        return back()->with('success', 'Backup uploaded successfully.');

    } catch (Throwable $e) {
        File::delete($destination);

        report($e);

        return back()->with(
            'error',
            'Invalid or incompatible SQLite backup file.'
        );
    }
}
}