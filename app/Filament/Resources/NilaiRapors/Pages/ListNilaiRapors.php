<?php

namespace App\Filament\Resources\NilaiRapors\Pages;

use App\Filament\Resources\NilaiRapors\NilaiRaporResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNilaiRapors extends ListRecords
{
    protected static string $resource = NilaiRaporResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
