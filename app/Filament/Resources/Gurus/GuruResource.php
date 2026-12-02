<?php

namespace App\Filament\Resources\Gurus;

use App\Filament\Resources\Gurus\Pages;
use App\Models\Guru;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use UnitEnum;

class GuruResource extends Resource
{
    protected static ?string $model = Guru::class;
    
    protected static string|UnitEnum|null $navigationGroup = 'Data Master'; 

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    
    protected static ?string $navigationLabel = 'Data Guru';
    
    protected static ?string $pluralLabel = 'Data Guru';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function form(Schema $schema): Schema
    {
        return \App\Filament\Resources\Gurus\Schemas\GuruForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return \App\Filament\Resources\Gurus\Tables\GurusTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGurus::route('/'),
            'create' => Pages\CreateGuru::route('/create'),
            'edit' => Pages\EditGuru::route('/{record}/edit'),
        ];
    }
}