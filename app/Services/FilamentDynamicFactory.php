<?php

namespace App\Services;

use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\RichEditor; // <--- UPEWNIJ SIĘ, ŻE TO JEST ZAIMPORTOWANE
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;

class FilamentDynamicFactory
{
    public static function build(array $definitions): array
    {
        $fields = [];
        $processedKeys = [];

        foreach ($definitions as $index => $field) {
            if (in_array($index, $processedKeys)) continue;

            $name = $field['name'];

            // Box Model (Padding/Margin)
            if (preg_match('/^(margin|padding)Top$/', $name, $matches)) {
                $prefix = $matches[1];
                $groupFields = self::findBoxModelSiblings($prefix, $definitions, $index, $processedKeys);

                if (count($groupFields) === 4) {
                    $fields[] = Fieldset::make(ucfirst($prefix))
                        ->schema([
                            Grid::make(4)->schema($groupFields)
                        ])
                        ->extraAttributes(['class' => 'compact-box-model']);
                    continue;
                }
            }

            $fields[] = self::createField($field);
        }

        return $fields;
    }

    protected static function createField(array $field)
    {
        // Tutaj odbywa się mapowanie z JSON (DB) na Komponent Filamenta
        $instance = match ($field['type']) {
            'text' => TextInput::make($field['name']),

            'textarea' => Textarea::make($field['name'])
                ->rows(3),

            // --- NOWOŚĆ: OBSŁUGA RICH EDITOR ---
            'rich_editor' => RichEditor::make($field['name'])
                ->columnSpanFull() // Edytor zawsze na całą szerokość
                ->toolbarButtons([ // Opcjonalnie: konfiguracja paska narzędzi
                    'bold',
                    'italic',
                    'link',
                    'bulletList',
                    'orderedList',
                    'h2',
                    'h3'
                ]),

            // Alias dla rich_editor (używany w bazie danych)
            'rich_text' => RichEditor::make($field['name'])
                ->columnSpanFull()
                ->toolbarButtons([
                    'bold',
                    'italic',
                    'link',
                    'bulletList',
                    'orderedList',
                    'h2',
                    'h3'
                ]),

            // Alias dla rich_editor (używany w visual builderze)
            'text_editor' => RichEditor::make($field['name'])
                ->columnSpanFull()
                ->toolbarButtons([
                    'bold',
                    'italic',
                    'link',
                    'bulletList',
                    'orderedList',
                    'h2',
                    'h3'
                ]),
            // -----------------------------------

            'image' => MediaPicker::make($field['name'])
                ->image(),

            // Legacy FileUpload for backwards compatibility
            'file_upload' => FileUpload::make($field['name'])
                ->image()
                ->directory('components')
                ->multiple(false)
                ->formatStateUsing(fn($state) => is_string($state) ? [$state] : ($state ?? []))
                ->dehydrateStateUsing(fn($state) => is_array($state) ? ($state[0] ?? null) : $state),

            'color' => ColorPicker::make($field['name'])->default('#000000'),

            'toggle' => Toggle::make($field['name']),

            'select' => Select::make($field['name'])->options($field['options'] ?? []),

            // Jeśli typ nie zostanie rozpoznany, tworzy zwykły input (dlatego widziałeś błąd)
            default => TextInput::make($field['name']),
        };

        if (method_exists($instance, 'extraInputAttributes')) {
            $instance->extraInputAttributes(['style' => 'font-size: 0.9rem; padding: 6px;']);
        }

        return $instance->label($field['label'] ?? ucfirst($field['name']));
    }

    // ... (reszta funkcji findBoxModelSiblings bez zmian)
    protected static function findBoxModelSiblings(string $prefix, array $definitions, int $startIndex, array &$processedKeys): array
    {
        $directions = ['Top', 'Right', 'Bottom', 'Left'];
        $foundComponents = [];
        $tempIndices = [];

        foreach ($directions as $dir) {
            $target = $prefix . $dir;
            foreach ($definitions as $idx => $def) {
                if ($def['name'] === $target) {
                    $foundComponents[] = self::createField($def)->label($dir)->placeholder('-');
                    $tempIndices[] = $idx;
                    break;
                }
            }
        }

        if (count($foundComponents) === 4) {
            $processedKeys = array_merge($processedKeys, $tempIndices);
            return $foundComponents;
        }
        return [];
    }
}
