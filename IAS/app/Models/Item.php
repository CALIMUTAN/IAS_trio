<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'category', 'serial_number', 'status', 'holder_id', 'location'])]
class Item extends Model
{
    public const STATUSES = [
        'in_stock'    => 'In stock',
        'checked_out' => 'Checked out',
        'repair'      => 'Repair',
    ];

    public function holder()
    {
        return $this->belongsTo(User::class, 'holder_id');
    }
}