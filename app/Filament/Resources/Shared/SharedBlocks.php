<?php

namespace App\Filament\Resources\Shared;

use App\Models\Component;
use App\Services\FilamentDynamicFactory;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class SharedBlocks
{
    public static function get(): array
    {
        return [
            // 1. KOMPONENT Z BIBLIOTEKI (Twoja zaawansowana logika)
            Block::make('component')
                ->label('Komponent z biblioteki')
                ->icon('heroicon-o-puzzle-piece')
                ->schema([
                    Hidden::make('component_name')->dehydrated(),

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
                            $set('component_name', $component?->component_name);
                            $set('fields_data', []);
                        }),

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

            // 2. WŁASNY KOD HTML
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
