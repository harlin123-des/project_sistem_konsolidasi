<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class StatusChart extends ChartWidget
{
    protected int | string | array $columnSpan = 6; // 6 dari 12 kolom untuk setengah layar
    
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        return [
            'datasets' => [
            [
                'label' => 'Status Laporan',
                'data' => [
                    \App\Models\ImportDataLaporan::where('status', 'Selesai')->count(),
                    \App\Models\ImportDataLaporan::where('status', 'Draft')->count(),
                    \App\Models\ImportDataLaporan::where('status', 'Siap Konsolidasi')->count(),
                    \App\Models\ImportDataLaporan::where('status', 'Siap Validasi')->count(),
                ],
                // Gunakan kode warna HEX yang mirip dengan Figma kamu
                'backgroundColor' => [
                    '#3b82f6', // Biru (Selesai)
                    '#f59e0b', // Oranye (Draft)
                    '#10b981', // Hijau (Siap Konsolidasi)
                    '#eab308', // Kuning (Validasi)
                ],
            ],
        ],
        'labels' => ['Selesai', 'Draft', 'Siap Konsolidasi', 'Siap Validasi'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
