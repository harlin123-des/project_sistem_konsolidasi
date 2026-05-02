<?php

namespace App\Exports;

use App\Models\ConsolidatedLo;
use App\Models\Periode;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ConsolidatedLoExport implements FromView, ShouldAutoSize, WithStyles
{
    private $periodeId;

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
    }

    public function view(): View
    {
        return view('reports.lo-excel', [
            'data' => ConsolidatedLo::where('periode_id', $this->periodeId)
                ->orderBy('sort_order', 'asc')
                ->get(),
            'periode' => Periode::find($this->periodeId)
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Center the headers
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true, 'size' => 16]],
            3 => ['font' => ['bold' => true, 'size' => 14]],
        ];
    }
}
