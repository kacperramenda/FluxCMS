<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Models\Component;
use App\Services\FilamentDynamicFactory;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            // =============================
            // USTAWIENIA STRONY
            // =============================
            Section::make('Ustawienia strony')
                ->schema([
                    TextInput::make('title')
                        ->label('Tytuł strony')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(
                            fn($state, Set $set) => $set('slug', Str::slug($state))
                        ),

                    TextInput::make('slug')
                        ->label('URL (slug)')
                        ->unique('pages', 'slug', ignoreRecord: true),
                ])
                ->columns(1),

            // =============================
            // SEO
            // =============================
            Section::make('SEO')
                ->schema([
                    TextInput::make('seo_title')->label('SEO Tytuł'),
                    TextInput::make('seo_description')->label('SEO Opis'),
                    FileUpload::make('og_image')
                        ->label('Obraz Social Media')
                        ->directory('pages/seo'),
                ])
                ->columns(1),

            // =============================
            // PROJEKTANT STRONY
            // =============================
            Section::make('Projektant strony')
                ->schema([
                    Builder::make('content')
                        ->label('Sekcje strony')
                        ->collapsible()
                        ->live()
                        ->blocks([
                            // -----------------------------
                            // KOMPONENT Z BIBLIOTEKI
                            // -----------------------------
                            // ... wewnątrz Builder::make('content')->blocks([ ...

                            Block::make('component')
                                ->label('Komponent z biblioteki')
                                ->icon('heroicon-o-puzzle-piece')
                                ->schema([
                                    // 1. Ukryte pole, które przechowuje nazwę komponentu dla frontu
                                    // Używamy Hidden, aby nie zajmowało miejsca w UI
                                    \Filament\Forms\Components\Hidden::make('component_name')
                                        ->dehydrated(), // To sprawi, że trafi do JSONa

                                    // 2. Select z logiką przypisywania nazwy
                                    Select::make('component_id')
                                        ->label('Wybierz komponent')
                                        ->options(fn() => Component::pluck('name', 'id'))
                                        ->searchable()
                                        ->live()
                                        ->afterStateUpdated(function (Set $set, $state) {
                                            if (! $state) {
                                                $set('component_name', null);
                                                $set('fields_data', []);
                                                return;
                                            }

                                            $component = Component::find($state);

                                            // Kluczowy moment: ustawiamy wartość w ukrytym polu 'component_name'
                                            $set('component_name', $component?->component_name);

                                            // Czyścimy dane pól, by uniknąć konfliktów przy zmianie typu komponentu
                                            $set('fields_data', []);
                                        }),

                                    // 3. Dynamiczna sekcja (bez zmian)
                                    Section::make('Parametry komponentu')
                                        ->statePath('fields_data')
                                        ->hidden(fn(Get $get) => ! $get('component_id'))
                                        ->schema(function (Get $get) {
                                            $componentId = $get('component_id');
                                            if (! $componentId) return [];

                                            $component = Component::find($componentId);
                                            if (! $component || ! $component->fields_definition) return [];

                                            return FilamentDynamicFactory::build($component->fields_definition);
                                        }),
                                ]),

                            // -----------------------------
                            // WŁASNY KOD HTML
                            // -----------------------------
                            Block::make('custom_code')
                                ->label('Własny kod HTML')
                                ->icon('heroicon-o-code-bracket')
                                ->schema([
                                    CodeEditor::make('code')
                                        ->label('Kod źródłowy')
                                        ->language(Language::Html)
                                        ->required(),
                                ]),
                        ]),
                ])->columnSpanFull(),
        ]);
    }
}
