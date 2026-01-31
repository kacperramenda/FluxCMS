<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ItemsStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 3;

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $activeProducts = Product::where('is_active', true)->count();
        $lowStock = Product::where('is_active', true)->where('stock', '<=', 5)->count();

        return [
            Stat::make('Strony', Page::count())
                ->description('Wszystkie strony')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('success')
                ->url('/admin/pages'),
            Stat::make('Wpisy', Post::count())
                ->description('Wszystkie wpisy blogowe')
                ->descriptionIcon('heroicon-o-chat-bubble-bottom-center-text')
                ->color('info')
                ->url('/admin/posts'),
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
