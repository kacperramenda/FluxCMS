<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ProductsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    public static function canView(): bool
    {
        if (!settings('enable_ecommerce', false)) {
            return false;
        }
        return Auth::user()?->role->canManageProducts() ?? false;
    }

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
        ];
    }
}
