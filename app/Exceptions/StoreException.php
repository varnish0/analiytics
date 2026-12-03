<?php

namespace App\Exceptions;

use App\Models\ExceptionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class StoreException
{
    public static function record(Throwable $exception): void
    {
        $request = request();

        try {
            DB::table('exceptions')->insert([
                'class' => $exception::class,
                'message' => (string) $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
                'url' => substr((string) $request?->fullUrl(), 0, 1024),
                'method' => $request?->method(),
                'user_id' => Auth::id(),
                'session_id' => $request?->hasSession() ? $request->session()->getId() : null,
                'ip_address' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
                'context' => json_encode([
                    'input' => $request?->except(['password', 'password_confirmation', '_token']),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable) {
            // Swallow: never let the logger itself crash the error pipeline.
        }
    }
}
