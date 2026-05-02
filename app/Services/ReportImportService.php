<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\KodeRekeningExcelImport; // placeholder import, replace with specific import classes if needed
use App\Models\KodeRekening;
use Exception;

//tambahan 
use App\Models\Periode;          // gunakan model yang sudah diarahkan ke tabel periode
use App\Models\MappingKonsolidasi;     // kalau nanti butuh mapping di sini


class ReportImportService
{
    /**
     * Import a report file, validate, map to kode rekening, and run consolidation.
     *
     * @param string $uploadedPath Path returned by Filament FileUpload (relative to storage/app/public)
     * @param string $periodeId Selected period
     * @param string $tipe    Report type: 'sipd' or 'blud'
     * @return array ['success' => bool, 'message' => string]
     */
    public function import(string $uploadedPath, string $periodeId, string $tipe): array
    {
        try {
            // Resolve full path on disk
            $fullPath = storage_path('app/public/' . $uploadedPath);

            // Basic validation of file existence
            if (!file_exists($fullPath)) {
                return ['success' => false, 'message' => 'File not found on server'];
            }

            // Pilih class import yang sesuai
            $importClass = strtolower($tipe) === 'sipd' 
                ? new \App\Imports\SipdLraExcelImport($periodeId)
                : new \App\Imports\BludLraExcelImport($periodeId);

            Excel::import($importClass, $fullPath);

            // After successful import, trigger consolidation.
            $consolidation = new ConsolidationService();
            $consolidationResult = $consolidation->consolidateFromImport($periodeId, $tipe);

            if ($consolidationResult['success'] ?? false) {
                return ['success' => true, 'message' => 'Import for ' . strtoupper($tipe) . ' and consolidation check completed.'];
            }

            return ['success' => false, 'message' => $consolidationResult['message'] ?? 'Consolidation failed'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}


