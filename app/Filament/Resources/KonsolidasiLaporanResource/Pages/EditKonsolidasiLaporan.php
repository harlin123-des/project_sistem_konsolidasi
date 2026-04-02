<?php

namespace App\Filament\Resources\KonsolidasiLaporanResource\Pages;

use App\Filament\Resources\KonsolidasiLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKonsolidasiLaporan extends EditRecord
{
    protected static string $resource = KonsolidasiLaporanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
