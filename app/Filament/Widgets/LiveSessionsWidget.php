<?php

namespace App\Filament\Widgets;

use App\Models\ActiveSession;
use App\Models\Analytic;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LiveSessionsWidget extends BaseWidget
{
    protected ?string $pollingInterval = '10s';

    protected function getStats(): array
    {
        $activeNow = ActiveSession::query()->where('last_seen_at', '>=', now()->subMinute())->count();
        $last5m = ActiveSession::query()->where('last_seen_at', '>=', now()->subMinutes(5))->count();
        $lastHour = ActiveSession::query()->where('last_seen_at', '>=', now()->subHour())->count();

        $todayPurchases = Analytic::query()
            ->where('event', Analytic::EVENT_PURCHASE)
            ->whereDate('created_at', today())
            ->count();

        $searchesNoResults = Analytic::query()
            ->where('event', Analytic::EVENT_SEARCH_NO_RESULTS)
            ->whereDate('created_at', today())
            ->count();

        return [
            Stat::make('En vivo', $activeNow)
                ->description('< 60s')
                ->descriptionColor($activeNow > 0 ? 'success' : 'gray'),
            Stat::make('Últimos 5 min', $last5m),
            Stat::make('Última hora', $lastHour),
            Stat::make('Compras hoy', $todayPurchases)->color('success'),
            Stat::make('Búsquedas sin resultados hoy', $searchesNoResults)
                ->color($searchesNoResults > 0 ? 'warning' : 'gray'),
        ];
    }
}
