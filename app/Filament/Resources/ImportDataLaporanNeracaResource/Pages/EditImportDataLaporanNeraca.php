<?php

namespace App\Filament\Resources\ImportDataLaporanNeracaResource\Pages;

use App\Filament\Resources\ImportDataLaporanNeracaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditImportDataLaporanNeraca extends EditRecord
{
    protected static string $resource = ImportDataLaporanNeracaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['tipe_laporan'] = 'neraca';
        return $data;
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
