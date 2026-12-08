<?php

namespace App\Http\Controllers;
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

    public function index()
    {
        $this->initialize();

        $backups = DB::connection('backup')
            ->table('backups')
            ->orderByDesc('id')
            ->get();

        return view('backup', compact('backups'));
    }

    public function store()
    {
        $this->initialize();

        $filename = 'backup_' . now()->format('Y-m-d_His')
            . '_' . Str::random(8) . '.sqlite';

        $destination = database_path('backups/' . $filename);

        $source = null;
        $backup = null;

        try {
            $source = new SQLite3(
                DB::connection('sqlite')->getDatabaseName(),
                SQLITE3_OPEN_READONLY
            );

            $backup = new SQLite3($destination);

            $source->enableExceptions(true);
            $backup->enableExceptions(true);

            $source->busyTimeout(5000);
            $backup->busyTimeout(5000);

            if (!$source->backup($backup)) {
                throw new RuntimeException('Backup failed.');
            }

            if ($backup->querySingle('PRAGMA integrity_check') !== 'ok') {
                throw new RuntimeException('Backup integrity check failed.');
            }

            $backup->close();
            $backup = null;

            $source->close();
            $source = null;

            $checksum = hash_file('sha256', $destination);

            if ($checksum === false) {
                throw new RuntimeException('Checksum generation failed.');
            }

            DB::connection('backup')->table('backups')->insert([
                'filename'   => $filename,
                'size'       => File::size($destination),
                'created_by' => auth()->user()->name,
                'type'       => 'manual',
                'checksum'   => $checksum,
                'created_at' => now()->toDateTimeString(),
            ]);

            return back()->with('success', 'Backup created successfully.');

        } catch (Throwable $e) {
            $backup?->close();
            $source?->close();

            File::delete($destination);

            report($e);

            return back()->with('error', 'Unable to create database backup.');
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