<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Filament\Resources\Settings\Schemas\SettingsForm;
use App\Models\Settings;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;
use Illuminate\Support\Facades\Auth;

class SettingsResource extends Resource
{
    protected static ?string $model = Settings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Ustawienia';

    protected static ?string $modelLabel = 'Ustawienia';

    protected static ?string $pluralModelLabel = 'Ustawienia';

    protected static string | UnitEnum | null $navigationGroup = 'Konfiguracja';

    protected static ?int $navigationSort = 99;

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
        return SettingsForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSettings::route('/'),
        ];
    }
}
