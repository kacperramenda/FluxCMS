<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class PagesOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 1;

    public static function canView(): bool
    {
        return Auth::user()?->role->canManagePages() ?? false;
    }

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Strony', Page::count())
                ->description('Wszystkie strony')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('success')
                ->url('/admin/pages'),

        ];
    }
}
