<?php

namespace App\Filament\Resources\Templates\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Podstawowe informacje')
                    ->description('Nazwa i opis szablonu')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nazwa szablonu')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, callable $set) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->rules(['alpha_dash'])
                            ->helperText('Identyfikator szablonu (automatycznie generowany)'),

                        Textarea::make('description')
                            ->label('Opis')
                            ->rows(3)
                            ->helperText('Krótki opis szablonu, aby łatwiej go było znaleźć'),

                        Toggle::make('is_active')
                            ->label('Aktywny')
                            ->helperText('Czy szablon jest dostępny do użycia')
                            ->default(true),
                    ])->columns(2),

                Section::make('Miniatura')
                    ->description('Podgląd szablonu')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Miniatura szablonu')
                            ->image()
                            ->imageEditor()
                            ->directory('templates/thumbnails')
                            ->helperText('Opcjonalny obrazek podglądu szablonu'),
                    ]),
            ]);
    }
}
