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
