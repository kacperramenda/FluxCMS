<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Numer zamówienia')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_name')
                    ->label('Klient')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'processing',
                        'primary' => 'shipped',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Oczekujące',
                        'processing' => 'W realizacji',
                        'shipped' => 'Wysłane',
                        'completed' => 'Zakończone',
                        'cancelled' => 'Anulowane',
                        default => $state,
                    }),

                BadgeColumn::make('payment_status')
                    ->label('Płatność')
                    ->colors([
                        'success' => 'paid',
                        'warning' => 'unpaid',
                        'danger' => 'refunded',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid' => 'Opłacone',
                        'unpaid' => 'Nieopłacone',
                        'refunded' => 'Zwrócone',
                        default => $state,
                    }),

                TextColumn::make('total_amount')
                    ->label('Kwota')
                    ->money('PLN')
                    ->sortable(),

                TextColumn::make('items_count')
                    ->label('Produkty')
                    ->counts('items')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Data utworzenia')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Oczekujące',
                        'processing' => 'W realizacji',
                        'shipped' => 'Wysłane',
                        'completed' => 'Zakończone',
                        'cancelled' => 'Anulowane',
                    ]),

                SelectFilter::make('payment_status')
                    ->label('Status płatności')
                    ->options([
                        'unpaid' => 'Nieopłacone',
                        'paid' => 'Opłacone',
                        'refunded' => 'Zwrócone',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
