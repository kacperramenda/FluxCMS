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
            TextInput::make('name')->label('Nazwa menu')->required()->live(onBlur: true),
            TextInput::make('handle')->label('Unikalny identyfikator')->required()->unique(ignoreRecord: true),

            Repeater::make('items')
                ->label('Elementy menu')
                ->schema([
                    TextInput::make('label')->label('Etykieta')->required(),
                    Select::make('type')
                        ->label('Typ linku')
                        ->options([
                            'page' => 'Strona wewnętrzna',
                            'custom' => 'Własny URL',
                        ])
                        ->live(),
                    // Wybór strony (tylko jeśli typ to 'page')
                    Select::make('url')
                        ->label('Wybierz stronę')
                        ->options(Page::pluck('title', 'slug'))
                        ->searchable()
                        ->visible(fn($get) => $get('type') === 'page')
                        ->required(),
                    // Wpisanie URL (tylko jeśli typ to 'custom')
                    TextInput::make('url')
                        ->label('Adres URL')
                        ->placeholder('https://google.com lub /kontakt')
                        ->visible(fn($get) => $get('type') === 'custom')
                        ->required(),
                ])
                ->reorderableWithDragAndDrop()
                ->columnSpanFull(),
        ]);
    }
}
