<?php

namespace App\Filament\Resources\ShopPages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ShopPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                    ])
                    ->required()
                    ->disabled(),
            ]);
    }
}
