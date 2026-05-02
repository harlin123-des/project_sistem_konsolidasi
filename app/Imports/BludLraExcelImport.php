<?php

namespace App\Imports;

use App\Models\BludLra;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class BludLraExcelImport implements ToCollection, WithChunkReading
{
    private $periodeId;
    private $kodeIndex = null;
    private $namaIndex = null;
    private $anggaranIndex = null;
    private $realisasiIndex = null;
    
    // Cache untuk optimasi
    private $masterCodes = [];
    private $mappedCodes = [];
    
    // Simpan error tanpa menghentikan proses
    public $importErrors = [];

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
        
        // Pre-load data ke memori
        $this->masterCodes = \App\Models\KodeRekening::pluck('kode_rekening')->flip()->toArray();
        $this->mappedCodes = \App\Models\MappingKonsolidasi::where('jenis_laporan', 'LRA')->pluck('blud_kode_rekening')->flip()->toArray();
    }

    public function collection(Collection $rows)
    {
        $upsertData = [];

        foreach ($rows as $row) {
            $rowArray = $row->toArray();

            // 1. Cari index kolom secara dinamis
            if ($this->kodeIndex === null || $this->namaIndex === null || $this->anggaranIndex === null || $this->realisasiIndex === null) {
                foreach ($rowArray as $index => $val) {
                    $valStr = strtolower(trim(strval($val)));
                    if (str_contains($valStr, 'kode') && str_contains($valStr, 'rekening')) {
                        $this->kodeIndex = $index;
                    } elseif (str_contains($valStr, 'nama') && str_contains($valStr, 'rekening')) {
                        $this->namaIndex = $index;
                    } elseif (str_contains($valStr, 'anggaran')) {
                        $this->anggaranIndex = $index;
                    } elseif (str_contains($valStr, 'realisasi')) {
                        $this->realisasiIndex = $index;
                    }
                }
                continue; 
            }

            $kodeRekening = trim(strval($rowArray[$this->kodeIndex] ?? ''));
            $namaRekening = trim(strval($rowArray[$this->namaIndex] ?? ''));
            $anggaran = $this->parseMoney($rowArray[$this->anggaranIndex] ?? 0);
            $realisasi = $this->parseMoney($rowArray[$this->realisasiIndex] ?? 0);

            if (empty($kodeRekening) || empty($namaRekening)) {
                continue;
            }

            if (!preg_match('/^[0-9]+(\.[0-9]+)*$/', $kodeRekening)) {
                continue;
            }

            // 4. VALIDASI INTEGRITAS (Soft Validation)
            if (!isset($this->masterCodes[$kodeRekening])) {
                $this->importErrors[] = "Kode BLUD '{$kodeRekening}' tidak ada di Master.";
                continue;
            }

            if (!isset($this->mappedCodes[$kodeRekening])) {
                $this->importErrors[] = "Kode BLUD '{$kodeRekening}' belum di-mapping.";
                continue;
            }

            $lebihKurang = $realisasi - $anggaran;
            $persentase = $anggaran > 0 ? ($realisasi / $anggaran) * 100 : 0;

            $upsertData[] = [
                'periode_id' => $this->periodeId,
                'kode_rekening' => $kodeRekening,
                'nama_rekening' => $namaRekening,
                'anggaran' => $anggaran,
                'realisasi' => $realisasi,
                'lebih_kurang' => $lebihKurang,
                'persentase' => round($persentase, 2),
            ];
        }

        if (!empty($upsertData)) {
            BludLra::upsert(
                $upsertData,
                ['periode_id', 'kode_rekening'],
                ['nama_rekening', 'anggaran', 'realisasi', 'lebih_kurang', 'persentase']
            );
        }
    }

    private function parseMoney($value)
    {
        if (is_numeric($value)) return $value;
        $clean = preg_replace('/[^0-9,\.-]/', '', $value);
        if (strpos($clean, ',') !== false && strpos($clean, '.') !== false) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (strpos($clean, ',') !== false) {
             $clean = str_replace(',', '.', $clean);
        }
        return (float) $clean;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
