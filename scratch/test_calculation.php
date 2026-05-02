<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$periodeId = 1; // Menggunakan periode 1 yang diketahui memiliki data LO
echo "Testing for Periode ID: " . $periodeId . "\n";

$service = new \App\Services\ConsolidationService();
$reflection = new ReflectionClass($service);
$method = $reflection->getMethod('calculateLoTotals');
$method->setAccessible(true);
$method->invoke(null, $periodeId, 'consolidated_lo');

$data = \App\Models\ConsolidatedLo::where('periode_id', $periodeId)
    ->whereIn('nama_rekening', [
        'Pendapatan-LO', 
        'Beban', 
        'Surplus/(Defisit) dari Kegiatan Operasional',
        'Surplus/(Defisit)-LO'
    ])->get();

foreach($data as $r) {
    echo $r->nama_rekening . " | " . $r->anggaran_total . " | " . $r->realisasi_total . "\n";
}
