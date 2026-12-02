<?php

namespace App\Filament\Resources\Gurus\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class GuruForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Data Akun Login')
                    ->description('Email dan password ini akan digunakan oleh guru untuk login ke sistem.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap (Untuk Akun)')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email Login')
                            ->email()
                            ->required()
                            ->unique(table: 'users', column: 'email', ignorable: fn ($record) => $record?->user),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),
                    ])->columns(3),

                \Filament\Schemas\Components\Section::make('Data Profil Guru')
                    ->schema([
                        TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap di Rapor')
                            ->required(),
                        TextInput::make('nuptk')
                            ->label('NUPTK'),
                        TextInput::make('no_hp')
                            ->label('No HP'),
                        Select::make('jenis_kelamin')
                            ->options(['L' => 'Laki-laki', 'P' => 'Perempuan']),
                        Textarea::make('alamat')
                            ->label('Alamat')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}