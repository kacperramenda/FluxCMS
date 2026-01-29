<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Resources\Shared\SharedBlocks;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            // GÓRA: DANE PODSTAWOWE
            Section::make([
                Fieldset::make('Ustawienia strony')
                    ->schema([
                        TextInput::make('title')
                            ->label('Tytuł strony')
                            ->required()
                            ->live(onBlur: true)
                            ->columnSpanFull()
                            ->afterStateUpdated(fn($state, Set $set) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->label('URL (slug)')
                            ->columnSpanFull()
                            ->unique('pages', 'slug', ignoreRecord: true),
                    ]),
                Fieldset::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->columnSpanFull(),
                        TextInput::make('seo_description')->columnSpanFull(),
                        FileUpload::make('og_image')->directory('pages/seo')->columnSpanFull(),
                    ]),
            ])->columnSpanFull()->columns(2),

            // DÓŁ: BUILDER
            Section::make('Projektant strony')
                ->description('Dodawaj i edytuj sekcje. Możesz zmieniać ich kolejność przeciągając.')
                ->schema([
                    Builder::make('content')
                        ->label('') // Pusta etykieta dla czystości
                        ->blocks(SharedBlocks::get())
                        ->collapsible()
                        ->collapsed() // Domyślnie zwinięte - KLUCZOWE DLA UX
                        ->cloneable() // Pozwala duplikować sekcje
                        ->blockNumbers(false)
                        ->addActionLabel('Dodaj nową sekcję'),
                ])->columnSpanFull(),
        ]);
    }
}
