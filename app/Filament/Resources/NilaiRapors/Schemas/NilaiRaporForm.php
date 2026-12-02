<?php

namespace App\Filament\Resources\NilaiRapors\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload; // <-- Tambahkan ini
use Filament\Schemas\Schema;

class NilaiRaporForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ==========================================
                // IDENTITAS RAPOR
                // ==========================================
                \Filament\Schemas\Components\Section::make('Identitas Rapor')
                    ->schema([
                        Select::make('siswa_id')
                            ->relationship('siswa', 'nama_lengkap')
                            ->label('Nama Siswa')
                            ->required(),
                        Select::make('semester')
                            ->options(['1 (satu)' => '1 (satu)', '2 (dua)' => '2 (dua)'])
                            ->required(),
                        TextInput::make('kelompok_usia')
                            ->default('5 - 6 Tahun')
                            ->required(),
                    ])->columns(3),

                // ==========================================
                // NILAI AGAMA & FOTO
                // ==========================================
                \Filament\Schemas\Components\Section::make('Nilai Agama dan Budi Pekerti')
                    ->schema([
                        FileUpload::make('foto_agama')
                            ->label('Upload Foto Aktivitas (Agama)')
                            ->image()
                            ->directory('foto-rapor')
                            ->columnSpanFull(),
                        Textarea::make('deskripsi_agama_capaian')
                            ->label('Capaian (Hal ini ditunjukkan...)')
                            ->rows(6)
                            ->columnSpanFull(),
                        Textarea::make('deskripsi_agama_bimbingan')
                            ->label('Bimbingan (Namun demikian...)')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                // ==========================================
                // JATI DIRI & FOTO
                // ==========================================
                \Filament\Schemas\Components\Section::make('Jati Diri')
                    ->schema([
                        FileUpload::make('foto_jati_diri')
                            ->label('Upload Foto Aktivitas (Jati Diri)')
                            ->image()
                            ->directory('foto-rapor')
                            ->columnSpanFull(),
                        Textarea::make('deskripsi_jati_diri_capaian')
                            ->label('Capaian')
                            ->rows(6)
                            ->columnSpanFull(),
                        Textarea::make('deskripsi_jati_diri_bimbingan')
                            ->label('Bimbingan')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                // ==========================================
                // LITERASI & FOTO
                // ==========================================
                \Filament\Schemas\Components\Section::make('Dasar Literasi dan STEAM')
                    ->schema([
                        FileUpload::make('foto_literasi')
                            ->label('Upload Foto Aktivitas (Literasi)')
                            ->image()
                            ->directory('foto-rapor')
                            ->columnSpanFull(),
                        Textarea::make('deskripsi_literasi_capaian')
                            ->label('Capaian')
                            ->rows(6)
                            ->columnSpanFull(),
                        Textarea::make('deskripsi_literasi_bimbingan')
                            ->label('Bimbingan')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                // ==========================================
                // KOKURIKULER & FOTO
                // ==========================================
                \Filament\Schemas\Components\Section::make('Kokurikuler (Proyek)')
                    ->schema([
                        FileUpload::make('foto_kokurikuler')
                            ->label('Upload Foto Proyek')
                            ->image()
                            ->directory('foto-rapor')
                            ->columnSpanFull(),
                        Textarea::make('deskripsi_kokurikuler')
                            ->label('Deskripsi Proyek (Membatik, dll)')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                // ==========================================
                // PERTUMBUHAN
                // ==========================================
                \Filament\Schemas\Components\Section::make('Laporan Pertumbuhan Fisik')
                    ->schema([
                        TextInput::make('berat_badan')->label('Berat Badan'),
                        TextInput::make('tinggi_badan')->label('Tinggi Badan'),
                        TextInput::make('lingkar_kepala')->label('Lingkar Kepala'),
                    ])->columns(3),

                // ==========================================
                // KEHADIRAN & GURU
                // ==========================================
                \Filament\Schemas\Components\Section::make('Kehadiran & Guru')
                    ->schema([
                        TextInput::make('sakit')->numeric()->default(0)->label('Sakit'),
                        TextInput::make('izin')->numeric()->default(0)->label('Izin'),
                        TextInput::make('tanpa_keterangan')->numeric()->default(0)->label('Tanpa Keterangan'),
                        TextInput::make('guru_kelas')->label('Nama Guru Kelas'),
                        TextInput::make('guru_pendamping')->label('Nama Guru Pendamping'),
                    ])->columns(3),
            ]);
    }
}