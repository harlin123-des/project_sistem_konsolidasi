<?php

namespace App\Filament\Resources\ImportDataLaporanResource\Pages;

use App\Filament\Resources\ImportDataLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateImportDataLaporan extends CreateRecord
{
    protected static string $resource = ImportDataLaporanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
