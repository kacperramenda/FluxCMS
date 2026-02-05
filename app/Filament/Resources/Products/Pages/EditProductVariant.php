<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductVariantResource;
use Filament\Resources\Pages\EditRecord;

class EditProductVariant extends EditRecord
{
    protected static string $resource = ProductVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions like delete will be auto-added
        ];
    }
}
