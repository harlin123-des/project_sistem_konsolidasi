<?php

namespace App\Filament\Resources\ImportDataLaporanLakResource\Pages;

use App\Filament\Resources\ImportDataLaporanLakResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditImportDataLaporanLak extends EditRecord
{
    protected static string $resource = ImportDataLaporanLakResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['tipe_laporan'] = 'lak';
        return $data;
    }
}
