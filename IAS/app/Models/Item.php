<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'category_id',
    'serial_number',
    'quantity',
    'status',
    'location',
])]
class Item extends Model
{
    public const STATUSES = [
        'in_stock' => 'In Stock',
        'out_of_stock' => 'Out of Stock',
        'repair' => 'In Repair',
    ];

    /**
     * Get the category associated with the item.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
