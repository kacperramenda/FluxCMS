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
}
