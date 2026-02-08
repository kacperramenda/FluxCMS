<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Forms\Components\MediaPicker;
use App\Filament\Resources\Shared\SharedBlocks;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use App\Models\Template;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make([
                Fieldset::make('Dane wpisu')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->live(onBlur: true)
                            ->columnSpanFull()
                            ->afterStateUpdated(fn($state, Set $set) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')->unique('posts', 'slug', ignoreRecord: true)->columnSpanFull(),
                        MediaPicker::make('thumbnail')->label('Miniaturka')->image()->columnSpanFull(),
                        
                        Select::make('template_id')
                            ->label('Szablon')
                            ->options(Template::all()->pluck('name', 'id'))
                            ->searchable()
                            ->nullable()
                            ->helperText('Szablon zawiera bloki, które będą wyświetlane na każdej stronie używającej tego szablonu.')
                            ->columnSpanFull(),

                        Select::make('template_id')
                            ->label('Szablon')
                            ->options(Template::all()->pluck('name', 'id'))
                            ->searchable()
                            ->nullable()
                            ->helperText('Szablon zawiera bloki, które będą wyświetlane na każdej stronie używającej tego szablonu.')
                            ->columnSpanFull(),

                        Section::make('Status')->schema([
                            Toggle::make('is_published')->label('Opublikowany'),
                            DateTimePicker::make('published_at')->label('Data publikacji'),
                        ])->columnSpanFull(),
                    ])->columnSpanFull(),
                Fieldset::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->columnSpanFull(),
                        TextInput::make('seo_description')->columnSpanFull(),
                        MediaPicker::make('og_image')->image()->columnSpanFull(),
                    ]),
            ])->columnSpanFull(),
            Section::make('Projektant treści')
                ->schema([
                    Builder::make('page_content')
                        ->label('Treść wpisu')
                        ->helperText('Dodaj bloki, które będą częścią tego wpisu. Zawartość zostanie wstawiona w miejscu "Zawartość strony" w szablonie.')
                        ->blocks(SharedBlocks::get()),
                ])->columnSpanFull(),
        ]);
    }
}
