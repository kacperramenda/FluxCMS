<?php

namespace App\Filament\Widgets;

use App\Models\FormSubmission;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentSubmissions extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                FormSubmission::query()->with('form')->latest()
            )
            ->heading('Ostatnie zgłoszenia w formularzach')
            ->columns([
                Tables\Columns\TextColumn::make('form.name')
                    ->label('Formularz')
                    ->sortable(),

                Tables\Columns\TextColumn::make('data')
                    ->label('Dane')
                    ->formatStateUsing(fn($state) => collect($state)
                        ->take(2)
                        ->map(fn($val, $key) => "<b>{$key}</b>: {$val}")
                        ->join(', '))
                    ->html()
                    ->limit(5),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Action::make('view')
                    ->label('Zobacz')
                    ->icon('heroicon-o-eye')
                    ->url(fn(FormSubmission $record): string => "/admin/forms/{$record->form_id}"),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 5]);
    }
}
