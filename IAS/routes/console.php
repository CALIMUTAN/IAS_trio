<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\BackupSetting;
use App\Services\BackupService;
use App\Services\BackupScheduleService;
use Carbon\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $settings = BackupSetting::current();

    if (!$settings->enabled) {
        return;
    }

    $schedule = app(BackupScheduleService::class);

    if (!$settings->next_backup_at) {
        $schedule->refreshNextRun($settings);
        return;
    }

    $next = Carbon::parse(
        $settings->getRawOriginal('next_backup_at'),
        'UTC'
    );

    if (Carbon::now('UTC')->lt($next)) {
        return;
    }

    $service = app(BackupService::class);

    try {
        $service->create('automatic', null, $next);

        $settings->update([
            'last_backup_at' => Carbon::now('UTC'),
        ]);

    } catch (\Throwable $e) {
        report($e);
        return;

    } finally {
        $schedule->refreshNextRun($settings);
    }

    $service->cleanup($settings->retention_days);

})
->name('automatic-database-backup')
->everyMinute()
->withoutOverlapping();
