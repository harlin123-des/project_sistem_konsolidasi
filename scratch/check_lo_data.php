<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$data = \App\Models\ConsolidatedLo::orderBy('sort_order')->take(100)->get();
foreach($data as $r) {
    echo $r->nama_rekening . " | " . $r->anggaran_total . " | " . $r->realisasi_total . "\n";
}
