<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Number;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    // Only file names created by this controller are accepted
    private const PATTERN = '/^backup_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}(_pre-restore)?\.sqlite$/';

    public function index(): View
    {
        $backups = collect(File::files($this->dir()))
            ->filter(fn ($f) => preg_match(self::PATTERN, $f->getFilename()))
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => Number::fileSize($f->getSize()),
                'date' => Carbon::createFromTimestamp($f->getMTime()),
                'auto' => str_contains($f->getFilename(), '_pre-restore'),
            ])
            ->sortByDesc('date')
            ->values();

        return view('backups.index', compact('backups'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $name = $this->makeBackup();
        } catch (\Throwable $e) {
            return back()->withErrors(['backup' => 'Backup failed: ' . $e->getMessage()]);
        }

        $this->log($request, 'Backup created', $name);

        return back()->with('status', "Backup created: {$name}");
    }

    public function download(string $file): BinaryFileResponse
    {
        return response()->download($this->path($file));
    }

    public function restore(Request $request, string $file): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']]);

        if (! Hash::check($request->password, $request->user()->password)) {
            return back()->withErrors(['password' => 'Incorrect password. Restore cancelled.']);
        }

        $path = $this->path($file);

        try {
            // Safety copy of the current data before overwriting it
            $this->makeBackup('_pre-restore');

            $db = $this->dbPath();
            DB::disconnect();
            File::delete([$db . '-wal', $db . '-shm']);
            File::copy($path, $db);
        } catch (\Throwable $e) {
            return back()->withErrors(['backup' => 'Restore failed: ' . $e->getMessage()]);
        }

        $this->log($request, 'Backup restored', $file);

        return redirect()->route('dashboard')->with('status', "Database restored from {$file}");
    }

    public function destroy(Request $request, string $file): RedirectResponse
    {
        File::delete($this->path($file));
        $this->log($request, 'Backup deleted', $file);

        return back()->with('status', "Deleted {$file}");
    }

    /* ---------- helpers ---------- */

    private function dir(): string
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        return $dir;
    }

    private function dbPath(): string
    {
        $db = config('database.connections.' . config('database.default') . '.database');

        return realpath($db) ?: realpath(base_path($db)) ?: $db;
    }

    private function path(string $file): string
    {
        abort_unless(preg_match(self::PATTERN, $file), 404);

        $path = $this->dir() . DIRECTORY_SEPARATOR . $file;
        abort_unless(File::exists($path), 404);

        return $path;
    }

    private function makeBackup(string $suffix = ''): string
    {
        $name   = 'backup_' . now()->format('Y-m-d_H-i-s') . $suffix . '.sqlite';
        $target = $this->dir() . DIRECTORY_SEPARATOR . $name;

        try {
            // Consistent snapshot of the database
            DB::statement('VACUUM INTO ' . DB::connection()->getPdo()->quote($target));
        } catch (\Throwable $e) {
            File::copy($this->dbPath(), $target);
        }

        return $name;
    }

    private function log(Request $request, string $action, string $file): void
    {
        try {
            ActivityLog::create([
                'user_id'     => $request->user()->id,
                'category'    => 'backup',
                'action'      => $action,
                'description' => $file,
                'ip_address'  => $request->ip(),
                'browser'     => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // Logging must never break a backup or restore
        }
    }
}