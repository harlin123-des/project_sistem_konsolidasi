<?php

namespace App\Filament\Resources\KonsolidasiLoResource\Pages;

use App\Filament\Resources\KonsolidasiLoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKonsolidasiLo extends ListRecords
{
    protected static string $resource = KonsolidasiLoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

