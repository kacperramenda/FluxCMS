<?php

namespace App\Services;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\RichEditor;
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

            // --- UX: GRUPOWANIE MARGINESÓW (4 w rzędzie) ---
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
        $instance = match ($field['type']) {
            'text' => TextInput::make($field['name']),
            'textarea' => Textarea::make($field['name'])->rows(3),
            'rich_editor' => RichEditor::make($field['name']),

            // --- FIX NA BŁĄD WEWNĘTRZNY LARAVELA ---
            'image' => FileUpload::make($field['name'])
                ->image()
                ->directory('components')
                ->multiple(false)
                // Naprawia: "foreach() argument must be of type array, string given"
                ->formatStateUsing(fn($state) => is_string($state) ? [$state] : ($state ?? []))
                ->dehydrateStateUsing(fn($state) => is_array($state) ? ($state[0] ?? null) : $state),
            // ----------------------------------------

            'color' => ColorPicker::make($field['name'])->default('#ffffff'),
            'select' => Select::make($field['name'])->options($field['options'] ?? []),
            default => TextInput::make($field['name']),
        };

        // UX: Mniejsze fonty dla pól tekstowych
        if (method_exists($instance, 'extraInputAttributes')) {
            $instance->extraInputAttributes(['style' => 'font-size: 0.9rem; padding: 6px;']);
        }

        return $instance->label($field['label'] ?? ucfirst($field['name']));
    }

    protected static function findBoxModelSiblings(string $prefix, array $definitions, int $startIndex, array &$processedKeys): array
    {
        $directions = ['Top', 'Right', 'Bottom', 'Left'];
        $foundComponents = [];
        $tempIndices = [];

        foreach ($directions as $dir) {
            $target = $prefix . $dir;
            foreach ($definitions as $idx => $def) {
                if ($def['name'] === $target) {
                    $foundComponents[] = self::createField($def)->label($dir)->placeholder('0');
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
