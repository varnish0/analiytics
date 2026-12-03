<?php

namespace App\Http\Controllers;

use App\Models\ActiveSession;
use App\Models\Analytic;
use App\Support\AnalyticsRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    private const ALLOWED_EVENTS = [
        Analytic::EVENT_CLICK,
        Analytic::EVENT_PRODUCT_IMPRESSION,
        'heatmap_click',
        'time_on_page',
        'scroll_depth',
        'form_focus',
        'outbound_click',
    ];

    public function __construct(private readonly AnalyticsRecorder $recorder) {}

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'event' => ['required', 'string', 'max:64'],
            'url' => ['nullable', 'string', 'max:1024'],
            'metadata' => ['nullable', 'array'],
            'metadata.*' => ['nullable'],
        ]);

        if (! in_array($data['event'], self::ALLOWED_EVENTS, true)) {
            return response()->json(['ok' => false, 'reason' => 'event_not_allowed'], 422);
        }

        $this->recorder->record(
            event: $data['event'],
            request: $request,
            metadata: $data['metadata'] ?? [],
        );

        return response()->json(['ok' => true]);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        if (! $request->hasSession()) {
            return response()->json(['ok' => false], 422);
        }

        $sessionId = $request->session()->getId();
        $now = now();

        $session = ActiveSession::firstOrNew(['session_id' => $sessionId]);
        if (! $session->exists) {
            $session->started_at = $now;
            $session->page_views = 1;
        }

        $session->user_id = $request->user()?->id;
        $session->ip_address = $request->ip();
        $session->user_agent = $request->userAgent();
        $session->current_url = substr($request->input('url', (string) $request->fullUrl()), 0, 1024);
        $session->duration_seconds = (int) $session->started_at->diffInSeconds($now);
        $session->last_seen_at = $now;
        $session->save();

        return response()->json([
            'ok' => true,
            'duration' => $session->duration_seconds,
        ]);
    }
}
