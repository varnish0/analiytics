<?php

namespace App\Filament\Resources\ActiveSessions;

use App\Filament\Resources\ActiveSessions\Pages\ManageActiveSessions;
use App\Models\ActiveSession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ActiveSessionResource extends Resource
{
    protected static ?string $model = ActiveSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Sesiones';

    protected static string|\UnitEnum|null $navigationGroup = 'Analíticas';

    protected static ?string $modelLabel = 'Sesión';

    protected static ?string $pluralModelLabel = 'Sesiones';

    protected static ?int $navigationSort = 22;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('last_seen_at')->label('Última actividad')->dateTime('d/m/Y H:i:s')->sortable()
                    ->color(fn (ActiveSession $r) => $r->last_seen_at->diffInSeconds(now()) <= 60 ? 'success' : 'gray'),
                TextColumn::make('user.email')->label('Usuario')->placeholder('invitado')->searchable(),
                TextColumn::make('session_id')->label('Sesión')->limit(10)->copyable(),
                TextColumn::make('current_url')->label('URL actual')->limit(40)->tooltip(fn (ActiveSession $r): ?string => $r->current_url),
                TextColumn::make('page_views')->label('Páginas')->numeric()->sortable(),
                TextColumn::make('duration_seconds')->label('Duración')->sortable()
                    ->formatStateUsing(fn (int $state) => gmdate($state >= 3600 ? 'H:i:s' : 'i:s', $state)),
                TextColumn::make('ip_address')->label('IP')->toggleable(),
                TextColumn::make('started_at')->dateTime('d/m/Y H:i')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('live')->label('Activas ahora')
                    ->query(fn (Builder $q): Builder => $q->where('last_seen_at', '>=', now()->subMinute()))
                    ->default(),
            ])
            ->defaultSort('last_seen_at', 'desc')
            ->poll('10s');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageActiveSessions::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
