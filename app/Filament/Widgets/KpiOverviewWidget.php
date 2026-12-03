<?php

namespace App\Filament\Widgets;

use App\Models\ActiveSession;
use App\Models\Analytic;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KpiOverviewWidget extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $since = now()->subDays(7);

        $sessions = ActiveSession::query()->where('last_seen_at', '>=', $since)->count();
        $activeNow = ActiveSession::query()->where('last_seen_at', '>=', now()->subMinute())->count();

        $productViews = Analytic::query()->where('event', Analytic::EVENT_PRODUCT_VIEW)->where('created_at', '>=', $since)->count();
        $addToCarts = Analytic::query()->where('event', Analytic::EVENT_ADD_TO_CART)->where('created_at', '>=', $since)->count();
        $purchases = Analytic::query()->where('event', Analytic::EVENT_PURCHASE)->where('created_at', '>=', $since)->count();

        $atcRate = $productViews > 0 ? round(($addToCarts / $productViews) * 100, 1) : 0;
        $conversionRate = $sessions > 0 ? round(($purchases / $sessions) * 100, 2) : 0;

        $checkoutStarts = Analytic::query()->where('event', Analytic::EVENT_CHECKOUT_START)->where('created_at', '>=', $since)->count();
        $abandonment = $checkoutStarts > 0 ? round((($checkoutStarts - $purchases) / $checkoutStarts) * 100, 1) : 0;

        $revenue = Order::query()->where('created_at', '>=', $since)->where('payment_status', 'paid')->sum('total');
        $aov = $purchases > 0 ? round($revenue / $purchases, 2) : 0;

        $avgDuration = ActiveSession::query()->where('last_seen_at', '>=', $since)->avg('duration_seconds');

        return [
            Stat::make('Sesiones activas ahora', $activeNow)
                ->description('Última actividad hace < 60s')
                ->color($activeNow > 0 ? 'success' : 'gray'),

            Stat::make('Ingresos 7d', number_format((float) $revenue, 2, ',', '.').' €')
                ->description($purchases.' pedidos · AOV '.number_format($aov, 2, ',', '.').' €')
                ->color('success'),

            Stat::make('Conversion rate 7d', $conversionRate.' %')
                ->description('Pedidos / sesiones')
                ->color('info'),

            Stat::make('Add-to-cart rate', $atcRate.' %')
                ->description($addToCarts.' ATC sobre '.$productViews.' vistas de ficha')
                ->color('warning'),

            Stat::make('Cart abandonment', $abandonment.' %')
                ->description($checkoutStarts.' checkouts iniciados')
                ->color($abandonment > 60 ? 'danger' : 'warning'),

            Stat::make('Tiempo medio sesión', gmdate('i:s', (int) $avgDuration))
                ->description($sessions.' sesiones los últimos 7 días')
                ->color('primary'),
        ];
    }
}
