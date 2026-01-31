<?php

namespace App\Filament\Resources\Shared;

use App\Models\Component;
use App\Services\FilamentDynamicFactory;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Schemas\Components\Section; // Zgodnie z Twoimi importami
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\HtmlString;
use App\Filament\Resources\Shared\GlobalSectionSchema;
use Filament\Schemas\Components\Grid;

class SharedBlocks
{
    public static function get(): array
    {
        return [
            Block::make('component')
                // Wyświetla nazwę komponentu na pasku belki (np. "Hero Section")
                ->label(fn(?array $state): string => $state['display_name'] ?? 'Wybierz komponent...')
                ->icon('heroicon-o-puzzle-piece')
                ->schema([
                    Hidden::make('component_name'),
                    Hidden::make('display_name'),

                    // 1. WYBÓR I PODGLĄD (Obok siebie lub pod sobą)
                    Select::make('component_id')
                        ->label('Typ komponentu')
                        ->options(Component::pluck('name', 'id'))
                        ->searchable()
                        ->live()
                        ->afterStateUpdated(function (Set $set, $state) {
                            if (! $state) {
                                $set('component_name', null);
                                $set('display_name', null);
                                $set('fields_data', []);
                                return;
                            }
                            $component = Component::find($state);
                            $set('component_name', $component?->component_name);
                            $set('display_name', $component?->name);
                            // Czyścimy dane przy zmianie typu, żeby nie było konfliktów
                            $set('fields_data', []);
                        }),

                    // 2. PODGLĄD WIZUALNY (Wyświetla się tylko gdy wybrano komponent)
                    \Filament\Forms\Components\Placeholder::make('preview')
                        ->hiddenLabel()
                        ->content(function (Get $get) {
                            $id = $get('component_id');
                            if (!$id) return null;

                            $img = Component::find($id)?->image;
                            if (!$img) return null;

                            return new HtmlString("
                                <div style='margin-bottom: 1rem; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;'>
                                    <img src='/storage/{$img}' style='width: 100%; max-height: 200px; object-fit: cover;' />
                                    <div style='padding: 5px 10px; background: #f9fafb; font-size: 11px; color: #6b7280;'>Podgląd układu</div>
                                </div>
                            ");
                        }),

                    // 3. DYNAMICZNE POLA
                    Section::make('Edycja treści i wyglądu')
                        ->statePath('fields_data')
                        ->description('Uzupełnij parametry dla tego bloku')
                        ->collapsible() // Można zwinąć, żeby nie zajmowało miejsca
                        ->schema(function (Get $get) {
                            $componentId = $get('component_id');
                            if (! $componentId) return [];

                            $component = Component::find($componentId);
                            if (! $component || empty($component->fields_definition)) return [];

                            $fields = FilamentDynamicFactory::build($component->fields_definition);

                            return array_merge(
                                [
                                    Grid::make(2) // Ustawiamy 2 kolumny
                                        ->schema($fields)
                                ],
                                GlobalSectionSchema::get()
                            );
                        }),
                ]),

            Block::make('custom_code')
                ->label('Własny kod HTML')
                ->icon('heroicon-o-code-bracket')
                ->schema([
                    CodeEditor::make('code')
                        ->label('Kod źródłowy')
                        ->language(Language::Html)
                        ->required(),
                ]),
        ];
    }
}
