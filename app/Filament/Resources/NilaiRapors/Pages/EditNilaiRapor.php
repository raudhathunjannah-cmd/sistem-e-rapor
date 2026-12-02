<?php

namespace App\Filament\Resources\NilaiRapors\Pages;

use App\Filament\Resources\NilaiRapors\NilaiRaporResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNilaiRapor extends EditRecord
{
    protected static string $resource = NilaiRaporResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
