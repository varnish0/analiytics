<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SalesChartWidget extends ChartWidget
{
    protected ?string $heading = 'Ventas · últimos 30 días';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $start = Carbon::today()->subDays(29);

        $rows = Order::query()
            ->where('created_at', '>=', $start)
            ->where('payment_status', 'paid')
            ->selectRaw("DATE(created_at) as d, SUM(total) as revenue, COUNT(*) as orders")
            ->groupBy('d')
            ->pluck('revenue', 'd');

        $labels = [];
        $values = [];
        for ($i = 0; $i < 30; $i++) {
            $day = $start->copy()->addDays($i)->toDateString();
            $labels[] = Carbon::parse($day)->format('d/m');
            $values[] = (float) ($rows[$day] ?? 0);
        }

        return [
            'datasets' => [[
                'label' => 'Ingresos (€)',
                'data' => $values,
                'borderColor' => '#ff2a4b',
                'backgroundColor' => 'rgba(255, 42, 75, 0.15)',
                'fill' => true,
                'tension' => 0.35,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
