<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsolidatedNeraca extends Model
{
    use HasFactory;

    protected $table = 'consolidated_neraca';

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
        'sort_order',
    ];

    protected $casts = [
        'anggaran_sipd' => 'decimal:2',
        'realisasi_sipd' => 'decimal:2',
        'anggaran_blud' => 'decimal:2',
        'realisasi_blud' => 'decimal:2',
        'anggaran_total' => 'decimal:2',
        'realisasi_total' => 'decimal:2',
        'lebih_kurang' => 'decimal:2',
        'persentase' => 'decimal:2',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
