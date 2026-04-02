<?php

namespace App\Filament\Resources\ImportDataLaporanResource\Pages;

use App\Filament\Resources\ImportDataLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Resource\Widgets\ImportStats;

class ListImportDataLaporans extends ListRecords
{
    protected static string $resource = ImportDataLaporanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

protected function getHeaderWidgets(): array
{
    return [
        // Tambahkan \App di depannya untuk memastikan jalurnya benar
        // \App\Filament\Resources\ImportDataLaporanResource\Widgets\ImportStats::class,
        ImportStats::class,  
    ];
}
}
