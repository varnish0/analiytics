<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\ManageProducts;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Productos';

    protected static string|\UnitEnum|null $navigationGroup = 'Catálogo';

    protected static ?string $modelLabel = 'Producto';

    protected static ?string $pluralModelLabel = 'Productos';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nombre')->required()->maxLength(255)->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', \Illuminate\Support\Str::slug((string) $state))),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Textarea::make('short_description')->label('Descripción corta')->rows(2)->columnSpanFull(),
                Textarea::make('description')->label('Descripción completa')->rows(6)->columnSpanFull(),
                TextInput::make('price')->label('Precio')->required()->numeric()->prefix('€')->minValue(0),
                TextInput::make('compare_at_price')->label('Precio tachado')->numeric()->prefix('€')->minValue(0),
                TextInput::make('stock')->required()->numeric()->default(0)->minValue(0),
                TextInput::make('sku')->label('SKU')->unique(ignoreRecord: true),
                Select::make('category_id')->label('Categoría')->relationship('category', 'name')->searchable()->preload(),
                FileUpload::make('main_image')->label('Imagen principal')->image()->directory('products'),
                KeyValue::make('attributes')->label('Atributos')->columnSpanFull(),
                Toggle::make('is_active')->label('Activo')->default(true),
                Toggle::make('is_featured')->label('Destacado'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('main_image')->label('')->circular(),
                TextColumn::make('name')->label('Nombre')->searchable()->sortable()->wrap(),
                TextColumn::make('category.name')->label('Categoría')->toggleable()->badge(),
                TextColumn::make('price')->money('EUR')->sortable(),
                TextColumn::make('stock')->numeric()->sortable()
                    ->color(fn ($state) => $state <= 0 ? 'danger' : ($state < 5 ? 'warning' : 'success')),
                TextColumn::make('sku')->label('SKU')->searchable()->toggleable(),
                IconColumn::make('is_active')->label('Activo')->boolean(),
                IconColumn::make('is_featured')->label('Destacado')->boolean(),
                TextColumn::make('created_at')->dateTime('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_active')->label('Activo'),
                TernaryFilter::make('is_featured')->label('Destacado'),
            ])
            ->recordActions([
                EditAction::make(),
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
            'index' => ManageProducts::route('/'),
        ];
    }
}
