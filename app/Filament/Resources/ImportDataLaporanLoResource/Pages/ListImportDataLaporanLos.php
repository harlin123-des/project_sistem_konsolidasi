<?php

namespace App\Filament\Resources\ImportDataLaporanLoResource\Pages;

use App\Filament\Resources\ImportDataLaporanLoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListImportDataLaporanLos extends ListRecords
{
    protected static string $resource = ImportDataLaporanLoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
