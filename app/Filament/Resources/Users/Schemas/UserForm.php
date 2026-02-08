<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $roleOptions = Role::options();
        
        // If current user is not super admin, remove super admin from options
        if (Auth::user()?->role !== Role::SUPER_ADMIN) {
            unset($roleOptions[Role::SUPER_ADMIN->value]);
        }

        return $schema
            ->components([
                Section::make('Dane użytkownika')
                    ->schema([
                        TextInput::make('name')
                            ->label('Imię i nazwisko')
                            ->required()
                            ->maxLength(255),
                        
                        TextInput::make('email')
                            ->label('Adres email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        
                        Select::make('role')
                            ->label('Rola')
                            ->options($roleOptions)
                            ->default(Role::WRITER->value)
                            ->required()
                            ->helperText('Super Admin ma pełny dostęp, Admin wszystko oprócz komponentów, Redaktor tylko wpisy i media.'),
                    ]),
                
                Section::make('Hasło')
                    ->schema([
                        TextInput::make('password')
                            ->label('Hasło')
                            ->password()
                            ->dehydrateStateUsing(fn($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(255)
                            ->helperText(fn(string $context): string => 
                                $context === 'edit' 
                                    ? 'Pozostaw puste, aby nie zmieniać hasła.' 
                                    : 'Minimum 8 znaków.'
                            ),
                        
                        TextInput::make('password_confirmation')
                            ->label('Potwierdź hasło')
                            ->password()
                            ->dehydrated(false)
                            ->required(fn(string $context, $get): bool => 
                                $context === 'create' || filled($get('password'))
                            )
                            ->same('password')
                            ->maxLength(255),
                    ])
                    ->collapsible(),
            ]);
    }
}
