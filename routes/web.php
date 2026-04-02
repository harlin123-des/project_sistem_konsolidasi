<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', function () {
    //return view('welcome');
//});

Route::get('/', function () {
    return view('landingpage');
});

// Nama di dalam tanda petik kedua harus SAMA PERSIS dengan nama file tanpa .blade.php
Route::get('/tentang-sistem', function () {
    return view('tentangsistem'); 
});
Route::get('/coa-template-download', function () {
    $headers = ['kode_akun', 'nama_akun'];
    $handle = fopen('php://output', 'w');
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="template_rekening.csv"');
    fputcsv($handle, $headers);
    fclose($handle);
})->name('coa.template.download');
