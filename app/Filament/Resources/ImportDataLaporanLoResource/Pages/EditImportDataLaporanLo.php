<?php

namespace App\Filament\Resources\ImportDataLaporanLoResource\Pages;

use App\Filament\Resources\ImportDataLaporanLoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditImportDataLaporanLo extends EditRecord
{
    protected static string $resource = ImportDataLaporanLoResource::class;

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
        $data['tipe_laporan'] = 'lo';
        return $data;
    }
}

