<?php

namespace App\Imports;

use App\Models\MappingKonsolidasi;
use App\Models\Coa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithFormatData;
use Illuminate\Support\Facades\Log;

class MappingKonsolidasiImport implements ToModel, WithHeadingRow, WithFormatData
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Debugging row data
        // Log::info('Importing Mapping row:', $row);

        $kodeKonsolidasi = $row['kode_rekening'] ?? $row['kode_konsolidasi'] ?? $row['kode_akun'] ?? null;
        
        if (!$kodeKonsolidasi) {
            return null;
        }

        // Find the COA record by kode_akun
        $coa = Coa::where('kode_akun', $kodeKonsolidasi)->first();

        if (!$coa) {
            // If COA not found, we might want to log it or skip
            Log::warning("COA with kode_akun {$kodeKonsolidasi} not found during mapping import.");
            return null;
        }

        return MappingKonsolidasi::updateOrCreate(
            ['coa_id' => $coa->id],
            [
                'kode_konsolidasi' => $coa->kode_akun,
                'nama_konsolidasi' => $coa->nama_akun,
                'kode_sipd' => $row['kode_sipd'] ?? $row['sipd_kode'] ?? null,
                'nama_sipd' => $row['nama_sipd'] ?? $row['sipd_nama'] ?? null,
                'kode_blud' => $row['kode_blud'] ?? $row['blud_kode'] ?? null,
                'nama_blud' => $row['nama_blud'] ?? $row['blud_nama'] ?? null,
            ]
        );
    }

    public function headingRow(): int
    {
        return 1; // Adjust if necessary based on user's file
    }
}
