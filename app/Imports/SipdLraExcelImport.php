<?php

namespace App\Imports;

use App\Models\SipdLra;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class SipdLraExcelImport implements ToCollection, WithChunkReading
{
    private $periodeId;
    private $kodeIndex = null;
    private $namaIndex = null;
    private $anggaranIndex = null;
    private $realisasiIndex = null;
    
    // Cache untuk optimasi performansi
    private $masterCodes = [];
    private $mappedCodes = [];
    
    // Simpan error tanpa menghentikan proses
    public $importErrors = [];

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
        
        // Pre-load data ke memori (SANGAT PENTING UNTUK KECEPATAN)
        $this->masterCodes = \App\Models\KodeRekening::pluck('kode_rekening')->flip()->toArray();
        $this->mappedCodes = \App\Models\MappingKonsolidasi::where('jenis_laporan', 'LRA')->pluck('sipd_kode_rekening')->flip()->toArray();
    }

    public function collection(Collection $rows)
    {
        $upsertData = [];

        foreach ($rows as $row) {
            $rowArray = $row->toArray();

            // 1. Cari index kolom secara dinamis (sekali saja)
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

            // 2. Ambil data
            $kodeRekening = trim(strval($rowArray[$this->kodeIndex] ?? ''));
            $namaRekening = trim(strval($rowArray[$this->namaIndex] ?? ''));
            $anggaran = $this->parseMoney($rowArray[$this->anggaranIndex] ?? 0);
            $realisasi = $this->parseMoney($rowArray[$this->realisasiIndex] ?? 0);

            // 3. Validasi dasar
            if (empty($kodeRekening) || empty($namaRekening)) {
                continue;
            }

            // Pastikan format kode rekening (angka/titik)
            if (!preg_match('/^[0-9]+(\.[0-9]+)*$/', $kodeRekening)) {
                continue;
            }

            // 4. VALIDASI INTEGRITAS (Soft Validation - Dipindah ke koleksi error)
            if (!isset($this->masterCodes[$kodeRekening])) {
                $this->importErrors[] = "Kode '{$kodeRekening}' tidak ada di Master.";
                continue; // Lewati baris ini karena tidak ada di master
            }

            if (!isset($this->mappedCodes[$kodeRekening])) {
                $this->importErrors[] = "Kode '{$kodeRekening}' belum di-mapping.";
                continue; // Lewati baris ini karena tidak bisa dikonsolidasikan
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
            SipdLra::upsert(
                $upsertData,
                ['periode_id', 'kode_rekening'],
                ['nama_rekening', 'anggaran', 'realisasi', 'lebih_kurang', 'persentase']
            );
        }
    }

    private function parseMoney($value)
    {
        if (is_numeric($value)) return $value;
        
        // Bersihkan karakter non-angka kecuali titik/koma desimal
        $clean = preg_replace('/[^0-9,\.-]/', '', $value);
        // Tangani format ribuan titik, desimal koma (khas lokal) vs format standar
        // Skenario 1.234.567,89 -> 1234567.89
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
