<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'Zamówienia';

    protected static ?string $modelLabel = 'zamówienie';

    protected static ?string $pluralModelLabel = 'zamówienia';

    protected static string|UnitEnum|null $navigationGroup = 'Sklep';

    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return settings('enable_ecommerce', false);
    }

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManageOrders() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManageOrders() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManageOrders() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManageOrders() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return OrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
