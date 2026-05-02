<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;
    protected $fillable = [
        'tahun',
        'jenis_periode',
        'periode_ke',
        'status',
        'is_final',
    ];

    /**
     * Casting tipe data agar Laravel otomatis mengubahnya 
     * menjadi tipe data yang sesuai saat dipanggil.
     */
    protected $casts = [
        'tahun' => 'integer',
        'periode_ke' => 'integer',
    ];

    public function sudahFinal(): bool
    {
        return $this->is_final === 'Final';
    }

    /**
     * Relasi ke tabel konsolidasi_laporan
     */
    public function konsolidasiLaporan()
    {
        return $this->hasOne(KonsolidasiLaporan::class, 'periode_id');
    }

    /**
     * Relasi ke tabel import_data_laporan
     */
    public function importDataLaporan()
    {
        return $this->hasMany(ImportDataLaporan::class, 'periode');
    }

    /**
     * Relasi ke tabel validasi_laporan
     */
    public function validasiLaporan()
    {
        return $this->hasOne(ValidasiLaporan::class, 'periode_id');
    }
}
