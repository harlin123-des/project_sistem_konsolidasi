<?php

namespace App\Filament\Resources\ValidasiLaporanResource\Pages;

use App\Filament\Resources\ValidasiLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListValidasiLaporans extends ListRecords
{
    protected static string $resource = ValidasiLaporanResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTabs(): array
    {
        return [
            'lra' => \Filament\Resources\Components\Tab::make('LRA')
                ->modifyQueryUsing(fn ($query) => $query->where('tipe_laporan', 'lra')),
            'lo' => \Filament\Resources\Components\Tab::make('LO')
                ->modifyQueryUsing(fn ($query) => $query->where('tipe_laporan', 'lo')),
            'neraca' => \Filament\Resources\Components\Tab::make('Neraca')
                ->modifyQueryUsing(fn ($query) => $query->where('tipe_laporan', 'neraca')),
            'lak' => \Filament\Resources\Components\Tab::make('LAK')
                ->modifyQueryUsing(fn ($query) => $query->where('tipe_laporan', 'lak')),
            'lpsal' => \Filament\Resources\Components\Tab::make('LPSAL')
                ->modifyQueryUsing(fn ($query) => $query->where('tipe_laporan', 'lpsal')),
            'lpe' => \Filament\Resources\Components\Tab::make('LPE')
                ->modifyQueryUsing(fn ($query) => $query->where('tipe_laporan', 'lpe')),
        ];
    }
}
