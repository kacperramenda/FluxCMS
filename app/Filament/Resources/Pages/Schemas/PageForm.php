<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Resources\Shared\SharedBlocks; // Importujemy nasze bloki
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ustawienia strony')
                ->schema([
                    TextInput::make('title')
                        ->label('Tytuł strony')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn($state, Set $set) => $set('slug', Str::slug($state))),

                    TextInput::make('slug')
                        ->label('URL (slug)')
                        ->unique('pages', 'slug', ignoreRecord: true),
                ]),

            Section::make('SEO')
                ->schema([
                    TextInput::make('seo_title'),
                    TextInput::make('seo_description'),
                    FileUpload::make('og_image')->directory('pages/seo'),
                ])->collapsed(),

            Section::make('Projektant strony')
                ->schema([
                    Builder::make('content')
                        ->label('Sekcje strony')
                        ->collapsible()
                        ->live()
                        ->blocks(SharedBlocks::get()), // UŻYCIE WSPÓLNYCH BLOKÓW
                ])->columnSpanFull(),
        ]);
    }
}
