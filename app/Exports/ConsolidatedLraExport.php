<?php

namespace App\Exports;

use App\Models\ConsolidatedLra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ConsolidatedLraExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private $periodeId;

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
    }

    public function collection()
    {
        return ConsolidatedLra::where('periode_id', $this->periodeId)
            ->with('periode')
            ->get();
    }

    public function headings(): array
    {
        return [
            ['LAPORAN REALISASI ANGGARAN KONSOLIDASI'],
            ['UPTD LABORATORIUM ESDM'],
            [''],
            [
                'Kode Rekening',
                'Nama Rekening',
                'Anggaran (SIPD)',
                'Realisasi (SIPD)',
                'Anggaran (BLUD)',
                'Realisasi (BLUD)',
                'Total Anggaran',
                'Total Realisasi',
                'Lebih/(Kurang)',
                '%'
            ]
        ];
    }

    public function map($row): array
    {
        return [
            $row->kode_rekening,
            $row->nama_rekening,
            $row->anggaran_sipd,
            $row->realisasi_sipd,
            $row->anggaran_blud,
            $row->realisasi_blud,
            $row->anggaran_total,
            $row->realisasi_total,
            $row->lebih_kurang,
            $row->persentase . '%'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true, 'size' => 12]],
            4 => ['font' => ['bold' => true]],
        ];
    }
}
