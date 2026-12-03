<?php

namespace App\Filament\Resources\ExceptionLogs;

use App\Filament\Resources\ExceptionLogs\Pages\ManageExceptionLogs;
use App\Models\ExceptionLog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExceptionLogResource extends Resource
{
    protected static ?string $model = ExceptionLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBugAnt;

    protected static ?string $navigationLabel = 'Excepciones';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistema';

    protected static ?string $modelLabel = 'Excepción';

    protected static ?string $pluralModelLabel = 'Excepciones';

    protected static ?int $navigationSort = 50;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::whereNull('resolved_at')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Cuando')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('class')->label('Clase')->searchable()
                    ->formatStateUsing(fn ($state) => class_basename($state))->badge()->color('danger'),
                TextColumn::make('message')->label('Mensaje')->limit(70)->searchable()->tooltip(fn ($record) => $record->message),
                TextColumn::make('url')->label('URL')->limit(40)->toggleable(),
                TextColumn::make('user.email')->label('Usuario')->placeholder('—')->toggleable(),
                IconColumn::make('resolved_at')->label('Resuelto')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('resolved_at')
                    ->label('Estado')
                    ->placeholder('Todas')
                    ->trueLabel('Resueltas')
                    ->falseLabel('Pendientes')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNotNull('resolved_at'),
                        false: fn (Builder $q) => $q->whereNull('resolved_at'),
                    ),
            ])
            ->recordActions([
                Action::make('resolve')
                    ->label('Marcar resuelta')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->visible(fn (ExceptionLog $r): bool => $r->resolved_at === null)
                    ->action(fn (ExceptionLog $r) => $r->update(['resolved_at' => now()])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageExceptionLogs::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
