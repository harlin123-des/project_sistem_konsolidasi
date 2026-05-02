<?php

namespace App\Filament\Resources\Resource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\ImportDataLaporan;

class ImportStats extends BaseWidget
{
    protected function getColumns(): int
    {
        return 2; // Mengatur grid atas menjadi 2 kolom agar sejajar dengan tabel
    }
    protected function getStats(): array
    {
        return [
           Stat::make('Total Import', ImportDataLaporan::count() . ' Catatan')
                ->description('Total data terimport')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('danger') // Warna Merah
                ->chart([7, 3, 4, 5, 6, 3, 7]), // Ini akan memunculkan garis bawah dibagian card

            Stat::make('Import Bulan Ini', ImportDataLaporan::whereMonth('created_at', now()->month)->count() . ' Catatan')
                ->description('Data bulan berjalan')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success') // Warna Hijau
                ->chart([7, 3, 4, 5, 6, 3, 7]), // Ini akan memunculkan garis bawah dibagian card

        ];
    }
}
