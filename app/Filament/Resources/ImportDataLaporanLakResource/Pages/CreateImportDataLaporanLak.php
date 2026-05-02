<?php

namespace App\Filament\Resources\ImportDataLaporanLakResource\Pages;

use App\Filament\Resources\ImportDataLaporanLakResource;
use Filament\Resources\Pages\CreateRecord;

class CreateImportDataLaporanLak extends CreateRecord
{
    protected static string $resource = ImportDataLaporanLakResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tipe_laporan'] = 'lak';
        return $data;
    }
}
