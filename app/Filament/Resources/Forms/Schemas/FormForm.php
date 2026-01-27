<?php

namespace App\Filament\Resources\Forms\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class FormForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Form Builder')
                    ->tabs([
                        // ZAKŁADKA 1: BUDOWA FORMULARZA
                        Tab::make('Budowa formularza')
                            ->icon('heroicon-o-pencil-square')
                            ->schema([
                                // Zamiast Grid::make(), używamy TextInput i ustawiamy kolumny na Tab
                                TextInput::make('name')
                                    ->label('Nazwa formularza')
                                    ->placeholder('np. Formularz kontaktowy')
                                    ->required(),

                                TextInput::make('handle')
                                    ->label('Unikalny identyfikator (handle)')
                                    ->helperText('Używany do wywołania formularza w Vue')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                Repeater::make('schema')
                                    ->label('Pola formularza')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Klucz techniczny')
                                            ->required(),

                                        TextInput::make('label')
                                            ->label('Etykieta pola')
                                            ->required(),

                                        Select::make('type')
                                            ->label('Typ pola')
                                            ->options([
                                                'text' => 'Tekst (krótki)',
                                                'email' => 'Adres E-mail',
                                                'textarea' => 'Pole tekstowe (długie)',
                                                'checkbox' => 'Checkbox',
                                            ])
                                            ->native(false)
                                            ->required(),

                                        Checkbox::make('required')
                                            ->label('Wymagane?'),
                                    ])
                                    ->columns(2) // Układ pól wewnątrz repeatera
                                    ->reorderable()
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ])
                            ->columns(2), // TO ZASTĘPUJE GRID: Dzieli Tab na 2 kolumny

                        // ZAKŁADKA 2: USTAWIENIA I SMTP
                        Tab::make('Ustawienia i SMTP')
                            ->icon('heroicon-o-cog-8-tooth')
                            ->schema([
                                TextInput::make('emails_to')
                                    ->label('Odbiorcy powiadomień')
                                    ->placeholder('admin@example.com')
                                    ->columnSpanFull(),

                                TextInput::make('submit_label')
                                    ->label('Napis na przycisku')
                                    ->default('Wyślij')
                                    ->columnSpanFull(),

                                Textarea::make('success_message')
                                    ->label('Komunikat po wysłaniu')
                                    ->default('Wiadomość została wysłana.')
                                    ->columnSpanFull(),

                                Section::make('Dedykowane SMTP')
                                    ->statePath('smtp_settings')
                                    ->icon('heroicon-o-paper-airplane')
                                    ->collapsed()
                                    ->schema([
                                        TextInput::make('host'),
                                        TextInput::make('port')->numeric(),
                                        Select::make('encryption')
                                            ->options(['tls' => 'TLS', 'ssl' => 'SSL']),

                                        TextInput::make('username'),
                                        TextInput::make('password')->password()->revealable(),

                                        TextInput::make('from_address')->email(),
                                    ])
                                    ->columns(2), // Układ wewnątrz sekcji
                            ])
                            ->columnSpanFull(), // Układ pól wewnątrz zakładki
                    ])
                    ->columnSpanFull()
            ]);
    }
}
