<?php

namespace App\Filament\Resources\ThemeSettings;

use App\Filament\Resources\ThemeSettings\Pages\ManageThemeSettings;
use App\Filament\Resources\ThemeSettings\Schemas\ThemeSettingsForm;
use App\Models\ThemeSettings;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class ThemeSettingsResource extends Resource
{
    protected static ?string $model = ThemeSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;

    protected static ?string $navigationLabel = 'Motyw';

    protected static ?string $modelLabel = 'Motyw';

    protected static ?string $pluralModelLabel = 'Motyw';

    protected static string | UnitEnum | null $navigationGroup = 'Witryna';

    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return Auth::user()?->role->canManageSettings() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->role->canManageSettings() ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->role->canManageSettings() ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->role->canManageSettings() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ThemeSettingsForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageThemeSettings::route('/'),
        ];
    }
}
