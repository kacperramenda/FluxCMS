<?php

namespace App\Filament\Resources\ShopPages\Schemas;

use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShopPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Podstawowe informacje')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nazwa strony')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('type')
                            ->label('Typ strony')
                            ->options([
                                'shop' => 'Sklep',
                                'product' => 'Produkt',
                                'cart' => 'Koszyk',
                                'checkout' => 'Zamówienie',
                                'order-confirmation' => 'Potwierdzenie zamówienia',
                            ])
                            ->required()
                            ->disabled(),
                    ]),

                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('Tytuł SEO')
                            ->maxLength(255)
                            ->helperText('Pozostaw puste, aby użyć nazwy strony'),
                        Textarea::make('seo_description')
                            ->label('Opis SEO')
                            ->rows(3)
                            ->maxLength(500)
                            ->helperText('Opis wyświetlany w wynikach wyszukiwania (max 500 znaków)'),
                        MediaPicker::make('og_image')
                            ->label('Obraz OpenGraph')
                            ->image()
                            ->helperText('Obraz wyświetlany przy udostępnianiu w mediach społecznościowych (zalecane: 1200x630px)'),
                    ])
                    ->collapsible(),
            ]);
    }
}
