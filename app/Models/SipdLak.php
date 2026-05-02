<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SipdLak extends Model
{
    use HasFactory;

    protected $table = 'sipd_lak';

    protected $fillable = [
        'periode_id',
        'kode_rekening',
        'nama_rekening',
        'anggaran',
        'realisasi',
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
