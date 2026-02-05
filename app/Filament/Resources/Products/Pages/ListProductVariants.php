<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductVariantResource;
use Filament\Resources\Pages\ListRecords;

class ListProductVariants extends ListRecords
{
    protected static string $resource = ProductVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions will be defined in resource if needed
        ];
    }
}
