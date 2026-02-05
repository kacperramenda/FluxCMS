<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductVariantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductVariant extends CreateRecord
{
    protected static string $resource = ProductVariantResource::class;
}
