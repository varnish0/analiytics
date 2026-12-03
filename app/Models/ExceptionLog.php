<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'class',
    'message',
    'file',
    'line',
    'trace',
    'url',
    'method',
    'user_id',
    'session_id',
    'ip_address',
    'user_agent',
    'context',
    'resolved_at',
])]
class ExceptionLog extends Model
{
    protected $table = 'exceptions';

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
