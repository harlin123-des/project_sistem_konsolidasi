<?php

namespace App\Imports;

use App\Models\BludLo;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class BludLoExcelImport implements ToCollection, WithChunkReading
{
    private $periodeId;
    private $kodeIndex = null;
    private $namaIndex = null;
    private $anggaranIndex = null;
    private $realisasiIndex = null;
    
    // Cache untuk optimasi
    private $masterCodes = [];
    private $nameToCodeMap = [];
    private $mappedCodes = [];
    
    // Simpan error tanpa menghentikan proses
    public $importErrors = [];

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
        
        // Pre-load data ke memori
        $masterData = \App\Models\KodeRekening::all();
        $this->masterCodes = $masterData->pluck('kode_rekening')->flip()->toArray();

        // Map Nama (lowercase) ke Kode untuk lookup jika kode tidak ada di excel
        $this->nameToCodeMap = $masterData->pluck('kode_rekening', 'nama_rekening')
            ->mapWithKeys(fn($item, $key) => [strtolower(trim($key)) => $item])
            ->toArray();

        $this->mappedCodes = \App\Models\MappingKonsolidasi::where('jenis_laporan', 'LO')->pluck('blud_kode_rekening')->flip()->toArray();
    }

    public function collection(Collection $rows)
    {
        $upsertData = [];
        $rowCount = 0;

        foreach ($rows as $row) {
            $rowArray = $row->toArray();
            $rowCount++;

            // 1. Cari index kolom secara dinamis
            if ($this->namaIndex === null || ($this->anggaranIndex === null && $this->realisasiIndex === null)) {
                foreach ($rowArray as $index => $val) {
                    $valStr = strtolower(trim(strval($val)));
                    if ($this->kodeIndex === null && (str_contains($valStr, 'kode') || str_contains($valStr, 'akun'))) {
                        $this->kodeIndex = $index;
                    } elseif ($this->namaIndex === null && (str_contains($valStr, 'nama') || str_contains($valStr, 'uraian') || str_contains($valStr, 'rekening'))) {
                        $this->namaIndex = $index;
                    } elseif ($this->anggaranIndex === null && (str_contains($valStr, 'anggaran') || str_contains($valStr, 'pagu') || str_contains($valStr, 'plafon'))) {
                        $this->anggaranIndex = $index;
                    } elseif ($this->realisasiIndex === null && (str_contains($valStr, 'realisasi') || str_contains($valStr, 'jumlah') || str_contains($valStr, 'total'))) {
                        $this->realisasiIndex = $index;
                    }
                }
                
                // Fallback jika sudah lewat 3 baris tapi header belum ketemu
                if ($rowCount >= 3 && $this->namaIndex === null) {
                    $this->namaIndex = 1; 
                    $this->anggaranIndex = 2; 
                    $this->realisasiIndex = 3; 
                } else {
                    if ($this->namaIndex !== null) continue;
                    continue;
                }
            }

            // 2. Ambil data
            $kodeRekening = $this->kodeIndex !== null ? trim(strval($rowArray[$this->kodeIndex] ?? '')) : '';
            $namaRekening = trim(strval($rowArray[$this->namaIndex] ?? ''));
            $anggaran = $this->parseMoney($rowArray[$this->anggaranIndex] ?? 0);
            $realisasi = $this->parseMoney($rowArray[$this->realisasiIndex] ?? 0);

            // 3. Validasi dasar
            if (empty($namaRekening)) continue;

            if ($anggaran == 0 && $realisasi == 0 && empty($kodeRekening)) {
                if (!preg_match('/Pendapatan|Beban|Surplus|Defisit/i', $namaRekening)) {
                    continue;
                }
            }

            // --- LOOKUP KODE BY NAMA ---
            if (empty($kodeRekening)) {
                $searchName = strtolower($namaRekening);
                if (isset($this->nameToCodeMap[$searchName])) {
                    $kodeRekening = $this->nameToCodeMap[$searchName];
                } else {
                    $kodeRekening = '';
                }
            }

            // 4. VALIDASI INTEGRITAS
            if (!empty($kodeRekening) && !isset($this->masterCodes[$kodeRekening])) {
                $this->importErrors[] = "Info: Kode BLUD '{$kodeRekening}' (dari '{$namaRekening}') tidak ada di Master.";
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
                'sort_order' => $rowCount,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($upsertData)) {
            \App\Models\BludLo::where('periode_id', $this->periodeId)->delete();
            \App\Models\BludLo::insert($upsertData);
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
