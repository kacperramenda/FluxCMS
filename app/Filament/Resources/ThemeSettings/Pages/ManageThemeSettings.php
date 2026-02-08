<?php

namespace App\Filament\Resources\ThemeSettings\Pages;

use App\Filament\Resources\ThemeSettings\ThemeSettingsResource;
use App\Models\ThemeSettings;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;

class ManageThemeSettings extends EditRecord
{
    protected static string $resource = ThemeSettingsResource::class;

    protected static ?string $title = 'Ustawienia motywu';

    public function mount(int | string $record = null): void
    {
        // Automatically load or create the theme settings record
        $settings = ThemeSettings::first();

        if (!$settings) {
            $settings = ThemeSettings::create([]);
        }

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
            Action::make('reset')
                ->label('Przywróć domyślne')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Przywróć domyślne ustawienia motywu')
                ->modalDescription('Czy na pewno chcesz przywrócić domyślne ustawienia motywu? Ta operacja jest nieodwracalna.')
                ->action(function () {
                    $this->record->update([
                        'color_primary' => '#3b82f6',
                        'color_secondary' => '#8b5cf6',
                        'color_accent' => '#f59e0b',
                        'color_success' => '#10b981',
                        'color_warning' => '#f59e0b',
                        'color_error' => '#ef4444',
                        'color_info' => '#3b82f6',
                        'color_background' => '#ffffff',
                        'color_background_secondary' => '#f9fafb',
                        'color_text' => '#111827',
                        'color_text_secondary' => '#6b7280',
                        'font_family_heading' => 'Inter, system-ui, sans-serif',
                        'font_family_body' => 'Inter, system-ui, sans-serif',
                        'font_size_h1' => 3.75,
                        'font_size_h2' => 3.00,
                        'font_size_h3' => 2.25,
                        'font_size_h4' => 1.875,
                        'font_size_h5' => 1.5,
                        'font_size_h6' => 1.25,
                        'font_size_base' => 1.00,
                        'font_size_small' => 0.875,
                        'font_size_large' => 1.125,
                        'font_weight_heading' => 700,
                        'font_weight_body' => 400,
                        'font_weight_bold' => 600,
                        'line_height_heading' => 1.2,
                        'line_height_body' => 1.6,
                        'spacing_base' => 1.00,
                        'spacing_section' => 5.00,
                        'border_radius_small' => 0.25,
                        'border_radius_medium' => 0.5,
                        'border_radius_large' => 1.0,
                        'button_style' => 'rounded',
                        'max_content_width' => 1280,
                    ]);

                    Cache::forget('theme_settings');

                    $this->fillForm();

                    Notification::make()
                        ->title('Przywrócono domyślne ustawienia motywu')
                        ->success()
                        ->send();
                }),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        Cache::forget('theme_settings');
        return $data;
    }
}
