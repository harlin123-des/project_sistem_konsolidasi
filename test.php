<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$path = storage_path('app/public/01KNM8E2MYSTZBRNA7732WWG14.xlsx');
$data = \Maatwebsite\Excel\Facades\Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray {
    public function array(array $array) { return $array; }
}, $path);

var_dump($data[0][14]);
