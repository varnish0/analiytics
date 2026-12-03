<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'session_id',
    'user_id',
    'ip_address',
    'user_agent',
    'current_url',
    'referrer',
    'page_views',
    'duration_seconds',
    'started_at',
    'last_seen_at',
])]
class ActiveSession extends Model
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(int $staleSeconds = 60): bool
    {
        return $this->last_seen_at->diffInSeconds(now()) <= $staleSeconds;
    }
}
