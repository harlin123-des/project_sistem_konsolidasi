<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BludLo extends Model
{
    use HasFactory;

    protected $table = 'blud_lo';

    protected $fillable = [
        'periode_id',
        'kode_rekening',
        'nama_rekening',
        'anggaran',
        'realisasi',
        'lebih_kurang',
        'persentase',
        'keterangan',
    ];

    protected $casts = [
        'anggaran' => 'decimal:2',
        'realisasi' => 'decimal:2',
        'lebih_kurang' => 'decimal:2',
        'persentase' => 'decimal:2',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
