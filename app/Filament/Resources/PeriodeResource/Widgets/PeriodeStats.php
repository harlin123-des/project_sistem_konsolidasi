<?php

namespace App\Filament\Resources\PeriodeResource\Widgets;

use App\Models\Periode;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PeriodeStats extends BaseWidget
{
    protected static ?int $columns = 5; // jumlah kolom
    protected int | string | array $columnSpan = 'full';
    protected function getStats(): array
    {
        return [
            Stat::make('Total Periode', Periode::count() . ' Catatan')
                ->description('Total data tersimpan')
                ->descriptionIcon('heroicon-m-folder') //Menambahkan icon di deskripsi
                ->color('danger')
                ->chart([7, 3, 4, 5, 6, 3, 7]), // Ini akan memunculkan garis bawah dibagian card

            Stat::make('Tahun Aktif', now()->year)
                ->description('Tahun Saat Ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success') // warna hijau untuk tahun aktif
                ->chart([7, 3, 4, 5, 6, 3, 7]), 


        ];
    }
}
