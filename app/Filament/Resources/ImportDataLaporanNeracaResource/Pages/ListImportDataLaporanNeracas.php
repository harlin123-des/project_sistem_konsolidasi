<?php

namespace App\Filament\Resources\ImportDataLaporanNeracaResource\Pages;

use App\Filament\Resources\ImportDataLaporanNeracaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListImportDataLaporanNeracas extends ListRecords
{
    protected static string $resource = ImportDataLaporanNeracaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
