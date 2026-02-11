<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Forms\Components\MediaPicker;
use App\Models\Category;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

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
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, Set $set) => $set('slug', Str::slug($state)))
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('sku')
                            ->label('SKU produktu')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Główny kod produktu (opcjonalny)'),
                        Select::make('category_id')
                            ->label('Kategoria')
                            ->options(fn() => Category::where('is_active', true)->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->nullable()
                            ->helperText('Wybierz kategorię produktu'),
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
                        MediaPicker::make('image')
                            ->label('Zdjęcie produktu')
                            ->image(),
                    ]),
                Section::make('Warianty produktu')
                    ->schema([
                        Repeater::make('variants')
                            ->label('Warianty')
                            ->relationship('variants')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nazwa wariantu')
                                    ->placeholder('np. "Czerwony", "Duży", "16GB"')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('sku')
                                    ->label('SKU wariantu')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(table: 'product_variants', column: 'sku', ignoreRecord: true),
                                TextInput::make('stock')
                                    ->label('Stan magazynowy')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                MediaPicker::make('image')
                                    ->label('Zdjęcie wariantu')
                                    ->image(),
                                RichEditor::make('description')
                                    ->label('Opis wariantu')
                                    ->columnSpanFull(),
                                Toggle::make('is_active')
                                    ->label('Aktywny')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->collapsed()
                            ->columnSpanFull()
                            ->itemLabel(fn(array $state): ?string => $state['name'] ?? null)
                            ->addActionLabel('Dodaj wariant'),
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
