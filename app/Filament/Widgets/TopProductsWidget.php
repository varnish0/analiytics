<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TopProductsWidget extends BaseWidget
{
    protected static ?string $heading = 'Top productos · últimos 7 días (vistas, ATC, compras)';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $since = now()->subDays(7);
        $productType = (new Product())->getMorphClass();

        return $table
            ->query(
                Product::query()
                    ->selectRaw('products.*')
                    ->selectSub(
                        Analytic::query()->where('event', Analytic::EVENT_PRODUCT_VIEW)
                            ->where('trackable_type', $productType)
                            ->whereColumn('trackable_id', 'products.id')
                            ->where('created_at', '>=', $since)
                            ->selectRaw('COUNT(*)'),
                        'views_7d',
                    )
                    ->selectSub(
                        Analytic::query()->where('event', Analytic::EVENT_ADD_TO_CART)
                            ->where('trackable_type', $productType)
                            ->whereColumn('trackable_id', 'products.id')
                            ->where('created_at', '>=', $since)
                            ->selectRaw('COUNT(*)'),
                        'atc_7d',
                    )
                    ->selectSub(
                        Analytic::query()->where('event', Analytic::EVENT_PURCHASE)
                            ->where('created_at', '>=', $since)
                            ->whereExists(function ($q) {
                                $q->from('order_items')
                                    ->whereColumn('order_items.order_id', 'analytics.trackable_id')
                                    ->whereColumn('order_items.product_id', 'products.id');
                            })
                            ->selectRaw('COUNT(*)'),
                        'purchases_7d',
                    )
                    ->orderByDesc('views_7d')
                    ->limit(10),
            )
            ->columns([
                TextColumn::make('name')->label('Producto')->searchable(),
                TextColumn::make('price')->money('EUR'),
                TextColumn::make('views_7d')->label('Vistas')->numeric()->sortable(),
                TextColumn::make('atc_7d')->label('ATC')->numeric()->sortable(),
                TextColumn::make('purchases_7d')->label('Compras')->numeric()->sortable(),
                TextColumn::make('atc_rate')->label('ATC %')
                    ->formatStateUsing(function ($state, Product $r) {
                        $v = (int) ($r->views_7d ?? 0);
                        return $v > 0 ? round(((int) $r->atc_7d / $v) * 100, 1).' %' : '—';
                    }),
            ])
            ->paginated(false);
    }
}
