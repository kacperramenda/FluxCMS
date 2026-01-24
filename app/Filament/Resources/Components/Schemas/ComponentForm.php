<?php

namespace App\Filament\Resources\Components\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class ComponentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('Podstawowe informacje')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nazwa wyświetlana')
                        ->required()
                        ->placeholder('np. Hero z przyciskiem'),

                    TextInput::make('component_name')
                        ->label('Nazwa pliku Vue')
                        ->required()
                        ->placeholder('sections.hero-main')
                        ->helperText('Ścieżka w folderze resources/js/Components/Library/'),

                    Select::make('category')
                        ->label('Kategoria')
                        ->options([
                            'hero' => 'Sekcje powitalne',
                            'content' => 'Treść',
                            'cta' => 'Wezwanie do działania',
                        ])->required(),

                    FileUpload::make('image')
                        ->label('Podgląd (Screen)')
                        ->image()
                        ->directory('component-previews'),
                ])->columnSpanFull(),

            Section::make('Struktura pól (Inputy)')
                ->description('Zdefiniuj pola, które wypełnisz podczas tworzenia strony')
                ->schema([
                    Repeater::make('fields_definition') // Upewnij się, że masz tę kolumnę w DB (typ: json)
                        ->label('Lista dostępnych pól')
                        ->schema([
                            TextInput::make('name')
                                ->label('Klucz (np. title)')
                                ->required(),
                            TextInput::make('label')
                                ->label('Nazwa'),
                            Select::make('type')
                                ->label('Typ pola')
                                ->options([
                                    'text' => 'Krótki tekst',
                                    'textarea' => 'Dłuższy tekst',
                                    'rich_editor' => 'Edytor wizualny (HTML)',
                                    'image' => 'Obrazek',
                                    'color' => 'Kolor',
                                    'boolean' => 'Przełącznik (Tak/Nie)',
                                ])->required(),
                        ])
                        ->columns(3)
                        ->reorderableWithButtons()
                ])->columnSpanFull(),
        ]);
    }
}
