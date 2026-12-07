<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'action'])]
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
        return $this->belongsTo(User::class);
    }

    public static function record(string $action): void
    {
        static::create(['user_id' => auth()->id(), 'action' => $action]);
    }
}