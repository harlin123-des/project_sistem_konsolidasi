<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsolidatedLak extends Model
{
    use HasFactory;

    protected $table = 'consolidated_lak';

    protected $fillable = [
        'periode_id',
        'kode_rekening',
        'nama_rekening',
        'anggaran_sipd',
        'realisasi_sipd',
        'anggaran_blud',
        'realisasi_blud',
        'anggaran_total',
        'realisasi_total',
        'lebih_kurang',
        'persentase',
        'keterangan',
        'sort_order'
    ];

    public function periodeRelasi()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
}
