<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductVariantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informacje wariantu')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nazwa wariantu')
                            ->placeholder('np. "Czerwony", "Duży", "16GB"')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('sku')
                            ->label('SKU')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Unikalny kod produktu'),
                    ]),
                Section::make('Opis i zdjęcie')
                    ->schema([
                        RichEditor::make('description')
                            ->label('Opis wariantu')
                            ->columnSpanFull(),
                        MediaPicker::make('image')
                            ->label('Zdjęcie wariantu')
                            ->image(),
                    ]),
                Section::make('Zapasy')
                    ->schema([
                        TextInput::make('stock')
                            ->label('Stan magazynowy')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ]),
                Section::make('Status')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Aktywny')
                            ->default(true),
                    ]),
            ]);
    }
}
