<?php

namespace App\Imports;

use App\Models\SipdNeraca;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class SipdNeracaExcelImport implements ToCollection, WithChunkReading
{
    private $periodeId;
    private $kodeIndex = null;
    private $namaIndex = null;
    private $anggaranIndex = null;
    private $realisasiIndex = null;
    
    private $masterCodes = [];
    private $nameToCodeMap = [];
    
    public $importErrors = [];

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
        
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

            // 1. Logika Pencarian Header secara Dinamis
            if ($this->namaIndex === null) {
                $possibleValueIndexes = [];
                foreach ($rowArray as $index => $val) {
                    $valStr = strtolower(trim(strval($val)));
                    if (empty($valStr)) continue;

                    // Deteksi Kode Rekening
                    if ($this->kodeIndex === null && (str_contains($valStr, 'kode') || str_contains($valStr, 'akun'))) {
                        $this->kodeIndex = $index;
                    } 
                    
                    // Deteksi Nama (Prioritas: 'uraian' atau 'nama rekening')
                    if (($this->namaIndex === null || $index < $this->namaIndex) && 
                        (str_contains($valStr, 'nama') || str_contains($valStr, 'uraian') || str_contains($valStr, 'rekening') || str_contains($valStr, 'keterangan'))) {
                        $this->namaIndex = $index;
                    } 
                    
                    // Deteksi Saldo/Jumlah (Kumpulkan semua yang mungkin)
                    if (str_contains($valStr, 'saldo') || str_contains($valStr, 'jumlah') || str_contains($valStr, 'total') || 
                        str_contains($valStr, 'nilai') || str_contains($valStr, 'akhir') || str_contains($valStr, 'realisasi') || 
                        str_contains($valStr, 'berjalan') || str_contains($valStr, 'desember') || str_contains($valStr, 'per ') ||
                        str_contains($valStr, 'tgl') || str_contains($valStr, '31')) {
                        $possibleValueIndexes[] = $index;
                    }
                }
                
                // Pilih kolom nilai (Berusaha sangat keras mencari tahun di 20 baris pertama)
                if (!empty($possibleValueIndexes)) {
                    $detected2024 = null;
                    $detected2023 = null;
                    
                    // Scan baris-baris awal di Excel untuk mencari label tahun
                    $scanRows = $rows->slice(0, 20);
                    foreach ($scanRows as $sRow) {
                        foreach ($possibleValueIndexes as $idx) {
                            $txt = strtolower(strval($sRow[$idx] ?? ''));
                            if (str_contains($txt, '2024')) $detected2024 = $idx;
                            if (str_contains($txt, '2023')) $detected2023 = $idx;
                        }
                        if ($detected2024 !== null && $detected2023 !== null) break;
                    }
                    
                    if ($detected2024 !== null) $this->realisasiIndex = $detected2024;
                    if ($detected2023 !== null) $this->anggaranIndex = $detected2023;
                    
                    // Fallback berdasarkan layout Excel yang diberikan user:
                    // Kolom Pertaman (Kiri) = 2024 (Realisasi)
                    // Kolom Kedua (Kanan) = 2023 (Anggaran)
                    if ($this->realisasiIndex === null || $this->anggaranIndex === null) {
                        if (count($possibleValueIndexes) >= 2) {
                            $this->realisasiIndex = min($possibleValueIndexes); 
                            $this->anggaranIndex = max($possibleValueIndexes);
                        } else {
                            $this->realisasiIndex = max($possibleValueIndexes);
                        }
                    }
                }

                // Fallback HEBAT: Cari kolom yang paling banyak mengandung angka di 50 baris pertama
                if ($rowCount >= 20 && $this->realisasiIndex === null) {
                    $numericCounts = [];
                    $scanRows = $rows->slice(0, 50);
                    foreach ($scanRows as $sRow) {
                        foreach ($sRow as $sIdx => $sVal) {
                            if ($sIdx <= ($this->namaIndex ?? 0)) continue; // Skip kolom kode/nama
                            $nVal = $this->parseMoney($sVal);
                            if ($nVal != 0) {
                                $numericCounts[$sIdx] = ($numericCounts[$sIdx] ?? 0) + 1;
                            }
                        }
                    }
                    if (!empty($numericCounts)) {
                        arsort($numericCounts);
                        $this->realisasiIndex = key($numericCounts);
                    }
                }

                if ($rowCount >= 15 && $this->namaIndex === null) {
                    $this->namaIndex = 1;
                }
                
                if ($this->namaIndex !== null && $this->realisasiIndex !== null) {
                    // Header ditemukan atau fallback diaktifkan
                } else {
                    continue;
                }
            }

            $kodeRekening = $this->kodeIndex !== null ? trim(strval($rowArray[$this->kodeIndex] ?? '')) : '';
            $namaRekening = trim(strval($rowArray[$this->namaIndex] ?? ''));
            $anggaranValue = ($this->anggaranIndex !== null) ? $this->parseMoney($rowArray[$this->anggaranIndex] ?? 0) : 0;
            $realisasiValue = ($this->realisasiIndex !== null) ? $this->parseMoney($rowArray[$this->realisasiIndex] ?? 0) : 0;

            // Khusus Neraca: Jika hanya satu kolom yang ditemukan, isi keduanya dengan nilai yang sama
            // Ini untuk memastikan angka muncul baik di kolom 'anggaran' atau 'realisasi' pada sistem konsolidasi
            if ($anggaranValue == 0 && $realisasiValue != 0) $anggaranValue = $realisasiValue;
            if ($realisasiValue == 0 && $anggaranValue != 0) $realisasiValue = $anggaranValue;

            $anggaran = $anggaranValue;
            $realisasi = $realisasiValue;

            if (empty($namaRekening)) continue;
            
            // SKIP HEADER ROW: Jika nama rekening adalah judul kolom
            $lowerNama = strtolower($namaRekening);
            if ($lowerNama === 'uraian' || $lowerNama === 'nama rekening' || $lowerNama === 'nama' || $lowerNama === 'nama akun' || $lowerNama === 'rekening') {
                continue;
            }
            
            if (empty($kodeRekening)) {
                $searchName = strtolower($namaRekening);
                if (isset($this->nameToCodeMap[$searchName])) {
                    $kodeRekening = $this->nameToCodeMap[$searchName];
                }
            }

            $lebihKurang = $realisasi - $anggaran;
            $persentase = $anggaran != 0 ? ($realisasi / $anggaran) * 100 : 100; // Untuk neraca, jika ada nilai maka 100% jika anggaran 0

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
            \App\Models\SipdNeraca::where('periode_id', $this->periodeId)->delete();
            \App\Models\SipdNeraca::insert($upsertData);
        }
    }

    private function parseMoney($value)
    {
        if ($value === null || $value === '') return 0;
        if (is_numeric($value)) return (float)$value;
        
        $valStr = trim(strval($value));
        if ($valStr === '-' || $valStr === '') return 0;

        // Tangani angka dalam kurung (negatif) -> (100) menjadi -100
        $isNegative = false;
        if (preg_match('/^\(.*\)$/', $valStr)) {
            $isNegative = true;
            $valStr = trim($valStr, '()');
        }

        // Deteksi Format Indonesia (titik ribuan, koma desimal) 
        // Contoh: 1.234.567,89 atau 1.000.000
        if (strpos($valStr, ',') !== false) {
            // Ada koma: asumsikan koma adalah desimal, titik adalah ribuan
            $valStr = str_replace('.', '', $valStr);
            $valStr = str_replace(',', '.', $valStr);
        } else {
            // Tidak ada koma: Jika ada titik lebih dari satu, atau satu titik tapi diikuti 3 angka, 
            // itu kemungkinan besar titik ribuan (bukan desimal PHP)
            if (substr_count($valStr, '.') > 1) {
                $valStr = str_replace('.', '', $valStr);
            } elseif (substr_count($valStr, '.') === 1) {
                // Periksa apakah titik ada di posisi ribuan (3 digit di kanan)
                $parts = explode('.', $valStr);
                if (strlen(end($parts)) === 3) {
                    $valStr = str_replace('.', '', $valStr);
                }
            }
        }

        $clean = preg_replace('/[^0-9\.-]/', '', $valStr);
        $final = (float) $clean;
        return $isNegative ? -$final : $final;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
