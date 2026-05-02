<?php

namespace App\Filament\Resources\PeriodeResource\Pages;

use App\Filament\Resources\PeriodeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
//tambahan untuk widget quickinfo
use App\Filament\Resources\PeriodeResource\Widgets\PeriodeQuickInfo;
use App\Filament\Resources\PeriodeResource\Widgets\PeriodeStats;

class ListPeriodes extends ListRecords
{
    protected static string $resource = PeriodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //Actions\CreateAction::make(),
            
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PeriodeStats::class,      // Kartu statistik
        ];
    }

    public function getHeaderWidgetsColumns(): int | array
{
    return 5; // Memastikan widget disusun menumpuk ke bawah
}

}
