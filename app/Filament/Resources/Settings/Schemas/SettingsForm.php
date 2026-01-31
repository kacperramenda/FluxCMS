<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class SettingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Ustawienia')
                ->tabs([
                    Tab::make('Ogólne')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->schema([
                            TextInput::make('site_title')
                                ->label('Nazwa strony')
                                ->required()
                                ->default('FluxCMS'),

                            TextInput::make('site_tagline')
                                ->label('Slogan')
                                ->placeholder('Twój slogan strony'),

                            Textarea::make('site_description')
                                ->label('Opis strony')
                                ->rows(3),

                            FileUpload::make('favicon')
                                ->label('Favicon')
                                ->image()
                                ->directory('settings')
                                ->imagePreviewHeight('50'),

                            FileUpload::make('logo')
                                ->label('Logo')
                                ->image()
                                ->directory('settings')
                                ->imagePreviewHeight('100'),
                        ]),

                    Tab::make('Kontakt')
                        ->icon('heroicon-o-envelope')
                        ->schema([
                            TextInput::make('contact_email')
                                ->label('Email kontaktowy')
                                ->email(),

                            TextInput::make('contact_phone')
                                ->label('Telefon')
                                ->tel(),

                            Textarea::make('contact_address')
                                ->label('Adres')
                                ->rows(3),
                        ]),

                    Tab::make('Social Media')
                        ->icon('heroicon-o-share')
                        ->schema([
                            TextInput::make('facebook_url')
                                ->label('Facebook URL')
                                ->url()
                                ->prefix('https://'),

                            TextInput::make('twitter_url')
                                ->label('Twitter/X URL')
                                ->url()
                                ->prefix('https://'),

                            TextInput::make('instagram_url')
                                ->label('Instagram URL')
                                ->url()
                                ->prefix('https://'),

                            TextInput::make('linkedin_url')
                                ->label('LinkedIn URL')
                                ->url()
                                ->prefix('https://'),

                            TextInput::make('youtube_url')
                                ->label('YouTube URL')
                                ->url()
                                ->prefix('https://'),
                        ]),

                    Tab::make('Funkcje')
                        ->icon('heroicon-o-puzzle-piece')
                        ->schema([
                            Toggle::make('enable_blog')
                                ->label('Włącz blog')
                                ->default(true)
                                ->helperText('Pokaż sekcję blogową na stronie'),

                            Toggle::make('enable_ecommerce')
                                ->label('Włącz sklep (E-commerce)')
                                ->default(false)
                                ->helperText('Funkcja dostępna w przyszłości'),
                        ]),

                    Tab::make('SEO')
                        ->icon('heroicon-o-magnifying-glass')
                        ->schema([
                            TextInput::make('default_meta_title')
                                ->label('Domyślny tytuł meta')
                                ->maxLength(60),

                            Textarea::make('default_meta_description')
                                ->label('Domyślny opis meta')
                                ->rows(3)
                                ->maxLength(160),

                            FileUpload::make('default_og_image')
                                ->label('Domyślny obraz Open Graph')
                                ->image()
                                ->directory('settings/seo')
                                ->imagePreviewHeight('100'),
                        ]),

                    Tab::make('Analityka i Skrypty')
                        ->icon('heroicon-o-code-bracket')
                        ->schema([
                            TextInput::make('google_analytics_id')
                                ->label('Google Analytics ID')
                                ->placeholder('G-XXXXXXXXXX'),

                            Textarea::make('header_scripts')
                                ->label('Skrypty w <head>')
                                ->rows(5)
                                ->helperText('Skrypty dodane tutaj będą wstawione w sekcji <head>'),

                            Textarea::make('footer_scripts')
                                ->label('Skrypty przed </body>')
                                ->rows(5)
                                ->helperText('Skrypty dodane tutaj będą wstawione przed zamknięciem <body>'),
                        ]),

                    Tab::make('Stopka')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            Textarea::make('footer_text')
                                ->label('Tekst w stopce')
                                ->rows(3),

                            TextInput::make('copyright_text')
                                ->label('Tekst copyright')
                                ->default('© 2026 FluxCMS. Wszelkie prawa zastrzeżone.'),
                        ]),
                ])->columnSpanFull(),
        ]);
    }
}
