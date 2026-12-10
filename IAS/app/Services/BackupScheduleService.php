<?php

namespace App\Services;

use App\Models\BackupSetting;
use Carbon\Carbon;
use InvalidArgumentException;

class BackupScheduleService
{
    public function nextRun(
        BackupSetting $settings,
        ?Carbon $from = null
    ): ?Carbon {
        if (!$settings->enabled) {
            return null;
        }

        $timezone = $settings->timezone ?: 'Asia/Manila';

        $now = $from
            ? $from->copy()->setTimezone($timezone)
            : Carbon::now($timezone);

        $time = explode(':', $settings->backup_time);

        $hour = (int) $time[0];
        $minute = (int) $time[1];

        $next = $now->copy()->setTime($hour, $minute, 0);

        switch ($settings->frequency) {
            case 'daily':
                if ($next->lte($now)) {
                    $next->addDay();
                }

                break;

            case 'weekly':
                $day = $settings->day_of_week ?? 0;

                $daysUntil = ($day - $next->dayOfWeek + 7) % 7;

                $next->addDays($daysUntil);

                if ($next->lte($now)) {
                    $next->addWeek();
                }

                break;

            case 'monthly':
                $day = $settings->day_of_month ?? 1;

                $next->day(min($day, $next->daysInMonth));

                if ($next->lte($now)) {
                    $next->startOfMonth()->addMonth();

                    $next->day(min($day, $next->daysInMonth));

                    $next->setTime($hour, $minute, 0);
                }

                break;

            default:
                throw new InvalidArgumentException(
                    'Invalid backup frequency.'
                );
        }

        return $next;
    }

    public function refreshNextRun(
        BackupSetting $settings
    ): void {
        $next = $this->nextRun($settings);

        $settings->update([
            'next_backup_at' => $next?->copy()->utc(),
        ]);
    }
}
