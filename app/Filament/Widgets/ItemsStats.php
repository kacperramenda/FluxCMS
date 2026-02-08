<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ItemsStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 2;

    public static function canView(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        // Show widget if user can manage at least one content type
        if ($user->role->canManagePages()) {
            return true;
        }
        
        if (settings('enable_blog', true) && $user->role->canManagePosts()) {
            return true;
        }
        
        if (settings('enable_ecommerce', false) && $user->role->canManageProducts()) {
            return true;
        }

        return false;
    }

    protected function getColumns(): int
    {
        $stats = $this->getStats();
        return count($stats) ?: 1;
    }

    protected function getStats(): array
    {
        $user = Auth::user();
        if (!$user) {
            return [];
        }

        $stats = [];

        // Add Pages stat if user can manage pages
        if ($user->role->canManagePages()) {
            $stats[] = Stat::make('Strony', Page::count())
                ->description('Wszystkie strony')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('success')
                ->url('/admin/pages');
        }

        // Add Posts stat if user can manage posts and blog is enabled
        if (settings('enable_blog', true) && $user->role->canManagePosts()) {
            $stats[] = Stat::make('Wpisy', Post::count())
                ->description('Wszystkie wpisy blogowe')
                ->descriptionIcon('heroicon-o-chat-bubble-bottom-center-text')
                ->color('info')
                ->url('/admin/posts');
        }

        // Add Products stat if user can manage products and ecommerce is enabled
        if (settings('enable_ecommerce', false) && $user->role->canManageProducts()) {
            $activeProducts = Product::where('is_active', true)->count();
            $stats[] = Stat::make('Produkty', Product::count())
                ->description($activeProducts . ' aktywnych')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('warning')
                ->url('/admin/products');
        }

        return $stats;
    }
}
