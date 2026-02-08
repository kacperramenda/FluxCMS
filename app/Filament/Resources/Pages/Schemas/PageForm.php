<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Forms\Components\MediaPicker;
use App\Filament\Resources\Shared\SharedBlocks;
use App\Models\Template;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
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
                        MediaPicker::make('og_image')->image()->columnSpanFull(),
                    ]),
            ])->columnSpanFull()->columns(2),

            // SZABLON
            Section::make('Szablon')
                ->description('Wybierz szablon strony. Bloki szablonu (np. nawigacja, stopka) będą automatycznie dodane do każdej strony.')
                ->schema([
                    Select::make('template_id')
                        ->label('Szablon')
                        ->options(Template::active()->pluck('name', 'id'))
                        ->searchable()
                        ->nullable()
                        ->helperText('Szablon zawiera bloki wspólne dla wielu stron (np. header, footer). Edycja szablonu zmieni wszystkie strony które go używają.')
                ])->columnSpanFull()
                ->collapsible(),

            // DÓŁ: BUILDER
            Section::make('Treść strony')
                ->description('Dodawaj bloki treści specyficzne dla tej strony. Bloki z szablonu (np. nawigacja) nie są tu widoczne - są wstawiane automatycznie.')
                ->schema([
                    Builder::make('page_content')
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
