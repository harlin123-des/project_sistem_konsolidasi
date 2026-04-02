<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ValidasiLaporan extends Model
{
    protected $guarded = [];
    protected $table = 'validasi_laporan'; // Pastikan nama tabel sesuai dengan migration   
    // Relasi ke Master Periode
    public function periodeRelasi(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
}
