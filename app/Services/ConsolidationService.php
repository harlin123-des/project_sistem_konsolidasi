<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\KodeRekening;

class ConsolidationService
{
    /**
     * Lakukan konsolidasi setelah import.
     * Menggabungkan data SIPD dan BLUD untuk periode tertentu.
     *
     * @param string $periodeId ID periode yang dipilih
     * @param string $tipe      Tipe laporan: 'sipd' atau 'blud'
     * @return array ['success' => bool, 'message' => string]
     */
    public static function consolidateFromImport($importRecord, $jenisLaporan = 'LRA')
    {
        try {
            $sipdTable = match($jenisLaporan) {
                'LO' => 'sipd_lo',
                'Neraca' => 'sipd_neraca',
                'LAK' => 'sipd_lak',
                default => 'sipd_lra'
            };
            $bludTable = match($jenisLaporan) {
                'LO' => 'blud_lo',
                'Neraca' => 'blud_neraca',
                'LAK' => 'blud_lak',
                default => 'blud_lra'
            };
            $consolidatedTable = match($jenisLaporan) {
                'LO' => 'consolidated_lo',
                'Neraca' => 'consolidated_neraca',
                'LAK' => 'consolidated_lak',
                default => 'consolidated_lra'
            };

            // Bersihkan data lama untuk periode ini
            \DB::table($consolidatedTable)->where('periode_id', $importRecord->periode_id)->delete();

            if ($jenisLaporan === 'LO' || $jenisLaporan === 'Neraca' || $jenisLaporan === 'LAK') {
                // --- LOGIKA KHUSUS LO, Neraca & LAK (Berdasarkan Urutan Excel & Nama) ---
                $sipdRows = \DB::table($sipdTable)->where('periode_id', $importRecord->periode_id)->orderBy('sort_order')->get();
                $bludRows = \DB::table($bludTable)->where('periode_id', $importRecord->periode_id)->get();
                
                $matchedBludIds = [];
                $consolidatedData = [];

                foreach ($sipdRows as $sipd) {
                    // Cari pasangan di BLUD berdasarkan (1) Kode, jika kosong (2) Nama Rekening (case insensitive)
                    $blud = null;
                    if (!empty($sipd->kode_rekening)) {
                        $blud = $bludRows->where('kode_rekening', $sipd->kode_rekening)->first();
                    }
                    
                    if (!$blud) {
                        $blud = $bludRows->filter(fn($r) => strtolower(trim($r->nama_rekening)) === strtolower(trim($sipd->nama_rekening)))
                                         ->whereNotIn('id', $matchedBludIds)
                                         ->first();
                    }

                    if ($blud) {
                        $matchedBludIds[] = $blud->id;
                    }

                    $anggaranTotal = $sipd->anggaran + ($blud->anggaran ?? 0);
                    $realisasiTotal = $sipd->realisasi + ($blud->realisasi ?? 0);
                    $persentase = $anggaranTotal > 0 ? ($realisasiTotal / $anggaranTotal) * 100 : 0;

                    $consolidatedData[] = [
                        'periode_id' => $importRecord->periode_id,
                        'kode_rekening' => $sipd->kode_rekening,
                        'nama_rekening' => $sipd->nama_rekening,
                        'anggaran_sipd' => $sipd->anggaran,
                        'realisasi_sipd' => $sipd->realisasi,
                        'anggaran_blud' => $blud->anggaran ?? 0,
                        'realisasi_blud' => $blud->realisasi ?? 0,
                        'anggaran_total' => $anggaranTotal,
                        'realisasi_total' => $realisasiTotal,
                        'lebih_kurang' => $realisasiTotal - $anggaranTotal,
                        'persentase' => round($persentase, 2),
                        'sort_order' => $sipd->sort_order,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // Tambahkan sisa data BLUD yang tidak ada pasangannya di SIPD
                $unmatchedBlud = $bludRows->whereNotIn('id', $matchedBludIds);
                foreach ($unmatchedBlud as $blud) {
                    $anggaranTotal = $blud->anggaran;
                    $realisasiTotal = $blud->realisasi;
                    $persentase = $anggaranTotal > 0 ? ($realisasiTotal / $anggaranTotal) * 100 : 0;

                    $consolidatedData[] = [
                        'periode_id' => $importRecord->periode_id,
                        'kode_rekening' => $blud->kode_rekening,
                        'nama_rekening' => $blud->nama_rekening,
                        'anggaran_sipd' => 0,
                        'realisasi_sipd' => 0,
                        'anggaran_blud' => $blud->anggaran,
                        'realisasi_blud' => $blud->realisasi,
                        'anggaran_total' => $anggaranTotal,
                        'realisasi_total' => $realisasiTotal,
                        'lebih_kurang' => $realisasiTotal - $anggaranTotal,
                        'persentase' => round($persentase, 2),
                        'sort_order' => 99999 + $blud->sort_order, // Taruh di akhir
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (!empty($consolidatedData)) {
                    \DB::table($consolidatedTable)->insert($consolidatedData);
                    
                    if ($jenisLaporan === 'LO') {
                        // --- POST-PROCESSING CALCULATION FOR LO ---
                        self::calculateLoTotals($importRecord->periode_id, $consolidatedTable);
                    }

                    if ($jenisLaporan === 'Neraca') {
                        // --- POST-PROCESSING CALCULATION FOR NERACA ---
                        self::calculateNeracaTotals($importRecord->periode_id, $consolidatedTable);
                    }
                }

            } else {
                // --- LOGIKA STANDAR (Mapping Based) untuk LRA/Lainnya ---
                $mappings = \DB::table('mapping_konsolidasi')
                    ->where('jenis_laporan', $jenisLaporan)
                    ->get();

                foreach ($mappings as $map) {
                    $sipd = \DB::table($sipdTable)->where('periode_id', $importRecord->periode_id)->where('kode_rekening', $map->sipd_kode_rekening)->first();
                    $blud = \DB::table($bludTable)->where('periode_id', $importRecord->periode_id)->where('kode_rekening', $map->blud_kode_rekening)->first();

                    if (!$sipd && !$blud) continue;

                    $anggaranTotal = ($sipd->anggaran ?? 0) + ($blud->anggaran ?? 0);
                    $realisasiTotal = ($sipd->realisasi ?? 0) + ($blud->realisasi ?? 0);
                    $persentase = $anggaranTotal > 0 ? ($realisasiTotal / $anggaranTotal) * 100 : 0;

                    // Sisipkan data ke tabel konsolidasi
                    \DB::table($consolidatedTable)->insert([
                        'periode_id' => $importRecord->periode_id,
                        'kode_rekening' => $map->sipd_kode_rekening ?? $map->blud_kode_rekening,
                        'nama_rekening' => $map->nama_konsolidasi,
                        'anggaran_sipd' => $sipd->anggaran ?? 0,
                        'realisasi_sipd' => $sipd->realisasi ?? 0,
                        'anggaran_blud' => $blud->anggaran ?? 0,
                        'realisasi_blud' => $blud->realisasi ?? 0,
                        'anggaran_total' => $anggaranTotal,
                        'realisasi_total' => $realisasiTotal,
                        'lebih_kurang' => $realisasiTotal - $anggaranTotal,
                        'persentase' => round($persentase, 2),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            return [
                'success' => true,
                'message' => 'Proses konsolidasi berhasil.'
            ];
        } catch (\Exception $e) {
            \Log::error("Consolidation Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Hitung total khusus untuk LO seperti Surplus/Defisit Operasional dan Akhir.
     */
    private static function calculateLoTotals($periodeId, $tableName)
    {
        $getRow = function($name) use ($tableName, $periodeId) {
            return \DB::table($tableName)
                ->where('periode_id', $periodeId)
                ->where('nama_rekening', $name)
                ->first();
        };

        $pendapatan = $getRow('Pendapatan-LO');
        $beban = $getRow('Beban');
        
        if ($pendapatan && $beban) {
            $surplusOpAnggaran = $pendapatan->anggaran_total - $beban->anggaran_total;
            $surplusOpRealisasi = $pendapatan->realisasi_total - $beban->realisasi_total;

            \DB::table($tableName)
                ->where('periode_id', $periodeId)
                ->where('nama_rekening', 'Surplus/(Defisit) dari Kegiatan Operasional')
                ->update([
                    'anggaran_sipd' => $pendapatan->anggaran_sipd - $beban->anggaran_sipd,
                    'realisasi_sipd' => $pendapatan->realisasi_sipd - $beban->realisasi_sipd,
                    'anggaran_blud' => $pendapatan->anggaran_blud - $beban->anggaran_blud,
                    'realisasi_blud' => $pendapatan->realisasi_blud - $beban->realisasi_blud,
                    'anggaran_total' => $surplusOpAnggaran,
                    'realisasi_total' => $surplusOpRealisasi,
                    'lebih_kurang' => $surplusOpRealisasi - $surplusOpAnggaran,
                    'persentase' => $surplusOpAnggaran != 0 ? round(($surplusOpRealisasi / $surplusOpAnggaran) * 100, 2) : 0,
                    'updated_at' => now(),
                ]);

            // Surplus/(Defisit) dari Kegiatan Non Operasional
            $surplusNonOp = $getRow('Surplus dari Kegiatan Non Operasional');
            $defisitNonOp = $getRow('Defisit dari Kegiatan Non Operasional');
            
            $surplusNonOpTotalAnggaran = ($surplusNonOp->anggaran_total ?? 0) - ($defisitNonOp->anggaran_total ?? 0);
            $surplusNonOpTotalRealisasi = ($surplusNonOp->realisasi_total ?? 0) - ($defisitNonOp->realisasi_total ?? 0);

            \DB::table($tableName)
                ->where('periode_id', $periodeId)
                ->where('nama_rekening', 'Surplus/(Defisit) dari Kegiatan Non Operasional')
                ->update([
                    'anggaran_sipd' => ($surplusNonOp->anggaran_sipd ?? 0) - ($defisitNonOp->anggaran_sipd ?? 0),
                    'realisasi_sipd' => ($surplusNonOp->realisasi_sipd ?? 0) - ($defisitNonOp->realisasi_sipd ?? 0),
                    'anggaran_blud' => ($surplusNonOp->anggaran_blud ?? 0) - ($defisitNonOp->anggaran_blud ?? 0),
                    'realisasi_blud' => ($surplusNonOp->realisasi_blud ?? 0) - ($defisitNonOp->realisasi_blud ?? 0),
                    'anggaran_total' => $surplusNonOpTotalAnggaran,
                    'realisasi_total' => $surplusNonOpTotalRealisasi,
                    'lebih_kurang' => $surplusNonOpTotalRealisasi - $surplusNonOpTotalAnggaran,
                    'persentase' => $surplusNonOpTotalAnggaran != 0 ? round(($surplusNonOpTotalRealisasi / $surplusNonOpTotalAnggaran) * 100, 2) : 0,
                    'updated_at' => now(),
                ]);

            // Final Total: Surplus/(Defisit)-LO
            $posLuarBiasa = $getRow('Pos Luar Biasa');

            $finalAnggaran = $surplusOpAnggaran + $surplusNonOpTotalAnggaran + ($posLuarBiasa->anggaran_total ?? 0);
            $finalRealisasi = $surplusOpRealisasi + $surplusNonOpTotalRealisasi + ($posLuarBiasa->realisasi_total ?? 0);

            \DB::table($tableName)
                ->where('periode_id', $periodeId)
                ->where('nama_rekening', 'Surplus/(Defisit)-LO')
                ->update([
                    'anggaran_sipd' => ($pendapatan->anggaran_sipd - $beban->anggaran_sipd) + ($surplusNonOp->anggaran_sipd ?? 0) - ($defisitNonOp->anggaran_sipd ?? 0) + ($posLuarBiasa->anggaran_sipd ?? 0),
                    'realisasi_sipd' => ($pendapatan->realisasi_sipd - $beban->realisasi_sipd) + ($surplusNonOp->realisasi_sipd ?? 0) - ($defisitNonOp->realisasi_sipd ?? 0) + ($posLuarBiasa->realisasi_sipd ?? 0),
                    'anggaran_blud' => ($pendapatan->anggaran_blud - $beban->anggaran_blud) + ($surplusNonOp->anggaran_blud ?? 0) - ($defisitNonOp->anggaran_blud ?? 0) + ($posLuarBiasa->anggaran_blud ?? 0),
                    'realisasi_blud' => ($pendapatan->realisasi_blud - $beban->realisasi_blud) + ($surplusNonOp->realisasi_blud ?? 0) - ($defisitNonOp->realisasi_blud ?? 0) + ($posLuarBiasa->realisasi_blud ?? 0),
                    'anggaran_total' => $finalAnggaran,
                    'realisasi_total' => $finalRealisasi,
                    'lebih_kurang' => $finalRealisasi - $finalAnggaran,
                    'persentase' => $finalAnggaran != 0 ? round(($finalRealisasi / $finalAnggaran) * 100, 2) : 0,
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Hitung total khusus untuk Neraca: Jumlah Aset = Aset Lancar + Aset Tetap
     */
    private static function calculateNeracaTotals($periodeId, $tableName)
    {
        $getRow = function($keywords) use ($tableName, $periodeId) {
            $query = \DB::table($tableName)->where('periode_id', $periodeId);
            $query->where(function($q) use ($keywords) {
                foreach ($keywords as $kw) {
                    $q->orWhere('nama_rekening', 'like', '%' . $kw . '%');
                }
            });
            return $query->first();
        };

        $asetLancar = $getRow(['Aset Lancar', 'Aktiva Lancar']);
        $asetTetap = $getRow(['Aset Tetap', 'Aktiva Tetap']);
        $asetLainnya = $getRow(['Aset Lainnya', 'Aktiva Lain']);
        
        $jumlahAset = $getRow(['Jumlah Aset', 'Total Aset', 'Total Aktiva', 'Jumlah Aktiva']);

        if ($jumlahAset) {
            $anggaranTotal = ($asetLancar->anggaran_total ?? 0) + ($asetTetap->anggaran_total ?? 0) + ($asetLainnya->anggaran_total ?? 0);
            $realisasiTotal = ($asetLancar->realisasi_total ?? 0) + ($asetTetap->realisasi_total ?? 0) + ($asetLainnya->realisasi_total ?? 0);
            
            // SIPD/BLUD breakdown
            $anggaranSipd = ($asetLancar->anggaran_sipd ?? 0) + ($asetTetap->anggaran_sipd ?? 0) + ($asetLainnya->anggaran_sipd ?? 0);
            $realisasiSipd = ($asetLancar->realisasi_sipd ?? 0) + ($asetTetap->realisasi_sipd ?? 0) + ($asetLainnya->realisasi_sipd ?? 0);
            $anggaranBlud = ($asetLancar->anggaran_blud ?? 0) + ($asetTetap->anggaran_blud ?? 0) + ($asetLainnya->anggaran_blud ?? 0);
            $realisasiBlud = ($asetLancar->realisasi_blud ?? 0) + ($asetTetap->realisasi_blud ?? 0) + ($asetLainnya->realisasi_blud ?? 0);

            \DB::table($tableName)
                ->where('id', $jumlahAset->id)
                ->update([
                    'anggaran_sipd' => $anggaranSipd,
                    'realisasi_sipd' => $realisasiSipd,
                    'anggaran_blud' => $anggaranBlud,
                    'realisasi_blud' => $realisasiBlud,
                    'anggaran_total' => $anggaranTotal,
                    'realisasi_total' => $realisasiTotal,
                    'lebih_kurang' => $realisasiTotal - $anggaranTotal,
                    'persentase' => $anggaranTotal != 0 ? ($realisasiTotal / $anggaranTotal) * 100 : 100,
                    'updated_at' => now(),
                ]);

            // Set Ekuitas & Total Pasiva = Jumlah Aset
            $ekuitasKeywords = ['Ekuitas', 'Ekuitas Dana', 'Kewajiban dan Ekuitas', 'Pasiva', 'Jumlah Kewajiban dan'];
            
            \DB::table($tableName)
                ->where('periode_id', $periodeId)
                ->where(function($q) use ($ekuitasKeywords) {
                    foreach ($ekuitasKeywords as $kw) {
                        $q->orWhere('nama_rekening', 'like', '%' . $kw . '%');
                    }
                })
                ->update([
                    'anggaran_sipd' => $anggaranSipd,
                    'realisasi_sipd' => $realisasiSipd,
                    'anggaran_blud' => $anggaranBlud,
                    'realisasi_blud' => $realisasiBlud,
                    'anggaran_total' => $anggaranTotal,
                    'realisasi_total' => $realisasiTotal,
                    'lebih_kurang' => $realisasiTotal - $anggaranTotal,
                    'persentase' => $anggaranTotal != 0 ? ($realisasiTotal / $anggaranTotal) * 100 : 100,
                    'updated_at' => now(),
                ]);
        }
    }
}


