<?php

namespace App\Filament\Resources\DeliveryMethods\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Podstawowe informacje')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nazwa metody dostawy')
                            ->placeholder('np. "Kurier", "Paczkomat", "Odbór osobisty"')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('estimated_days')
                            ->label('Szacunkowy czas dostawy (dni)')
                            ->numeric()
                            ->minValue(0)
                            ->helperText('Liczba dni potrzebnych na dostawę (opcjonalnie)'),
                        RichEditor::make('description')
                            ->label('Opis')
                            ->columnSpanFull()
                            ->helperText('Szczegółowy opis metody dostawy'),
                    ]),
                Section::make('Cena')
                    ->schema([
                        TextInput::make('price')
                            ->label('Cena dostawy')
                            ->required()
                            ->numeric()
                            ->prefix('PLN')
                            ->step(0.01)
                            ->minValue(0),
                    ]),
                Section::make('Status')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Aktywna')
                            ->default(true),
                    ]),
            ]);
    }
}
