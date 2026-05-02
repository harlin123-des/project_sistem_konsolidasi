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

            Stat::make('Triwulan', Periode::where('jenis_periode', 'triwulan')->count() . ' Periode')
                ->description('Total triwulan')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color('info') // warna biru untuk triwulan
                ->chart([7, 3, 4, 5, 6, 3, 7]), 

            //Stat::make('Semester', Periode::where('jenis_periode', 'semester')->count() . ' Periode')
                //->description('Total semester')
                //->descriptionIcon('heroicon-m-arrow-trending-down')
                //->color('warning') // warna kuning untuk semester
                //->chart([7, 3, 4, 5, 6, 3, 7]), 
            //Stat::make('Tahun', Periode::where('jenis_periode', 'tahun')->count() . ' Periode')
                //->description('Total tahun')
                //->descriptionIcon('heroicon-m-calendar')
                //->color('primary') // warna biru untuk tahun
                //->chart([7, 3, 4, 5, 6, 3, 7]), 
        ];
    }
}
