<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Podstawowe informacje')
                    ->schema([
                        TextInput::make('title')
                            ->label('Tytuł')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        RichEditor::make('description')
                            ->label('Opis')
                            ->columnSpanFull(),
                    ]),
                Section::make('Cena i magazyn')
                    ->schema([
                        TextInput::make('price')
                            ->label('Cena')
                            ->required()
                            ->numeric()
                            ->prefix('PLN')
                            ->step(0.01),
                        TextInput::make('stock')
                            ->label('Stan magazynowy')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ])->columns(2),
                Section::make('Zdjęcie')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Zdjęcie produktu')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->visibility('public'),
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
