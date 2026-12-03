<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reference')->required()->disabled()->dehydrated(),
                Select::make('user_id')->label('Cliente')->relationship('user', 'name')->searchable()->preload(),
                TextInput::make('email')->email()->required(),
                TextInput::make('full_name')->label('Nombre completo')->required(),
                TextInput::make('phone')->label('Teléfono')->tel(),
                TextInput::make('shipping_address')->label('Dirección')->required()->columnSpanFull(),
                TextInput::make('shipping_city')->label('Ciudad')->required(),
                TextInput::make('shipping_postal_code')->label('CP')->required(),
                TextInput::make('shipping_country')->label('País')->required()->default('ES'),
                TextInput::make('subtotal')->required()->numeric()->prefix('€'),
                TextInput::make('shipping_cost')->label('Envío')->required()->numeric()->default(0)->prefix('€'),
                TextInput::make('tax')->label('IVA')->required()->numeric()->default(0)->prefix('€'),
                TextInput::make('total')->required()->numeric()->prefix('€'),
                Select::make('status')->label('Estado')->required()
                    ->options(array_combine(Order::STATUSES, Order::STATUSES)),
                Select::make('payment_status')->label('Estado del pago')->required()->options([
                    'unpaid' => 'Sin pagar',
                    'paid' => 'Pagado',
                    'refunded' => 'Reembolsado',
                ]),
                TextInput::make('payment_method')->label('Método de pago'),
                Textarea::make('notes')->label('Notas')->columnSpanFull()->rows(3),
                DateTimePicker::make('paid_at')->label('Pagado el'),
                DateTimePicker::make('shipped_at')->label('Enviado el'),
                DateTimePicker::make('delivered_at')->label('Entregado el'),
                DateTimePicker::make('cancelled_at')->label('Cancelado el'),
            ]);
    }
}
