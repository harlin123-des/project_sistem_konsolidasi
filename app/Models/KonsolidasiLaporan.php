<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonsolidasiLaporan extends Model
{
    use HasFactory;

    // Tambahkan baris sakti ini:
    protected $table = 'konsolidasi_laporan';
    protected $fillable = [
    'periode_id', 
    'user_id', 
    'status'
    ];
}
