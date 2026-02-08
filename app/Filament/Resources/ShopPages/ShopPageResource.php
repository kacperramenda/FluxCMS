<?php

namespace App\Filament\Resources\ShopPages;

use App\Filament\Resources\ShopPages\Pages\CreateShopPage;
use App\Filament\Resources\ShopPages\Pages\EditShopPage;
use App\Filament\Resources\ShopPages\Pages\ListShopPages;
use App\Filament\Resources\ShopPages\Schemas\ShopPageForm;
use App\Filament\Resources\ShopPages\Tables\ShopPagesTable;
use App\Models\ShopPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class ShopPageResource extends Resource
{
    protected static ?string $model = ShopPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShoppingCart;

    protected static ?string $navigationLabel = 'Strony sklepu';

    protected static string | UnitEnum | null $navigationGroup = 'Sklep';

    protected static ?int $navigationSort = 1;

    public static function shouldRegisterNavigation(): bool
    {
        return settings('enable_ecommerce', false);
    }

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManageShopPages() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManageShopPages() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManageShopPages() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManageShopPages() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ShopPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShopPagesTable::configure($table);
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
            'index' => ListShopPages::route('/'),
            'create' => CreateShopPage::route('/create'),
            'edit' => EditShopPage::route('/{record}/edit'),
        ];
    }
}
