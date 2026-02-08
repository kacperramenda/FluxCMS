<?php

namespace App\Filament\Widgets;

use App\Models\FormSubmission;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Forms\Components\KeyValue;
use Illuminate\Support\Facades\Auth;

class RecentSubmissions extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return Auth::user()?->role->canManageForms() ?? false;
    }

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
                ViewAction::make()
                    ->label('Zobacz')
                    ->modalHeading('Szczegóły zgłoszenia')
                    ->form([
                        KeyValue::make('data')
                            ->label('Dane z formularza')
                            ->keyLabel('Pole')
                            ->valueLabel('Wartość'),
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 5]);
    }
}
