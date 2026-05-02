<?php

namespace App\Imports;

use App\Models\BludLak;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class BludLakExcelImport implements ToCollection, WithChunkReading, WithCalculatedFormulas
{
    private $periodeId;
    private $kodeIndex = null;
    private $namaIndex = null;
    private $anggaranIndex = null;
    private $realisasiIndex = null;
    
    // Cache untuk optimasi performansi
    private $masterCodes = [];
    private $nameToCodeMap = [];
    
    public $importErrors = [];

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
        
        // Pre-load data ke memori
        $masterData = \App\Models\KodeRekening::all();
        $this->masterCodes = $masterData->pluck('kode_rekening')->flip()->toArray();
        
        $this->nameToCodeMap = $masterData->pluck('kode_rekening', 'nama_rekening')
            ->mapWithKeys(fn($item, $key) => [strtolower(trim($key)) => $item])
            ->toArray();
    }

    public function collection(Collection $rows)
    {
        $upsertData = [];
        $rowCount = 0;

        foreach ($rows as $row) {
            $rowArray = $row->toArray();
            $rowCount++;

            if ($this->namaIndex === null || ($this->anggaranIndex === null && $this->realisasiIndex === null)) {
                $tahunIndices = [];
                // Hindari baris judul
                if ($rowCount < 3) continue;

                foreach ($rowArray as $index => $val) {
                    $valStr = strtolower(trim(strval($val)));
                    if (empty($valStr)) continue;

                    if ($this->kodeIndex === null && (str_contains($valStr, 'kode') || str_contains($valStr, 'akun'))) {
                        $this->kodeIndex = $index;
                    } elseif ($this->namaIndex === null && (str_contains($valStr, 'nama') || str_contains($valStr, 'uraian') || str_contains($valStr, 'rekening'))) {
                        $this->namaIndex = $index;
                    } elseif ($this->anggaranIndex === null && (str_contains($valStr, 'anggaran') || str_contains($valStr, 'pagu') || str_contains($valStr, 'plafon'))) {
                        $this->anggaranIndex = $index;
                    } elseif ($this->realisasiIndex === null && (str_contains($valStr, 'realisasi') || str_contains($valStr, 'jumlah') || str_contains($valStr, 'total') || str_contains($valStr, 'nilai'))) {
                        $this->realisasiIndex = $index;
                    } elseif (str_contains($valStr, 'tahun')) {
                        $tahunIndices[] = $index;
                    }
                }
                
                if (count($tahunIndices) >= 2 && $this->anggaranIndex === null && $this->realisasiIndex === null) {
                    $this->realisasiIndex = $tahunIndices[0]; // Tahun berjalan
                    $this->anggaranIndex = $tahunIndices[1];  // Tahun sebelumnya
                }
                
                if ($rowCount >= 4 && $this->namaIndex === null) {
                    $this->namaIndex = 1; 
                    $this->realisasiIndex = 3; 
                    $this->anggaranIndex = 4; 
                } else {
                    if ($this->namaIndex !== null && $this->realisasiIndex !== null) continue;
                    continue;
                }
            }

            $kodeRekening = $this->kodeIndex !== null ? trim(strval($rowArray[$this->kodeIndex] ?? '')) : '';
            $namaRekening = trim(strval($rowArray[$this->namaIndex] ?? ''));
            $anggaran = $this->parseMoney($rowArray[$this->anggaranIndex] ?? 0);
            $realisasi = $this->parseMoney($rowArray[$this->realisasiIndex] ?? 0);

            if (empty($namaRekening)) continue;
            
            if ($anggaran == 0 && $realisasi == 0 && empty($kodeRekening)) {
                if (!preg_match('/Arus Kas|Aktivitas|Penerimaan|Pengeluaran|Surplus|Defisit|Saldo/i', $namaRekening)) {
                    continue;
                }
            }

            if (empty($kodeRekening)) {
                $searchName = strtolower($namaRekening);
                if (isset($this->nameToCodeMap[$searchName])) {
                    $kodeRekening = $this->nameToCodeMap[$searchName];
                } else {
                    $kodeRekening = ''; 
                }
            }

            if (!empty($kodeRekening) && !isset($this->masterCodes[$kodeRekening])) {
                $this->importErrors[] = "Info: Kode '{$kodeRekening}' (dari '{$namaRekening}') tidak ada di Master.";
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
            \App\Models\BludLak::where('periode_id', $this->periodeId)->delete();
            \App\Models\BludLak::insert($upsertData);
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
