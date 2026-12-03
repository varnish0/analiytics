<?php

namespace App\Support;

use App\Models\Analytic;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Throwable;

class AnalyticsRecorder
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function record(
        string $event,
        ?Request $request = null,
        ?Model $trackable = null,
        array $metadata = [],
    ): ?Analytic {
        $request ??= request();

        try {
            return Analytic::create([
                'event' => $event,
                'user_id' => $request->user()?->id,
                'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                'trackable_type' => $trackable?->getMorphClass(),
                'trackable_id' => $trackable?->getKey(),
                'metadata' => $metadata ?: null,
                'url' => substr((string) $request->fullUrl(), 0, 1024),
                'referrer' => substr((string) $request->headers->get('referer', ''), 0, 1024) ?: null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (Throwable) {
            return null;
        }
    }
}
