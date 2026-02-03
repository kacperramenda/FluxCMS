<?php

namespace App\Filament\Resources\Navigations\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use App\Models\Page;
use Filament\Schemas\Components\Utilities\Get;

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
                    Select::make('parent_id')
                        ->label('Element nadrzędny')
                        ->options(function (Get $get) {
                            $items = $get('../../items') ?? [];
                            // Get the current item's UUID key in the repeater
                            $currentKey = $get('../../');
                            
                            $options = [null => 'Brak (element główny)'];

                            foreach ($items as $key => $item) {
                                if ($key !== $currentKey && !empty($item['label'])) {
                                    $options[$key] = $item['label'];
                                }
                            }

                            return $options;
                        })
                        ->searchable()
                        ->nullable()
                        ->columnSpan(1)
                        ->helperText('Wybierz element nadrzędny lub zostaw puste'),

                    TextInput::make('label')
                        ->label('Etykieta')
                        ->required()
                        ->live(onBlur: true)
                        ->columnSpan(1),

                    TextInput::make('order')
                        ->label('Kolejność')
                        ->numeric()
                        ->default(0)
                        ->helperText('Mniejsze liczby będą wyświetlane pierwsze')
                        ->columnSpan(1),

                    Select::make('type')
                        ->label('Typ linku')
                        ->options([
                            'page' => 'Strona wewnętrzna',
                            'shop_page' => 'Strona sklepu',
                            'category' => 'Kategoria produktów',
                            'custom' => 'Własny URL',
                        ])
                        ->default('page')
                        ->live()
                        ->columnSpan(1),

                    TextInput::make('icon')
                        ->label('Ikona')
                        ->placeholder('cart, user, home...')
                        ->helperText('Opcjonalna nazwa ikony')
                        ->columnSpan(1),

                    // Wybór strony (obsługa null/empty slug dla strony głównej)
                    Select::make('url')
                        ->label('Wybierz stronę')
                        ->options(fn() => Page::all()->mapWithKeys(function ($page) {
                            $slug = empty($page->slug) ? '/' : $page->slug;
                            $displayName = $page->title . ' (' . $slug . ')';
                            return [$slug => $displayName];
                        }))
                        ->searchable()
                        ->visible(fn($get) => $get('type') === 'page')
                        ->required()
                        ->columnSpanFull(),

                    // Wybór strony sklepu
                    Select::make('url')
                        ->label('Wybierz stronę sklepu')
                        ->options(fn() => \App\Models\ShopPage::all()->mapWithKeys(function ($shopPage) {
                            $displayName = $shopPage->name . ' (/' . $shopPage->slug . ')';
                            return ['/' . $shopPage->slug => $displayName];
                        }))
                        ->searchable()
                        ->visible(fn($get) => $get('type') === 'shop_page')
                        ->required()
                        ->columnSpanFull(),

                    // Wybór kategorii produktów
                    Select::make('url')
                        ->label('Wybierz kategorię')
                        ->options(fn() => \App\Models\Category::where('is_active', true)->orderBy('name')->get()->mapWithKeys(function ($category) {
                            $displayName = $category->name . ' (/kategoria/' . $category->slug . ')';
                            return ['/kategoria/' . $category->slug => $displayName];
                        }))
                        ->searchable()
                        ->visible(fn($get) => $get('type') === 'category')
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
                ->afterStateHydrated(function ($component, $state) {
                    // Convert parent_id from saved ID back to repeater key for editing
                    if (is_array($state)) {
                        // Create a mapping of ID to array key (UUID in Filament)
                        $keys = array_keys($state);
                        $idToKeyMap = [];
                        
                        foreach ($state as $key => $item) {
                            if (isset($item['id'])) {
                                $idToKeyMap[$item['id']] = $key;
                            }
                        }
                        
                        // Update parent_id from ID to key
                        $newState = [];
                        foreach ($state as $key => $item) {
                            if (isset($item['parent_id']) && $item['parent_id'] !== null && isset($idToKeyMap[$item['parent_id']])) {
                                $item['parent_id'] = $idToKeyMap[$item['parent_id']];
                            }
                            $newState[$key] = $item;
                        }
                        
                        $component->state($newState);
                    }
                })
                ->columns(2)
                ->reorderableWithDragAndDrop()
                ->itemLabel(
                    fn(array $state): ?string => ($state['parent_id'] !== null ? '↳ ' : '') . ($state['label'] ?? 'Nowy element')
                )
                ->columnSpanFull()
                ->defaultItems(0),
        ]);
    }
}
