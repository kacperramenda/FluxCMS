<?php

namespace App\Filament\Resources\Forms\RelationManagers;

use App\Filament\Resources\Forms\FormResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\KeyValue;

class SubmissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'submissions';

    public function table(Table $table): Table
    {
        return $table
            ->heading(false)
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('data')
                    ->label('Treść wiadomości')
                    ->formatStateUsing(fn($state) => collect($state)
                        ->map(fn($val, $key) => "<b>{$key}</b>: {$val}")
                        ->join('<br>'))
                    ->html(),
            ])
            ->recordAction('view')

            // 2. Tutaj definiujemy listę dostępnych akcji (przycisków)
            ->recordActions([
                ViewAction::make()
                    ->label('Zobacz')
                    ->modalHeading('Szczegóły zgłoszenia')
                    ->form([
                        // KeyValue świetnie nadaje się do wyświetlania Twojego JSONa 'data'
                        KeyValue::make('data')
                            ->label('Dane z formularza')
                            ->keyLabel('Pole')
                            ->valueLabel('Wartość'),
                    ]),
                DeleteAction::make(),
            ]);
    }
}
