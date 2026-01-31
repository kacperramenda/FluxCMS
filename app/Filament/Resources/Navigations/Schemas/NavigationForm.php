<?php

namespace App\Filament\Resources\Navigations\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use App\Models\Page;

class NavigationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nazwa menu')
                ->required()
                ->live(onBlur: true),

            TextInput::make('handle')
                ->label('Unikalny identyfikator')
                ->required()
                ->unique('navigations', 'handle', ignoreRecord: true),

            Repeater::make('items')
                ->label('Elementy menu')
                ->schema([
                    TextInput::make('label')
                        ->label('Etykieta')
                        ->required()
                        ->columnSpan(1),

                    Select::make('type')
                        ->label('Typ linku')
                        ->options([
                            'page' => 'Strona wewnętrzna',
                            'shop_page' => 'Strona sklepu',
                            'custom' => 'Własny URL',
                        ])
                        ->default('page')
                        ->live()
                        ->columnSpan(1),

                    // Wybór strony (obsługa null/empty slug dla strony głównej)
                    Select::make('url')
                        ->label('Wybierz stronę')
                        ->options(fn() => Page::all()->mapWithKeys(function ($page) {
                            // Jeśli slug jest pusty lub null, traktujemy go jako stronę główną "/"
                            $slug = empty($page->slug) ? '/' : $page->slug;
                            return [$slug => $page->title];
                        }))
                        ->searchable()
                        ->visible(fn($get) => $get('type') === 'page')
                        ->required()
                        ->columnSpanFull(),

                    // Wybór strony sklepu
                    Select::make('url')
                        ->label('Wybierz stronę sklepu')
                        ->options(fn() => \App\Models\ShopPage::all()->mapWithKeys(function ($shopPage) {
                            return ['/' . $shopPage->slug => $shopPage->name];
                        }))
                        ->searchable()
                        ->visible(fn($get) => $get('type') === 'shop_page')
                        ->required()
                        ->columnSpanFull(),

                    // Wpisanie URL (tylko jeśli typ to 'custom')
                    TextInput::make('url')
                        ->label('Adres URL')
                        ->placeholder('https://google.com lub /kontakt')
                        ->visible(fn($get) => $get('type') === 'custom')
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2) // Estetyczne ułożenie Etykiety i Typu obok siebie
                ->reorderableWithDragAndDrop()
                ->itemLabel(fn(array $state): ?string => $state['label'] ?? null) // Wyświetla etykietę na pasku repeatera
                ->columnSpanFull(),
        ]);
    }
}
