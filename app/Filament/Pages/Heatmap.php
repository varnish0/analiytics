<?php

namespace App\Filament\Pages;

use App\Models\Analytic;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Heatmap extends Page
{
    protected string $view = 'filament.pages.heatmap';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static ?string $title = 'Mapa de calor';

    protected static ?string $navigationLabel = 'Mapa de calor';

    protected static string|\UnitEnum|null $navigationGroup = 'Analíticas';

    protected static ?int $navigationSort = 21;

    public ?string $urlPath = null;

    public string $range = '7';

    /**
     * @return array<int, array{url: string, label: string, clicks: int}>
     */
    public function getUrls(): array
    {
        return Analytic::query()
            ->where('event', 'heatmap_click')
            ->where('created_at', '>=', now()->subDays((int) $this->range))
            ->whereNotNull('url')
            ->selectRaw('url, count(*) as clicks')
            ->groupBy('url')
            ->orderByDesc('clicks')
            ->limit(30)
            ->get()
            ->map(function ($row) {
                $parsed = parse_url($row->url);
                $path = ($parsed['path'] ?? '/').(isset($parsed['query']) ? '?'.$parsed['query'] : '');

                return [
                    'url' => $row->url,
                    'label' => $path,
                    'clicks' => (int) $row->clicks,
                ];
            })
            ->toArray();
    }

    /**
     * @return array<int, array{x: float, y: float, w: int, h: int}>
     */
    public function getPoints(): array
    {
        if ($this->urlPath === null) {
            return [];
        }

        return Analytic::query()
            ->where('event', 'heatmap_click')
            ->where('url', $this->urlPath)
            ->where('created_at', '>=', now()->subDays((int) $this->range))
            ->whereNotNull('metadata')
            ->get(['metadata'])
            ->map(function ($row) {
                $data = $row->metadata ?: [];

                return [
                    'x' => (float) ($data['rel_x'] ?? 0),
                    'y' => (float) ($data['rel_y'] ?? 0),
                    'w' => (int) ($data['viewport_width'] ?? 0),
                    'h' => (int) ($data['viewport_height'] ?? 0),
                ];
            })
            ->filter(fn ($p) => $p['x'] > 0 && $p['y'] > 0)
            ->values()
            ->toArray();
    }
}
