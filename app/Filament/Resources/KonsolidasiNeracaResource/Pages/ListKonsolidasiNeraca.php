<?php

namespace App\Filament\Resources\KonsolidasiNeracaResource\Pages;

use App\Filament\Resources\KonsolidasiNeracaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKonsolidasiNeraca extends ListRecords
{
    protected static string $resource = KonsolidasiNeracaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
