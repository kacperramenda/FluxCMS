<?php

namespace App\Filament\Resources\ThemeSettings\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ThemeSettingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Ustawienia Motywu')
                ->tabs([
                    // KOLORY
                    Tab::make('Kolory')
                        ->icon('heroicon-o-swatch')
                        ->schema([
                            Section::make('Kolory główne')
                                ->description('Podstawowe kolory używane w całej witrynie')
                                ->schema([
                                    ColorPicker::make('color_primary')
                                        ->label('Kolor główny (Primary)')
                                        ->helperText('Główny kolor marki, używany dla przycisków, linków, etc.')
                                        ->required(),

                                    ColorPicker::make('color_secondary')
                                        ->label('Kolor drugorzędny (Secondary)')
                                        ->helperText('Dodatkowy kolor akcentujący')
                                        ->required(),

                                    ColorPicker::make('color_accent')
                                        ->label('Kolor akcentujący (Accent)')
                                        ->helperText('Kolor dla wyróżnień i CTA')
                                        ->required(),
                                ])->columns(3),

                            Section::make('Kolory semantyczne')
                                ->description('Kolory używane do komunikatów i stanów')
                                ->schema([
                                    ColorPicker::make('color_success')
                                        ->label('Sukces')
                                        ->required(),

                                    ColorPicker::make('color_warning')
                                        ->label('Ostrzeżenie')
                                        ->required(),

                                    ColorPicker::make('color_error')
                                        ->label('Błąd')
                                        ->required(),

                                    ColorPicker::make('color_info')
                                        ->label('Informacja')
                                        ->required(),
                                ])->columns(4),

                            Section::make('Kolory tła i tekstu')
                                ->description('Kolory bazowe dla tła i tekstu')
                                ->schema([
                                    ColorPicker::make('color_background')
                                        ->label('Tło główne')
                                        ->required(),

                                    ColorPicker::make('color_background_secondary')
                                        ->label('Tło drugorzędne')
                                        ->required(),

                                    ColorPicker::make('color_text')
                                        ->label('Tekst główny')
                                        ->required(),

                                    ColorPicker::make('color_text_secondary')
                                        ->label('Tekst drugorzędny')
                                        ->required(),
                                ])->columns(2),
                        ]),

                    // TYPOGRAFIA
                    Tab::make('Typografia')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            Section::make('Czcionki')
                                ->description('Kroje pisma używane w witrynie')
                                ->schema([
                                    TextInput::make('font_family_heading')
                                        ->label('Czcionka nagłówków')
                                        ->helperText('Np. Inter, Poppins, Montserrat, system-ui, sans-serif')
                                        ->required(),

                                    TextInput::make('font_family_body')
                                        ->label('Czcionka tekstu')
                                        ->helperText('Np. Inter, Open Sans, Roboto, system-ui, sans-serif')
                                        ->required(),
                                ])->columns(2),

                            Section::make('Ładowanie czcionek')
                                ->description('Konfiguracja źródła czcionek')
                                ->schema([
                                    Toggle::make('auto_load_google_fonts')
                                        ->label('Automatyczne ładowanie z Google Fonts')
                                        ->helperText('System automatycznie załaduje czcionki z Google Fonts na podstawie ich nazwy')
                                        ->default(true)
                                        ->live(),

                                    TextInput::make('font_heading_url')
                                        ->label('Własny URL czcionki nagłówków')
                                        ->helperText('Jeśli chcesz użyć własnego źródła czcionki (np. Adobe Fonts, własne pliki)')
                                        ->url()
                                        ->placeholder('https://fonts.googleapis.com/css2?family=...')
                                        ->columnSpanFull(),

                                    TextInput::make('font_body_url')
                                        ->label('Własny URL czcionki tekstu')
                                        ->helperText('Zostaw puste jeśli używasz tej samej czcionki co nagłówki')
                                        ->url()
                                        ->placeholder('https://fonts.googleapis.com/css2?family=...')
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Rozmiary nagłówków')
                                ->description('Rozmiary czcionek dla nagłówków H1-H6 (w rem)')
                                ->schema([
                                    TextInput::make('font_size_h1')
                                        ->label('H1')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(1)
                                        ->maxValue(10)
                                        ->suffix('rem')
                                        ->helperText('Główny nagłówek (default: 3.75rem / 60px)')
                                        ->required(),

                                    TextInput::make('font_size_h2')
                                        ->numeric()
                                        ->label('H2')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(1)
                                        ->maxValue(10)
                                        ->suffix('rem')
                                        ->helperText('Default: 3rem / 48px')
                                        ->required(),

                                    TextInput::make('font_size_h3')
                                        ->numeric()
                                        ->label('H3')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(1)
                                        ->maxValue(10)
                                        ->suffix('rem')
                                        ->helperText('Default: 2.25rem / 36px')
                                        ->required(),

                                    TextInput::make('font_size_h4')
                                        ->numeric()
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(1)
                                        ->maxValue(10)
                                        ->suffix('rem')
                                        ->helperText('Default: 1.875rem / 30px')
                                        ->required(),

                                    TextInput::make('font_size_h5')
                                        ->label('H5')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(1)
                                        ->maxValue(10)
                                        ->suffix('rem')
                                        ->helperText('Default: 1.5rem / 24px')
                                        ->required(),

                                    TextInput::make('font_size_h6')
                                        ->label('H6')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(1)
                                        ->maxValue(10)
                                        ->suffix('rem')
                                        ->helperText('Default: 1.25rem / 20px')
                                        ->required(),
                                ])->columns(3),

                            Section::make('Rozmiary tekstu')
                                ->description('Rozmiary czcionek dla treści (w rem)')
                                ->schema([
                                    TextInput::make('font_size_base')
                                        ->label('Podstawowy')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(0.75)
                                        ->maxValue(2)
                                        ->suffix('rem')
                                        ->helperText('Default: 1rem / 16px')
                                        ->required(),

                                    TextInput::make('font_size_small')
                                        ->label('Mały')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(0.5)
                                        ->maxValue(2)
                                        ->suffix('rem')
                                        ->helperText('Default: 0.875rem / 14px')
                                        ->required(),

                                    TextInput::make('font_size_large')
                                        ->label('Duży')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(0.75)
                                        ->maxValue(3)
                                        ->suffix('rem')
                                        ->helperText('Default: 1.125rem / 18px')
                                        ->required(),
                                ])->columns(3),

                            Section::make('Wagi czcionek')
                                ->description('Grubość czcionek (100-900)')
                                ->schema([
                                    Select::make('font_weight_heading')
                                        ->label('Waga nagłówków')
                                        ->options([
                                            300 => '300 - Light',
                                            400 => '400 - Normal',
                                            500 => '500 - Medium',
                                            600 => '600 - Semibold',
                                            700 => '700 - Bold',
                                            800 => '800 - Extra Bold',
                                            900 => '900 - Black',
                                        ])
                                        ->required(),

                                    Select::make('font_weight_body')
                                        ->label('Waga tekstu')
                                        ->options([
                                            300 => '300 - Light',
                                            400 => '400 - Normal',
                                            500 => '500 - Medium',
                                            600 => '600 - Semibold',
                                        ])
                                        ->required(),

                                    Select::make('font_weight_bold')
                                        ->label('Waga pogrubienia')
                                        ->options([
                                            500 => '500 - Medium',
                                            600 => '600 - Semibold',
                                            700 => '700 - Bold',
                                            800 => '800 - Extra Bold',
                                        ])
                                        ->required(),
                                ])->columns(3),

                            Section::make('Wysokość linii')
                                ->description('Line-height dla różnych elementów')
                                ->schema([
                                    TextInput::make('line_height_heading')
                                        ->label('Line height nagłówków')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.1)
                                        ->minValue(1)
                                        ->maxValue(2.5)
                                        ->rules(['regex:/^\d+(\.\d{1,2})?$/'])
                                        ->helperText('Default: 1.2')
                                        ->required(),

                                    TextInput::make('line_height_body')
                                        ->label('Line height tekstu')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.1)
                                        ->minValue(1)
                                        ->maxValue(2.5)
                                        ->rules(['regex:/^\d+(\.\d{1,2})?$/'])
                                        ->helperText('Default: 1.6')
                                        ->required(),
                                ])->columns(2),
                        ]),

                    // ODSTĘPY I WYMIARY
                    Tab::make('Odstępy')
                        ->icon('heroicon-o-arrows-pointing-out')
                        ->schema([
                            Section::make('Spacing')
                                ->description('Podstawowe odstępy (w rem)')
                                ->schema([
                                    TextInput::make('spacing_base')
                                        ->label('Odstęp bazowy')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.25)
                                        ->minValue(0.25)
                                        ->maxValue(5)

                                        ->suffix('rem')
                                        ->helperText('Default: 1rem / 16px')
                                        ->required(),

                                    TextInput::make('spacing_section')
                                        ->label('Odstęp między sekcjami')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.5)
                                        ->minValue(2)
                                        ->maxValue(15)

                                        ->suffix('rem')
                                        ->helperText('Default: 5rem / 80px')
                                        ->required(),
                                ])->columns(2),

                            Section::make('Border Radius')
                                ->description('Zaokrąglenia rogów (w rem)')
                                ->schema([
                                    TextInput::make('border_radius_small')
                                        ->label('Małe zaokrąglenie')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(0)
                                        ->maxValue(2)

                                        ->suffix('rem')
                                        ->helperText('Default: 0.25rem / 4px')
                                        ->required(),

                                    TextInput::make('border_radius_medium')
                                        ->label('Średnie zaokrąglenie')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(0)
                                        ->maxValue(3)

                                        ->suffix('rem')
                                        ->helperText('Default: 0.5rem / 8px')
                                        ->required(),

                                    TextInput::make('border_radius_large')
                                        ->label('Duże zaokrąglenie')
                                        ->numeric()
                                        ->inputMode('decimal')
                                        ->step(0.125)
                                        ->minValue(0)
                                        ->maxValue(5)

                                        ->suffix('rem')
                                        ->helperText('Default: 1rem / 16px')
                                        ->required(),
                                ])->columns(3),
                        ]),

                    // KOMPONENTY
                    Tab::make('Komponenty')
                        ->icon('heroicon-o-cube')
                        ->schema([
                            Section::make('Przyciski')
                                ->description('Styl przycisków')
                                ->schema([
                                    Select::make('button_style')
                                        ->label('Styl przycisków')
                                        ->options([
                                            'rounded' => 'Zaokrąglone (standardowe)',
                                            'square' => 'Kwadratowe (bez zaokrągleń)',
                                            'pill' => 'Pill (pełne zaokrąglenie)',
                                        ])
                                        ->required()
                                        ->helperText('Domyślny styl dla wszystkich przycisków'),
                                ]),

                            Section::make('Szerokość treści')
                                ->description('Maksymalna szerokość kontenera')
                                ->schema([
                                    TextInput::make('max_content_width')
                                        ->label('Maksymalna szerokość')
                                        ->numeric()
                                        ->step(40)
                                        ->minValue(960)
                                        ->maxValue(1920)
                                        ->suffix('px')
                                        ->helperText('Default: 1280px')
                                        ->required(),
                                ]),
                        ]),
                ])->columnSpanFull(),
        ]);
    }
}
