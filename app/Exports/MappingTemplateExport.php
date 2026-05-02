<?php

namespace App\Exports;

use App\Models\KodeRekening;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MappingTemplateExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Ambil semua kode rekening yang ada di Master Data
        // Sebagai bahan untuk user membuat mapping
        return KodeRekening::orderBy('kode_rekening')->get();
    }

    public function headings(): array
    {
        return [
            'sipd_kode_rekening',
            'blud_kode_rekening',
            'nama_konsolidasi',
            'jenis_laporan',
            'INFO: Nama Asli Master (Jangan Diubah)',
        ];
    }

    public function map($row): array
    {
        return [
            $row->kode_rekening, // Defaultkan sipd asalnya sama dengan master
            $row->kode_rekening, // Defaultkan blud asalnya sama dengan master
            $row->nama_rekening, // Rekomendasi nama konsolidasi
            'LRA',
            $row->nama_rekening, // Info untuk user
        ];
    }
}
