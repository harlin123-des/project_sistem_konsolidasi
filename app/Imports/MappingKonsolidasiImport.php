<?php

namespace App\Imports;

use App\Models\MappingKonsolidasi;
use App\Models\KodeRekening;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MappingKonsolidasiImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $sipdCode = trim($row['sipd_kode_rekening'] ?? '');
            $bludCode = trim($row['blud_kode_rekening'] ?? '');
            $nama = trim($row['nama_konsolidasi'] ?? '');
            $jenis = trim($row['jenis_laporan'] ?? 'LRA');

            if (empty($sipdCode) && empty($bludCode)) {
                continue;
            }

            // Validasi keberadaan kode di Master Data (Opsional tapi disarankan)
            if (!empty($sipdCode)) {
                $exists = KodeRekening::where('kode_rekening', $sipdCode)->exists();
                if (!$exists) continue; // Atau throw error jika ingin ketat
            }

            if (!empty($bludCode)) {
                $exists = KodeRekening::where('kode_rekening', $bludCode)->exists();
                if (!$exists) continue;
            }

            MappingKonsolidasi::updateOrCreate(
                [
                    'sipd_kode_rekening' => $sipdCode,
                    'blud_kode_rekening' => $bludCode,
                ],
                [
                    'nama_konsolidasi' => $nama,
                    'jenis_laporan' => $jenis,
                ]
            );
        }
    }
}
