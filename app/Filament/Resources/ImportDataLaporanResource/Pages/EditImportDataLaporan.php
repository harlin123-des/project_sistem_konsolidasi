<?php

namespace App\Filament\Resources\ImportDataLaporanResource\Pages;

use App\Filament\Resources\ImportDataLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditImportDataLaporan extends EditRecord
{
    protected static string $resource = ImportDataLaporanResource::class;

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
}
