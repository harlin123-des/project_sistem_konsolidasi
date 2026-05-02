<?php

namespace App\Filament\Resources\ImportDataLaporanLakResource\Pages;

use App\Filament\Resources\ImportDataLaporanLakResource;
use Filament\Resources\Pages\ListRecords;

class ListImportDataLaporanLaks extends ListRecords
{
    protected static string $resource = ImportDataLaporanLakResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),
        ];
    }
}
