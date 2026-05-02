<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\ImportDataLaporan; // Pastikan untuk mengimpor model yang benar

class StatusLaporan extends Widget
{
    protected static string $view = 'filament.widgets.status-laporan';
    // PENTING: Mengambil 6 dari 12 kolom agar lebarnya cuma setengah layar
    protected int | string | array $columnSpan = 6;

    protected function getViewData(): array
    {
        return [
            // Menghitung jumlah file yang sudah diupload untuk tiap kategori (menggunakan versi SIPD sebagai indikator utama)
            'lra' => ImportDataLaporan::whereNotNull('file_lra_sipd')->count(),
            'lo' => ImportDataLaporan::whereNotNull('file_lo_sipd')->count(),
            'lak' => ImportDataLaporan::whereNotNull('file_lak_sipd')->count(),
            'lpsal' => ImportDataLaporan::whereNotNull('file_lpsal_sipd')->count(),
            'neraca' => ImportDataLaporan::whereNotNull('file_neraca_sipd')->count(),
            'lpe' => ImportDataLaporan::whereNotNull('file_lpe_sipd')->count(),
            'calk' => ImportDataLaporan::whereNotNull('file_calk_sipd')->count(),
            
            // Mengambil 2 aktivitas terbaru untuk bagian Recent Activity
            'recentActivities' => ImportDataLaporan::latest('updated_at')->take(2)->get(),
        ];
    }
}
