<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\ListProductVariants;
use App\Filament\Resources\Products\Pages\CreateProductVariant;
use App\Filament\Resources\Products\Pages\EditProductVariant;
use App\Filament\Resources\Products\Schemas\ProductVariantForm;
use App\Filament\Resources\Products\Tables\ProductVariantsTable;
use App\Models\ProductVariant;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class ProductVariantResource extends Resource
{
    protected static ?string $model = ProductVariant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::QueueList;

    protected static ?string $navigationLabel = 'Warianty produktów';

    protected static string | UnitEnum | null $navigationGroup = 'Sklep';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function shouldRegisterNavigation(): bool
    {
        return false; // This will be accessed as a relation manager
    }

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManageProducts() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManageProducts() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManageProducts() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManageProducts() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ProductVariantForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductVariantsTable::configure($table);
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
            'index' => ListProductVariants::route('/'),
            'create' => CreateProductVariant::route('/create'),
            'edit' => EditProductVariant::route('/{record}/edit'),
        ];
    }
}
