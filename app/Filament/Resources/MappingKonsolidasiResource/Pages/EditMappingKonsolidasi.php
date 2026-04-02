<?php

namespace App\Filament\Resources\MappingKonsolidasiResource\Pages;

use App\Filament\Resources\MappingKonsolidasiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMappingKonsolidasi extends EditRecord
{
    protected static string $resource = MappingKonsolidasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
