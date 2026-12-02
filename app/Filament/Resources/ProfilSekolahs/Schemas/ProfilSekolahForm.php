<?php

namespace App\Filament\Resources\ProfilSekolahs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfilSekolahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 \Filament\Schemas\Components\Section::make('Identitas TK')
                    ->schema([
                        TextInput::make('nama_tk')->required(),
                        TextInput::make('npsn')->required(),
                        TextInput::make('nss')->required(),
                        TextInput::make('alamat')->required()->columnSpanFull(),
                        TextInput::make('desa_kelurahan')->required(),
                        TextInput::make('kecamatan')->required(),
                        TextInput::make('kabupaten')->required(),
                        TextInput::make('provinsi')->required(),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Kepala Sekolah')
                    ->schema([
                        TextInput::make('kepala_sekolah')->label('Nama Kepala Sekolah'),
                        TextInput::make('nuptk_kepala_sekolah')->label('NUPTK'),
                    ])->columns(2),
            ]);
    }
}
