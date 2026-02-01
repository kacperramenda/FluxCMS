<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('visual_builder')
                ->label('Edytor wizualny')
                ->icon('heroicon-o-eye')
                ->url(fn() => route('visual-builder.page', ['page' => $this->record->id]))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }

    /**
     * Mutate form data before filling.
     * Restore media IDs from _id fields if the main field contains a URL.
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Process content blocks to restore media IDs
        if (isset($data['content']) && is_array($data['content'])) {
            $data['content'] = array_map(function ($block) {
                if (isset($block['data']['fields_data']) && is_array($block['data']['fields_data'])) {
                    $block['data']['fields_data'] = $this->restoreMediaIds($block['data']['fields_data']);
                }
                return $block;
            }, $data['content']);
        }

        return $data;
    }

    /**
     * Restore media IDs from _id suffix fields when main field has URL.
     */
    protected function restoreMediaIds(array $fieldsData): array
    {
        $imageFields = ['image', 'background_image', 'photo', 'thumbnail', 'avatar', 'cover', 'banner', 'logo'];

        foreach ($imageFields as $field) {
            // If we have a _id field and the main field is a URL, restore the ID
            if (isset($fieldsData[$field . '_id']) && is_numeric($fieldsData[$field . '_id'])) {
                $mainValue = $fieldsData[$field] ?? null;
                // Check if main field is a URL (not an ID)
                if ($mainValue !== null && is_string($mainValue) && (str_starts_with($mainValue, 'http') || str_starts_with($mainValue, '/'))) {
                    $fieldsData[$field] = (int) $fieldsData[$field . '_id'];
                }
            }
        }

        return $fieldsData;
    }
}
