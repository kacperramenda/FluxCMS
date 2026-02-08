<?php

namespace App\Filament\Resources\Navigations;

use App\Filament\Resources\Navigations\Pages\CreateNavigation;
use App\Filament\Resources\Navigations\Pages\EditNavigation;
use App\Filament\Resources\Navigations\Pages\ListNavigations;
use App\Filament\Resources\Navigations\Schemas\NavigationForm;
use App\Filament\Resources\Navigations\Tables\NavigationsTable;
use App\Models\Navigation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class NavigationResource extends Resource
{
    protected static ?string $model = Navigation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Bars3;

    protected static string | UnitEnum | null $navigationGroup = 'Strona';

    protected static ?int $navigationSort = 3; // Kolejność wewnątrz grupy

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManageNavigation() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManageNavigation() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManageNavigation() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManageNavigation() ?? false;
    }

    public static function getModelLabel(): string
    {
        return 'Nawigacja';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Nawigacje';
    }

    public static function getNavigationLabel(): string
    {
        return 'Nawigacje';
    }

    public static function form(Schema $schema): Schema
    {
        return NavigationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('name')
                    ->label('Nazwa menu')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('handle')
                    ->label('Identyfikator (handle)')
                    ->badge()
                    ->color('gray'),
            ]);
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
            'index' => ListNavigations::route('/'),
            'create' => CreateNavigation::route('/create'),
            'edit' => EditNavigation::route('/{record}/edit'),
        ];
    }
}
