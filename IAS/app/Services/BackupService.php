<?php

namespace App\Services;

use App\Models\BackupHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class BackupService
{
    public function directory(): string
    {
        $directory = storage_path('app/backups');

        File::ensureDirectoryExists($directory);

        return $directory;
    }

    public function create(
        string $type = 'manual',
        ?int $userId = null,
        ?Carbon $scheduledFor = null
    ): BackupHistory {
        if (!in_array($type, ['manual', 'automatic', 'safety'], true)) {
            throw new RuntimeException('Invalid backup type.');
        }

        $timestamp = now('Asia/Manila')->format('Y-m-d_H-i-s');

        $suffix = match ($type) {
            'automatic' => '_automatic',
            'safety' => '_pre-restore',
            default => '',
        };

        $filename = 'backup_' . $timestamp . $suffix . '.sqlite';

        $directory = $this->directory();

        $target = $directory . DIRECTORY_SEPARATOR . $filename;

        if (File::exists($target)) {
            throw new RuntimeException(
                'A backup with this filename already exists. Please try again.'
            );
        }

        $temporary = $directory . DIRECTORY_SEPARATOR
            . Str::uuid() . '.tmp';

        $history = BackupHistory::create([
            'filename' => $filename,
            'type' => $type,
            'status' => 'pending',
            'created_by' => $userId,
            'scheduled_for' => $scheduledFor,
        ]);

        try {
            $connection = DB::connection('sqlite');

            $connection->statement(
                'VACUUM INTO ' . $connection->getPdo()->quote($temporary)
            );

            if (!File::exists($temporary) || File::size($temporary) === 0) {
                throw new RuntimeException('Backup file was not created correctly.');
            }

            if (File::exists($target)) {
                throw new RuntimeException('Backup filename already exists.');
            }

            if (!File::move($temporary, $target)) {
                throw new RuntimeException('Unable to finalize backup file.');
            }

            $history->update([
                'status' => 'success',
                'file_size' => File::size($target),
                'completed_at' => now(),
            ]);

            return $history;

        } catch (Throwable $e) {
            if (File::exists($temporary)) {
                File::delete($temporary);
            }

            $history->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            throw $e;
        }
    }
}
