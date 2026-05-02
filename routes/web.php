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

Route::get('/reports/consolidated-lra/{id}', function ($id) {
    $periode = \App\Models\Periode::findOrFail($id);
    $data = \App\Models\ConsolidatedLra::where('periode_id', $id)->get();
    
    return view('reports.consolidated-lra', compact('periode', 'data'));
})->name('reports.consolidated-lra');

Route::get('/reports/consolidated-lo/{id}', function ($id) {
    $periode = \App\Models\Periode::findOrFail($id);
    $data = \App\Models\ConsolidatedLo::where('periode_id', $id)
        ->orderBy('sort_order', 'asc')
        ->get();
    
    return view('reports.consolidated-lo', compact('periode', 'data'));
})->name('reports.consolidated-lo');

Route::get('/reports/consolidated-neraca/{id}', function ($id) {
    $periode = \App\Models\Periode::findOrFail($id);
    $data = \App\Models\ConsolidatedNeraca::where('periode_id', $id)
        ->orderBy('sort_order', 'asc')
        ->get();
    
    return view('reports.consolidated-neraca', compact('periode', 'data'));
})->name('reports.consolidated-neraca');

Route::get('/reports/consolidated-lak/{id}', function ($id) {
    $periode = \App\Models\Periode::findOrFail($id);
    $data = \App\Models\ConsolidatedLak::where('periode_id', $id)
        ->orderBy('sort_order', 'asc')
        ->get();
    
    return view('reports.consolidated-lak', compact('periode', 'data'));
})->name('reports.consolidated-lak');
