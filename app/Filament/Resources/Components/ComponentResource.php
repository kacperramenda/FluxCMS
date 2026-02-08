<?php

namespace App\Filament\Resources\Components;

use App\Filament\Resources\Components\Pages\CreateComponent;
use App\Filament\Resources\Components\Pages\EditComponent;
use App\Filament\Resources\Components\Pages\ListComponents;
use App\Filament\Resources\Components\Pages\ViewComponent;
use App\Filament\Resources\Components\Schemas\ComponentForm;
use App\Filament\Resources\Components\Schemas\ComponentInfolist;
use App\Filament\Resources\Components\Tables\ComponentsTable;
use App\Models\Component;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class ComponentResource extends Resource
{
    protected static ?string $model = Component::class;

    protected static string | UnitEnum | null $navigationGroup = 'Strona';

    protected static ?int $navigationSort = 3; // Kolejność wewnątrz grupy

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CodeBracketSquare;

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManageComponents() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManageComponents() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManageComponents() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManageComponents() ?? false;
    }

    public static function getModelLabel(): string
    {
        return 'Komponent';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Komponenty';
    }

    public static function getNavigationLabel(): string
    {
        return 'Komponenty';
    }

    public static function form(Schema $schema): Schema
    {
        return ComponentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ComponentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ComponentsTable::configure($table);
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
            'index' => ListComponents::route('/'),
            'create' => CreateComponent::route('/create'),
            'edit' => EditComponent::route('/{record}/edit'),
        ];
    }
}
