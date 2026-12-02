<?php

namespace App\Filament\Resources\NilaiRapors\Tables;

use Filament\Actions\Action; 
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NilaiRaporsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.nama_lengkap')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('semester')
                    ->searchable(),
                TextColumn::make('kelompok_usia')
                    ->searchable(),
                TextColumn::make('berat_badan')
                    ->searchable(),
                TextColumn::make('tinggi_badan')
                    ->searchable(),
                TextColumn::make('lingkar_kepala')
                    ->searchable(),
                TextColumn::make('sakit')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('izin')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tanpa_keterangan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('guru_kelas')
                    ->searchable(),
                TextColumn::make('guru_pendamping')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('cetak_pdf')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn ($record) => route('cetak.rapor', $record->id))
                    ->openUrlInNewTab(),


                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}