<?php

namespace App\Filament\Resources\Settings\Schemas;

use App\Filament\Forms\Components\MediaPicker;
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

                            MediaPicker::make('favicon')
                                ->label('Favicon')
                                ->image(),

                            MediaPicker::make('logo')
                                ->label('Logo')
                                ->image(),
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

                            MediaPicker::make('default_og_image')
                                ->label('Domyślny obraz Open Graph')
                                ->image(),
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

                    Tab::make('Integracje')
                        ->icon('heroicon-o-puzzle-piece')
                        ->schema([
                            Section::make('Stripe - Płatności Online')
                                ->description('Konfiguracja bramki płatniczej Stripe')
                                ->schema([
                                    Toggle::make('stripe_enabled')
                                        ->label('Włącz płatności Stripe')
                                        ->default(false)
                                        ->helperText('Umożliwia przyjmowanie płatności kartą online')
                                        ->reactive(),

                                    Toggle::make('stripe_test_mode')
                                        ->label('Tryb testowy')
                                        ->default(true)
                                        ->helperText('Włącz aby używać testowych kluczy API i nie pobierać prawdziwych płatności')
                                        ->visible(fn($get) => $get('stripe_enabled')),

                                    TextInput::make('stripe_publishable_key')
                                        ->label('Publishable Key')
                                        ->helperText('Klucz publiczny Stripe (zaczyna się od pk_)')
                                        ->placeholder('pk_test_...')
                                        ->visible(fn($get) => $get('stripe_enabled'))
                                        ->password()
                                        ->revealable(),

                                    TextInput::make('stripe_secret_key')
                                        ->label('Secret Key')
                                        ->helperText('Klucz prywatny Stripe (zaczyna się od sk_)')
                                        ->placeholder('sk_test_...')
                                        ->visible(fn($get) => $get('stripe_enabled'))
                                        ->password()
                                        ->revealable(),

                                    TextInput::make('stripe_webhook_secret')
                                        ->label('Webhook Secret')
                                        ->helperText('Sekret webhooka dla weryfikacji zdarzeń (zaczyna się od whsec_)')
                                        ->placeholder('whsec_...')
                                        ->visible(fn($get) => $get('stripe_enabled'))
                                        ->password()
                                        ->revealable(),
                                ]),
                        ]),
                ])->columnSpanFull(),
        ]);
    }
}
