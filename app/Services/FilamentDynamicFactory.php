<?php

namespace App\Services;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;

class FilamentDynamicFactory
{
    public static function build(array $definitions): array
    {
        $fields = [];

        foreach ($definitions as $def) {
            $field = match ($def['type']) {
                'text' => TextInput::make($def['name']),
                'textarea' => Textarea::make($def['name']),
                'rich_editor' => RichEditor::make($def['name'])->dehydrated(true),
                'image' => FileUpload::make($def['name'])->image()->directory('page-content')->disk('public')->visibility('public'),
                default => TextInput::make($def['name']),
            };

            $fields[] = $field->label($def['label']);
        }

        return $fields;
    }
}
