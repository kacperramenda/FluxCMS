<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Forms\Components\MediaPicker;
use App\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informacje o kategorii')
                ->schema([
                    TextInput::make('name')
                        ->label('Nazwa')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set, $get) {
                            if (!$get('slug') || $get('slug') === Str::slug($get('name'))) {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(Category::class, 'slug', ignoreRecord: true)
                        ->helperText('Adres URL kategorii'),

                    Select::make('parent_id')
                        ->label('Kategoria nadrzędna')
                        ->options(function ($record) {
                            $query = Category::query()->orderBy('name');

                            // Exclude current category and its children to prevent circular references
                            if ($record) {
                                $query->where('id', '!=', $record->id)
                                    ->where(function ($q) use ($record) {
                                        $q->whereNull('parent_id')
                                            ->orWhere('parent_id', '!=', $record->id);
                                    });
                            }

                            return $query->pluck('name', 'id');
                        })
                        ->searchable()
                        ->nullable()
                        ->helperText('Zostaw puste dla kategorii głównej'),

                    Textarea::make('description')
                        ->label('Opis')
                        ->rows(3)
                        ->maxLength(1000),

                    MediaPicker::make('image')
                        ->label('Obrazek')
                        ->image(),

                    TextInput::make('order')
                        ->label('Kolejność')
                        ->numeric()
                        ->default(0)
                        ->helperText('Mniejsze liczby będą wyświetlane pierwsze'),

                    Toggle::make('is_active')
                        ->label('Aktywna')
                        ->default(true)
                        ->helperText('Nieaktywne kategorie nie będą widoczne na stronie'),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}
