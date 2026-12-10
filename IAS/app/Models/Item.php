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
        'in_stock'     => 'In Stock',
        'out_of_stock' => 'Out of Stock',
        'repair'       => 'In Repair',
    ];

    /**
     * Attribute casts. serial_number is stored encrypted (AES-256-CBC).
     */
    protected function casts(): array
    {
        return [
            'serial_number' => 'encrypted',
        ];
    }

    /**
     * Keyed one-way hash of a serial number, used for exact search and
     * duplicate checks (encrypted columns can't be searched with SQL).
     */
    public static function blindIndex(string $value): string
    {
        return hash_hmac('sha256', mb_strtolower(trim($value)), config('app.key'));
    }

    /**
     * Keep serial_number_index in sync every time an item is saved.
     */
    protected static function booted(): void
    {
        static::saving(function (Item $item) {
            $item->serial_number_index = $item->serial_number
                ? static::blindIndex($item->serial_number)
                : null;
        });
    }

    /**
     * Get the category associated with the item.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}