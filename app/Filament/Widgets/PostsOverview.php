<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class PostsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    public static function canView(): bool
    {
        if (!settings('enable_blog', true)) {
            return false;
        }
        return Auth::user()?->role->canManagePosts() ?? false;
    }

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Wpisy', Post::count())
                ->description('Wszystkie wpisy blogowe')
                ->descriptionIcon('heroicon-o-chat-bubble-bottom-center-text')
                ->color('info')
                ->url('/admin/posts'),
        ];
    }
}
