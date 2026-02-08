<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class OrdersStats extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        if (!settings('enable_ecommerce', false)) {
            return false;
        }
        return Auth::user()?->role->canManageOrders() ?? false;
    }

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');

        return [
            Stat::make('Wszystkie zamówienia', $totalOrders)
                ->description('Łącznie zamówień')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('info')
                ->url('/admin/orders'),

            Stat::make('Oczekujące', $pendingOrders)
                ->description('Do realizacji')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning')
                ->url('/admin/orders?tableFilters[status][value]=pending'),

            Stat::make('Zrealizowane', $completedOrders)
                ->description('Ukończone zamówienia')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success')
                ->url('/admin/orders?tableFilters[status][value]=completed'),

            Stat::make('Przychód', number_format($totalRevenue, 2, ',', ' ') . ' PLN')
                ->description('Opłacone zamówienia')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success')
                ->url('/admin/orders?tableFilters[payment_status][value]=paid'),
        ];
    }
}
