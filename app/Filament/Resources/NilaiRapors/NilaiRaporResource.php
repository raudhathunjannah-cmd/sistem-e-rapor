<?php

namespace App\Filament\Resources\NilaiRapors;

use App\Filament\Resources\NilaiRapors\Pages\CreateNilaiRapor;
use App\Filament\Resources\NilaiRapors\Pages\EditNilaiRapor;
use App\Filament\Resources\NilaiRapors\Pages\ListNilaiRapors;
use App\Filament\Resources\NilaiRapors\Schemas\NilaiRaporForm;
use App\Filament\Resources\NilaiRapors\Tables\NilaiRaporsTable;
use App\Models\NilaiRapor;
use UnitEnum;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NilaiRaporResource extends Resource
{
    protected static ?string $model = NilaiRapor::class;

    protected static string|UnitEnum|null $navigationGroup = 'Akademik'; 

    protected static ?string $navigationLabel = 'Input Rapor';

    protected static ?string $pluralLabel = 'Daftar Rapor Siswa';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'semester';

    public static function form(Schema $schema): Schema
    {
        return NilaiRaporForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NilaiRaporsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNilaiRapors::route('/'),
            'create' => CreateNilaiRapor::route('/create'),
            'edit' => EditNilaiRapor::route('/{record}/edit'),
        ];
    }
    
    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'guru', 'kepsek']);
    }
    
    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'guru']);
    }
}
