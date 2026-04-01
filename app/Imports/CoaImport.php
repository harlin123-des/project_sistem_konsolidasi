<?php

namespace App\Imports;

use App\Models\Coa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithFormatData;

class CoaImport implements ToModel, WithStartRow, WithFormatData
{
    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Based on simplified format:
        // Index 0: Kode rekening
        // Index 1: Nama rekening / Uraian
        
        $kodeRekening = $row[0] ?? null;
        $uraian = $row[1] ?? null;

        if (empty($kodeRekening) || empty($uraian)) {
            return null;
        }

        // Clean up data
        $kodeRekening = trim((string)$kodeRekening);
        $uraian = trim((string)$uraian);

        return Coa::updateOrCreate(
            ['kode_akun' => $kodeRekening],
            [
                'nama_akun' => $uraian,
                'header_akun' => substr($kodeRekening, 0, 1), 
            ]
        );
    }
}
