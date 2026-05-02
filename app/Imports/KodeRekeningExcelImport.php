<?php

namespace App\Imports;

use App\Models\KodeRekening;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class KodeRekeningExcelImport implements ToCollection, WithChunkReading
{
    private $kodeIndex = null;
    private $namaIndex = null;

    public function collection(Collection $rows)
    {
        $upsertData = [];

        foreach ($rows as $row) {
            $rowArray = $row->toArray();

            // 1. Cari index kolom secara dinamis (sekali saja)
            if ($this->kodeIndex === null || $this->namaIndex === null) {
                foreach ($rowArray as $index => $val) {
                    $valStr = strtolower(trim(strval($val)));
                    if (str_contains($valStr, 'kode') && str_contains($valStr, 'rekening')) {
                        $this->kodeIndex = $index;
                    } elseif (str_contains($valStr, 'nama') && str_contains($valStr, 'rekening')) {
                        $this->namaIndex = $index;
                    }
                }
                continue; // Baris header atau di atas header akan dilewati
            }

            // 2. Ambil data secara persis dari posisi index yang sudah ditemukan
            $kodeRekening = trim(strval($rowArray[$this->kodeIndex] ?? ''));
            $namaRekening = trim(strval($rowArray[$this->namaIndex] ?? ''));

            // 3. Jika datanya kosong, lewati baris ini otomatis
            if (empty($kodeRekening) || empty($namaRekening)) {
                continue;
            }

            // 4. Pastikan data di kolom Kode benar-benar berformat angka bertitik
            if (!preg_match('/^[0-9]+(\.[0-9]+)*$/', $kodeRekening)) {
                continue;
            }

            // 5. Otomatis hitung header_rekening
            $headerRekening = explode('.', $kodeRekening)[0];

            $upsertData[] = [
                'kode_rekening' => $kodeRekening,
                'header_rekening' => $headerRekening,
                'nama_rekening' => $namaRekening,
            ];
        }

        // Lakukan penyisipan database super cepat secara massal
        if (!empty($upsertData)) {
            KodeRekening::upsert(
                $upsertData,
                ['kode_rekening'], // Cek duplikat berdasarkan kolom kode_rekening
                ['header_rekening', 'nama_rekening'] // Jangan tambahkan jika duplikat, cukup update namanya
            );
        }
    }

    public function chunkSize(): int
    {
        return 1000; // Proses dan simpan setiap 1000 baris sekaligus (anti-lemot)
    }
}
