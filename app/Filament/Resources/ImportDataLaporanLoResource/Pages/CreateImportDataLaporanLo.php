<?php

namespace App\Filament\Resources\ImportDataLaporanLoResource\Pages;

use App\Filament\Resources\ImportDataLaporanLoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateImportDataLaporanLo extends CreateRecord
{
    protected static string $resource = ImportDataLaporanLoResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tipe_laporan'] = 'lo';
        return $data;
    }
}
