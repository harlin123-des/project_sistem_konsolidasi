<?php

namespace App\Filament\Resources\ImportDataLaporanResource\Pages;

use App\Filament\Resources\ImportDataLaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\ValidasiLaporan;
use Illuminate\Support\Facades\DB;

class CreateImportDataLaporan extends CreateRecord
{
    protected static string $resource = ImportDataLaporanResource::class;
    // INI YANG KAMU TAMBAHKAN
    protected function afterCreate(): void
    {
        $importData = $this->record; 

        // Sistem akan otomatis membuatkan baris di tabel Validasi
        //Kode ini berfungsi untuk otomatis membuat baris di menu Validasi Laporan sesaat setelah kamu klik "Save" di menu Import.
        ValidasiLaporan::updateOrCreate(
            ['periode_id' => $importData->periode], 
            [
                'file_sipd_lengkap' => $importData->jenis_sistem === 'SIPD' ? true : DB::raw('file_sipd_lengkap'),
                'file_blud_lengkap' => $importData->jenis_sistem === 'BLUD' ? true : DB::raw('file_blud_lengkap'),
                'status_validasi' => 'Belum Dicek',
                'log_terakhir' => 'Menunggu validasi format untuk ' . $importData->jenis_sistem,
            ]
        );
    }
}
