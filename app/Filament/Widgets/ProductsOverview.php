<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $activeProducts = Product::where('is_active', true)->count();
        $lowStock = Product::where('is_active', true)->where('stock', '<=', 5)->count();

        return [
            Stat::make('Produkty', Product::count())
                ->description($activeProducts . ' aktywnych')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('info')
                ->url('/admin/products')
                ->extraAttributes([
                    'class' => $lowStock > 0 ? 'border-l-4 border-warning-500' : '',
                ]),
        ];
    }
}
