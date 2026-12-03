<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->label('Ref.')->searchable()->copyable(),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('full_name')->label('Cliente')->searchable(),
                TextColumn::make('email')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('total')->money('EUR')->sortable()->weight('bold'),
                TextColumn::make('status')->label('Estado')->badge()->color(fn (string $state): string => match ($state) {
                    Order::STATUS_PENDING => 'warning',
                    Order::STATUS_PAID, Order::STATUS_PROCESSING => 'info',
                    Order::STATUS_SHIPPED => 'primary',
                    Order::STATUS_DELIVERED => 'success',
                    Order::STATUS_CANCELLED => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('payment_status')->label('Pago')->badge()->color(
                    fn (string $state): string => $state === 'paid' ? 'success' : 'warning',
                ),
                TextColumn::make('shipping_city')->label('Ciudad')->toggleable(),
                TextColumn::make('paid_at')->dateTime('d/m/Y')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('shipped_at')->dateTime('d/m/Y')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->options(array_combine(Order::STATUSES, Order::STATUSES)),
                SelectFilter::make('payment_status')->label('Pago')->options([
                    'unpaid' => 'Sin pagar',
                    'paid' => 'Pagado',
                    'refunded' => 'Reembolsado',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
