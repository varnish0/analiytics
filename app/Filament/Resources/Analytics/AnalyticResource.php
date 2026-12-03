<?php

namespace App\Filament\Resources\Analytics;

use App\Filament\Resources\Analytics\Pages\ManageAnalytics;
use App\Models\Analytic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnalyticResource extends Resource
{
    protected static ?string $model = Analytic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Eventos';

    protected static string|\UnitEnum|null $navigationGroup = 'Analíticas';

    protected static ?string $modelLabel = 'Evento';

    protected static ?string $pluralModelLabel = 'Eventos';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Cuando')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('event')->label('Evento')->badge()->searchable()->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        Analytic::EVENT_PURCHASE => 'success',
                        Analytic::EVENT_ADD_TO_CART, Analytic::EVENT_CHECKOUT_START => 'warning',
                        Analytic::EVENT_PRODUCT_VIEW, Analytic::EVENT_PRODUCT_IMPRESSION => 'info',
                        Analytic::EVENT_SEARCH_NO_RESULTS => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('user.email')->label('Usuario')->searchable()->placeholder('invitado'),
                TextColumn::make('session_id')->label('Sesión')->limit(10)->toggleable(),
                TextColumn::make('trackable_type')->label('Objeto')->formatStateUsing(
                    fn ($state) => $state ? class_basename($state) : '—',
                )->toggleable(),
                TextColumn::make('url')->limit(50)->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ip_address')->label('IP')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('event')->options(fn () => Analytic::query()
                    ->distinct()
                    ->pluck('event', 'event')
                    ->toArray()),
                Filter::make('today')->label('Hoy')
                    ->query(fn (Builder $q): Builder => $q->whereDate('created_at', today())),
                Filter::make('last_7d')->label('Últimos 7 días')
                    ->query(fn (Builder $q): Builder => $q->where('created_at', '>=', now()->subDays(7))),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAnalytics::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
