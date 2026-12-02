<?php

namespace App\Filament\Resources\Siswas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Data Diri Anak')
                    ->schema([
                        TextInput::make('nama_lengkap')->required(),
                        TextInput::make('nama_panggilan'),
                        TextInput::make('nomor_induk')->required()->unique(ignoreRecord: true),
                        Select::make('jenis_kelamin')
                            ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                            ->required(),
                        TextInput::make('tempat_lahir')
                            ->required(),
                        DatePicker::make('tanggal_lahir')
                            ->required(),
                        Select::make('agama')
                            ->options([
                                'Islam' => 'Islam',
                                'Katolik' => 'Katolik',
                                'Protestan' => 'Protestan',
                                'Hindu' => 'Hindu',
                                'Buddha' => 'Buddha',
                                'Konghucu' => 'Konghucu',
                            ])
                            ->required(),
                        TextInput::make('anak_ke')->numeric()->required(),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Data Orang Tua & Alamat')
                    ->schema([
                        TextInput::make('nama_ayah')->required(),
                        TextInput::make('nama_ibu')->required(),
                        TextInput::make('pekerjaan_ayah')->required(),
                        TextInput::make('pekerjaan_ibu')->required(),
                        
                        // INI DIA KODE UNTUK AKUN ORANG TUA
                        Select::make('user_id')
                            ->label('Akun Orang Tua (Email)')
                            ->relationship('user', 'email')
                            ->searchable()
                            ->preload(),
                        
                        Textarea::make('jalan')->label('Jalan/Dusun')->columnSpanFull(),
                        TextInput::make('desa_kelurahan')->label('Desa/Kelurahan'),
                        TextInput::make('kecamatan')->label('Kecamatan'),
                        TextInput::make('kabupaten')->label('Kabupaten/Kota'),
                        TextInput::make('provinsi')->label('Provinsi'),
                    ])->columns(2),
            ]);
    }
}