<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupHistory extends Model
{
    protected $connection = 'backup';

    protected $table = 'backup_histories';

    protected $fillable = [
        'filename',
        'type',
        'status',
        'file_size',
        'created_by',
        'error_message',
        'scheduled_for',
        'completed_at',
        'deleted_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'scheduled_for' => 'datetime',
        'completed_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}
