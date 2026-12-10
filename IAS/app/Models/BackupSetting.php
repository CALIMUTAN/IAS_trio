<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupSetting extends Model
{
    protected $connection = 'backup';

    protected $table = 'backup_settings';

    protected $fillable = [
        'id',
        'enabled',
        'frequency',
        'backup_time',
        'day_of_week',
        'day_of_month',
        'retention_days',
        'timezone',
        'last_backup_at',
        'next_backup_at',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'day_of_week' => 'integer',
        'day_of_month' => 'integer',
        'retention_days' => 'integer',
        'last_backup_at' => 'datetime',
        'next_backup_at' => 'datetime',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'enabled' => false,
                'frequency' => 'daily',
                'backup_time' => '22:00:00',
                'day_of_week' => null,
                'day_of_month' => null,
                'retention_days' => 30,
                'timezone' => 'Asia/Manila',
            ]
        );
    }
}
