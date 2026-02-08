<?php

namespace App\Filament\Resources\ShopPages\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShopPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nazwa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Typ')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'shop' => 'success',
                        'product' => 'info',
                        'cart' => 'warning',
                        'checkout' => 'danger',
                        'order-confirmation' => 'primary',
                        default => 'secondary',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'shop' => 'Sklep',
                        'product' => 'Produkt',
                        'cart' => 'Koszyk',
                        'checkout' => 'Zamówienie',
                        'order-confirmation' => 'Potwierdzenie zamówienia',
                        default => $state,
                    }),
                TextColumn::make('created_at')
                    ->label('Data utworzenia')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('visual_builder')
                    ->label('Edytor wizualny')
                    ->icon(Heroicon::PencilSquare)
                    ->url(fn($record) => route('visual-builder.shop-page', $record->id)),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('type');
    }
}
