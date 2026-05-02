<?php

namespace App\Filament\Widgets;

use App\Models\ImportDataLaporan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    protected function getStats(): array
    {
        return [
           // Menghitung data yang statusnya 'Draft' (file < 7)
            Stat::make('Draft', ImportDataLaporan::where('status', 'Draft')->count())
                ->description('Belum divalidasi')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),

            // Menghitung data yang statusnya 'Siap Validasi' (file = 7)
            Stat::make('Validasi', ImportDataLaporan::where('status', 'Siap Validasi')->count())
                ->description('Sedang diproses')
                ->descriptionIcon('heroicon-m-clock')
                ->color('primary'),

            // Sesuai mockup Figma kamu
            Stat::make('Siap Konsolidasi', ImportDataLaporan::where('status', 'Siap Konsolidasi')->count() ?? 0)
                ->description('Lolos validasi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Selesai', ImportDataLaporan::where('status', 'Selesai')->count() ?? 0)
                ->description('Sudah dikonsolidasi')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('info'),
        
        ];
    }
}
