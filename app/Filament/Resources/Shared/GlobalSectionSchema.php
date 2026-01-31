<?php

namespace App\Filament\Resources\Shared;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;

class GlobalSectionSchema
{
    public static function get(): array
    {
        return [
            Section::make('Wygląd i Układ')
                ->icon('heroicon-o-paint-brush')
                ->collapsible()
                ->collapsed() // Domyślnie zwinięte, żeby nie zasłaniać treści
                ->schema([

                    // 1. KONTENER I KOLORY (Grid 2-kolumnowy)
                    Grid::make(2)->schema([
                        Group::make([
                            Toggle::make('is_container')
                                ->label('Kontener')
                                ->helperText('Treść zostanie umieszczona w kontenerze o stałej szerokości.')
                                ->default(true),

                            TextInput::make('maxWidth')
                                ->label('Maks. szerokość')
                                ->placeholder('np. 1200px'),

                            ColorPicker::make('text_color')
                                ->label('Kolor tekstu')
                                ->default('#000000'),

                            ColorPicker::make('background_color')
                                ->label('Kolor tła'),

                            TextInput::make('borderRadius')
                                ->label('Zaokrąglenie rogów')
                                ->placeholder('np. 8px'),

                            \Filament\Forms\Components\Select::make('shadow')
                                ->label('Cień')
                                ->options([
                                    '' => 'Brak',
                                    'shadow-sm' => 'Mały',
                                    'shadow-md' => 'Średni',
                                    'shadow-lg' => 'Duży',
                                    'shadow-xl' => 'Bardzo duży',
                                ]),
                        ]),

                        FileUpload::make('background_image')
                            ->label('Zdjęcie tła')
                            ->image()
                            ->directory('sections/backgrounds')
                            ->imagePreviewHeight('100'),
                    ]),

                    // 2. BOXY (Marginesy i Paddingi)
                    Grid::make(2)->schema([
                        self::makeBoxModel('padding', 'Wewnętrzne odstępy (Padding)'),
                        self::makeBoxModel('margin', 'Zewnętrzne odstępy (Margin)'),
                    ]),
                ]),
        ];
    }

    /**
     * Helper do generowania 4 pól w rzędzie (Top, Right, Bottom, Left)
     */
    private static function makeBoxModel(string $type, string $label): Fieldset
    {
        return Fieldset::make($label)
            ->schema([
                Grid::make(4)->schema([
                    TextInput::make("{$type}Top")->label('Top')->placeholder('-'),
                    TextInput::make("{$type}Right")->label('Right')->placeholder('-'),
                    TextInput::make("{$type}Bottom")->label('Bottom')->placeholder('-'),
                    TextInput::make("{$type}Left")->label('Left')->placeholder('-'),
                ])->columnSpanFull()
            ])
            ->extraAttributes(['class' => 'compact-box-model']); // Twoja klasa CSS
    }
}
