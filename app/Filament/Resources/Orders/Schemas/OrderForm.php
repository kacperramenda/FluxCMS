<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use App\Models\Product;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('Informacje o zamówieniu')
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Numer zamówienia')
                            ->default('ORD-' . strtoupper(uniqid()))
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('user_id')
                            ->label('Użytkownik')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Oczekujące',
                                'processing' => 'W realizacji',
                                'shipped' => 'Wysłane',
                                'completed' => 'Zakończone',
                                'cancelled' => 'Anulowane',
                            ])
                            ->default('pending')
                            ->required(),

                        Select::make('payment_status')
                            ->label('Status płatności')
                            ->options([
                                'unpaid' => 'Nieopłacone',
                                'paid' => 'Opłacone',
                                'refunded' => 'Zwrócone',
                            ])
                            ->default('unpaid')
                            ->required(),

                        TextInput::make('payment_method')
                            ->label('Metoda płatności')
                            ->maxLength(255),
                    ])->columnSpanFull(),

                Fieldset::make('Dane klienta')
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Imię i nazwisko')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('customer_email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),

                        TextInput::make('customer_phone')
                            ->label('Telefon')
                            ->tel()
                            ->maxLength(255),
                    ])->columnSpanFull(),

                Fieldset::make('Adresy')
                    ->schema([
                        Textarea::make('shipping_address')
                            ->label('Adres wysyłki')
                            ->required()
                            ->rows(3),

                        Textarea::make('billing_address')
                            ->label('Adres rozliczeniowy')
                            ->rows(3),
                    ])->columnSpanFull(),

                Repeater::make('items')
                    ->label('Produkty')
                    ->relationship('items')
                    ->schema([
                        Select::make('product_id')
                            ->label('Produkt')
                            ->options(Product::where('is_active', true)->pluck('title', 'id'))
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $product = Product::find($state);
                                    if ($product) {
                                        $set('product_name', $product->title);
                                        $set('price', $product->price);
                                    }
                                }
                            }),

                        TextInput::make('product_name')
                            ->label('Nazwa produktu')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('quantity')
                            ->label('Ilość')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $price = $get('price') ?? 0;
                                $set('total', $state * $price);
                            }),

                        TextInput::make('price')
                            ->label('Cena')
                            ->numeric()
                            ->required()
                            ->prefix('PLN')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $quantity = $get('quantity') ?? 1;
                                $set('total', $quantity * $state);
                            }),

                        TextInput::make('total')
                            ->label('Suma')
                            ->numeric()
                            ->prefix('PLN')
                            ->disabled()
                            ->dehydrated(),
                    ])
                    ->defaultItems(1)
                    ->reorderable()
                    ->collapsible()
                    ->columnSpanFull()
                    ->itemLabel(fn(array $state): ?string => $state['product_name'] ?? null),

                Textarea::make('notes')
                    ->label('Notatki')
                    ->rows(3)->columns(2),

                TextInput::make('total_amount')
                    ->label('Łączna kwota')
                    ->numeric()
                    ->prefix('PLN')
                    ->required()
                    ->disabled()
                    ->dehydrated(),
            ]);
    }
}
