<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Resources\Shared\SharedBlocks;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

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
                        FileUpload::make('thumbnail')->label('Miniaturka')->directory('posts')->columnSpanFull(),

                        Section::make('Status')->schema([
                            Toggle::make('is_published')->label('Opublikowany'),
                            DateTimePicker::make('published_at')->label('Data publikacji'),
                        ])->columnSpanFull(),
                    ])->columnSpanFull(),
                Fieldset::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->columnSpanFull(),
                        TextInput::make('seo_description')->columnSpanFull(),
                        FileUpload::make('og_image')->directory('pages/seo')->columnSpanFull(),
                    ]),
            ])->columnSpanFull(),
            Section::make('Projektant treści')
                ->schema([
                    Builder::make('content')
                        ->label('Sekcje posta')
                        ->blocks(SharedBlocks::get()),
                ])->columnSpanFull(),
        ]);
    }
}
