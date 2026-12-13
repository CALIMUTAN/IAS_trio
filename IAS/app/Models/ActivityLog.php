<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'action',
    'category',
    'description',
    'ip_address',
    'user_agent',
])]
class ActivityLog extends Model
{
    /**
     * The action text is stored encrypted (AES-256-CBC) and decrypted
     * automatically when read, so the activity pages need no changes.
     */
    protected function casts(): array
    {
        return [
            'action' => 'encrypted',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * General system activity.
     */
    public static function record(
        string $action,
        ?string $description = null
    ): void {
        static::write(
            $action,
            'activity',
            auth()->id(),
            $description
        );
    }

    /**
     * Inventory activities.
     */
    public static function recordInventory(
        string $action,
        string $description
    ): void {
        static::write(
            $action,
            'inventory',
            auth()->id(),
            $description
        );
    }

    /**
     * Authentication activities.
     */
    public static function recordAuth(
        string $action,
        ?int $userId,
        ?string $description = null
    ): void {
        static::write(
            $action,
            'auth',
            $userId,
            $description
        );
    }

    /**
     * Save activity information to the database.
     */
    protected static function write(
        string $action,
        string $category,
        ?int $userId,
        ?string $description
    ): void {
        static::create([
            'user_id'     => $userId,
            'action'      => $action,
            'category'    => $category,
            'description' => $description,
            'ip_address'  => request()->ip(),
            'user_agent'  => substr(
                (string) request()->userAgent(),
                0,
                255
            ),
        ]);
    }

    /**
     * Get a readable browser name.
     */
    protected function browser(): Attribute
    {
        return Attribute::get(function () {
            $ua = (string) $this->user_agent;

            return match (true) {
                $ua === ''                    => '—',
                str_contains($ua, 'Edg/')     => 'Edge',
                str_contains($ua, 'OPR/')     => 'Opera',
                str_contains($ua, 'Chrome/')  => 'Chrome',
                str_contains($ua, 'Firefox/') => 'Firefox',
                str_contains($ua, 'Safari/')  => 'Safari',
                default                       => 'Other',
            };
        });
    }
}
