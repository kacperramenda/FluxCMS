<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\SettingsResource;
use App\Models\Settings;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;
use Filament\Notifications\Notification;

class ManageSettings extends EditRecord
{
    protected static string $resource = SettingsResource::class;

    protected static ?string $title = 'Ustawienia strony';

    public function mount(int | string $record = null): void
    {
        // Automatically load or create the settings record
        $settings = Settings::get();

        $this->record = $settings;

        $this->fillForm();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Zapisz zmiany')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generateSitemap')
                ->label('Regeneruj Sitemap')
                ->icon('heroicon-o-map')
                ->color('info')
                ->action(function () {
                    // Clear the sitemap cache to force regeneration
                    Cache::forget('sitemap_xml');
                    
                    Notification::make()
                        ->title('Sitemap zregenerowany')
                        ->body('Plik sitemap.xml został pomyślnie odświeżony.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
