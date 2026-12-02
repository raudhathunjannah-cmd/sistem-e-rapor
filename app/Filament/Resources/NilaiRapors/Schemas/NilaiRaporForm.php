<?php

namespace App\Filament\Resources\NilaiRapors\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class NilaiRaporForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // BAGIAN 1: IDENTITAS (Pilih Siswa & Semester)
                \Filament\Schemas\Components\Section::make('Identitas Rapor')
                    ->schema([
                        Select::make('siswa_id')
                            ->relationship('siswa', 'nama_lengkap')
                            ->label('Pilih Siswa')
                            ->searchable()
                            ->required(),
                        Select::make('semester')
                            ->options(['1 (satu)' => '1 (satu)', '2 (dua)' => '2 (dua)'])->required(),
                        TextInput::make('kelompok_usia')->default('5 - 6 Tahun')->required(),
                    ])->columns(3),

                // BAGIAN 2: TAB-TAB DESKRIPSI
                \Filament\Schemas\Components\Tabs::make('Deskripsi Perkembangan')
                    ->tabs([
                        \Filament\Schemas\Components\Tabs\Tab::make('Nilai Agama & Budi Pekerti')
                            ->schema([
                                Textarea::make('deskripsi_agama_capaian')->label('Capaian (Hal ini ditunjukkan...)')->rows(8),
                                Textarea::make('deskripsi_agama_bimbingan')->label('Bimbingan (Namun demikian...)')->rows(5),
                            ]),
                        \Filament\Schemas\Components\Tabs\Tab::make('Jati Diri')
                            ->schema([
                                Textarea::make('deskripsi_jati_diri_capaian')->label('Capaian')->rows(8),
                                Textarea::make('deskripsi_jati_diri_bimbingan')->label('Bimbingan')->rows(5),
                            ]),
                        \Filament\Schemas\Components\Tabs\Tab::make('Dasar Literasi & STEAM')
                            ->schema([
                                Textarea::make('deskripsi_literasi_capaian')->label('Capaian')->rows(8),
                                Textarea::make('deskripsi_literasi_bimbingan')->label('Bimbingan')->rows(5),
                            ]),
                        \Filament\Schemas\Components\Tabs\Tab::make('Kokurikuler')
                            ->schema([
                                Textarea::make('deskripsi_kokurikuler')->label('Deskripsi Proyek (Membatik, dll)')->rows(6),
                            ]),
                    ]),

                // BAGIAN 3: PERTUMBUHAN & REFLEKSI
                \Filament\Schemas\Components\Section::make('Pertumbuhan & Refleksi')
                    ->schema([
                        TextInput::make('berat_badan')->label('Berat Badan')->placeholder('Cth: Sesuai tingkat usianya'),
                        TextInput::make('tinggi_badan')->label('Tinggi Badan')->placeholder('Cth: Sesuai tingkat usianya'),
                        TextInput::make('lingkar_kepala')->label('Lingkar Kepala')->placeholder('Cth: Sesuai tingkat usianya'),
                        
                        Textarea::make('refleksi_berkembang')->label('1. Hal apa yang sudah berkembang pada diri Ananda?')->rows(2),
                        Textarea::make('refleksi_perlu_dikembangkan')->label('2. Hal apa saja yang masih perlu dikembangkan?')->rows(2),
                        Textarea::make('refleksi_langkah_orangtua')->label('3. Langkah-langkah yang dapat dilakukan orang tua?')->rows(2),
                    ])->columns(3),

                // BAGIAN 4: KEHADIRAN & GURU
                \Filament\Schemas\Components\Section::make('Kehadiran & Guru')
                    ->schema([
                        TextInput::make('sakit')->numeric()->default(0),
                        TextInput::make('izin')->numeric()->default(0),
                        TextInput::make('tanpa_keterangan')->numeric()->default(0),
                        TextInput::make('guru_kelas')->label('Nama Guru Kelas'),
                        TextInput::make('guru_pendamping')->label('Nama Guru Pendamping'),
                    ])->columns(3),
            ]);
    }
}
