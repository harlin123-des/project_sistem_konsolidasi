<?php

namespace App\Filament\Resources\ValidasiLaporanResource\Pages;

use App\Filament\Resources\ValidasiLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditValidasiLaporan extends EditRecord
{
    protected static string $resource = ValidasiLaporanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
