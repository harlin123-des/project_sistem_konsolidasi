<?php

namespace App\Filament\Resources\ImportDataLaporanNeracaResource\Pages;

use App\Filament\Resources\ImportDataLaporanNeracaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateImportDataLaporanNeraca extends CreateRecord
{
    protected static string $resource = ImportDataLaporanNeracaResource::class;
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tipe_laporan'] = 'neraca';
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
