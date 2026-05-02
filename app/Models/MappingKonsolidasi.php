<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MappingKonsolidasi extends Model
{
    use HasFactory;

    protected $table = 'mapping_konsolidasi';

    protected $fillable = [
        'sipd_kode_rekening',
        'blud_kode_rekening',
        'nama_konsolidasi',
        'jenis_laporan',
        'keterangan',
    ];

    /**
     * Relasi ke KodeRekening untuk kode SIPD
     */
    public function sipdRekening()
    {
        return $this->belongsTo(KodeRekening::class, 'sipd_kode_rekening', 'kode_rekening');
    }

    /**
     * Relasi ke KodeRekening untuk kode BLUD
     */
    public function bludRekening()
    {
        return $this->belongsTo(KodeRekening::class, 'blud_kode_rekening', 'kode_rekening');
    }
}
