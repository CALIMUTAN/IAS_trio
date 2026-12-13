<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['user_id', 'action', 'description', 'auditable_type', 'auditable_id', 'ip_address'])]
class AuditLog extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    public static function record(string $action, ?string $description = null, $model = null): self
    {
        return static::create([
            'user_id'        => auth()->id(),
            'action'         => $action,
            'description'    => $description,
            'auditable_type' => $model?->getMorphClass(),
            'auditable_id'   => $model?->getKey(),
            'ip_address'     => request()->ip(),
        ]);
    }
}