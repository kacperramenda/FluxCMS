<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class RecentOrders extends BaseWidget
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

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()->with('items')->latest()->limit(5, 5)
            )
            ->heading('Ostatnie zamówienia')
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('Numer')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Klient')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer_email')
                    ->label('Email')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Kwota')
                    ->money('PLN')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Oczekujące',
                        'processing' => 'W realizacji',
                        'shipped' => 'Wysłane',
                        'completed' => 'Zrealizowane',
                        'cancelled' => 'Anulowane',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing', 'shipped' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\BadgeColumn::make('payment_status')
                    ->label('Płatność')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid' => 'Opłacone',
                        'unpaid' => 'Nieopłacone',
                        'refunded' => 'Zwrócone',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'paid',
                        'warning' => 'unpaid',
                        'danger' => 'refunded',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Action::make('view')
                    ->label('Zobacz')
                    ->url(fn(Order $record): string => "/admin/orders/{$record->id}")
                    ->icon('heroicon-o-eye'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
