<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class FunnelChartWidget extends ChartWidget
{
    protected ?string $heading = 'Funnel de conversión · últimos 7 días';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $since = now()->subDays(7);

        $counts = Analytic::query()
            ->where('created_at', '>=', $since)
            ->selectRaw('event, count(*) as c')
            ->groupBy('event')
            ->pluck('c', 'event');

        $stages = [
            'Impresiones' => (int) $counts->get(Analytic::EVENT_PRODUCT_IMPRESSION, 0),
            'Fichas vistas' => (int) $counts->get(Analytic::EVENT_PRODUCT_VIEW, 0),
            'Añadidos al carrito' => (int) $counts->get(Analytic::EVENT_ADD_TO_CART, 0),
            'Checkouts iniciados' => (int) $counts->get(Analytic::EVENT_CHECKOUT_START, 0),
            'Compras' => (int) $counts->get(Analytic::EVENT_PURCHASE, 0),
        ];

        return [
            'datasets' => [[
                'label' => 'Eventos',
                'data' => array_values($stages),
                'backgroundColor' => [
                    'rgba(255, 42, 75, 0.9)',
                    'rgba(255, 42, 75, 0.75)',
                    'rgba(255, 42, 75, 0.6)',
                    'rgba(255, 42, 75, 0.45)',
                    'rgba(255, 42, 75, 0.3)',
                ],
                'borderWidth' => 0,
            ]],
            'labels' => array_keys($stages),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true]],
        ];
    }
}
