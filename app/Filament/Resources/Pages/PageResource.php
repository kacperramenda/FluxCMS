<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Pages\Schemas\PageForm;
use App\Filament\Resources\Pages\Tables\PagesTable;
use App\Models\Page;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Strona';

    protected static ?int $navigationSort = 1; // Kolejność wewnątrz grupy

    protected static ?string $recordTitleAttribute = 'title';

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManagePages() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManagePages() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManagePages() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManagePages() ?? false;
    }

    public static function getModelLabel(): string
    {
        return 'Strona';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Strony';
    }

    public static function getNavigationLabel(): string
    {
        return 'Strony';
    }

    public static function form(Schema $schema): Schema
    {
        return PageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PagesTable::configure($table);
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
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
