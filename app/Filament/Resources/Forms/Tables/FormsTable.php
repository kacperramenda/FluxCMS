<?php

namespace App\Filament\Resources\Forms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;


class FormsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Nazwa formularza
                TextColumn::make('name')
                    ->label('Nazwa')
                    ->searchable()
                    ->sortable(),

                // Handle (identyfikator) w ładnym badge'u
                TextColumn::make('handle')
                    ->label('Identyfikator (handle)')
                    ->badge()
                    ->color('gray')
                    ->copyable(), // Pozwala skopiować handle jednym kliknięciem

                // Licznik zgłoszeń - to jest super przydatne!
                // Musisz mieć relację "submissions" w modelu Form
                TextColumn::make('submissions_count')
                    ->label('Zgłoszenia')
                    ->counts('submissions')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                // Data utworzenia
                TextColumn::make('created_at')
                    ->label('Utworzono')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Tu możesz dodać filtry w przyszłości
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
