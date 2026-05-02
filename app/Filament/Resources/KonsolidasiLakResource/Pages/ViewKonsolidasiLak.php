<?php

namespace App\Filament\Resources\KonsolidasiLakResource\Pages;

use App\Filament\Resources\KonsolidasiLakResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKonsolidasiLak extends ViewRecord
{
    protected static string $resource = KonsolidasiLakResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No edit actions
        ];
    }
}
