<?php

namespace App\Http\Middleware;

use App\Models\ActiveSession;
use App\Models\Analytic;
use App\Support\AnalyticsRecorder;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackPageView
{
    public function __construct(private readonly AnalyticsRecorder $recorder) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldTrack($request, $response)) {
            return $response;
        }

        try {
            $this->recorder->record(Analytic::EVENT_PAGE_VIEW, $request);
            $this->touchActiveSession($request);
        } catch (Throwable) {
            // Never break the response for tracking errors.
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || ! $request->hasSession()) {
            return false;
        }

        if ($response->getStatusCode() >= 400) {
            return false;
        }

        $path = $request->path();

        return ! str_starts_with($path, 'api/')
            && ! str_starts_with($path, '_debugbar')
            && ! str_starts_with($path, 'livewire')
            && ! str_starts_with($path, 'admin');
    }

    private function touchActiveSession(Request $request): void
    {
        $sessionId = $request->session()->getId();
        $now = now();

        $session = ActiveSession::firstOrNew(['session_id' => $sessionId]);

        if (! $session->exists) {
            $session->started_at = $now;
            $session->page_views = 0;
        }

        $session->user_id = $request->user()?->id;
        $session->ip_address = $request->ip();
        $session->user_agent = $request->userAgent();
        $session->current_url = substr($request->fullUrl(), 0, 1024);
        $session->referrer = substr((string) $request->headers->get('referer', ''), 0, 1024) ?: null;
        $session->page_views = $session->page_views + 1;
        $session->duration_seconds = (int) $session->started_at->diffInSeconds($now);
        $session->last_seen_at = $now;
        $session->save();
    }
}
