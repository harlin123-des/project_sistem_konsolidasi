<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BludNeraca extends Model
{
    use HasFactory;

    protected $table = 'blud_neraca';

    protected $fillable = [
        'periode_id',
        'kode_rekening',
        'nama_rekening',
        'anggaran',
        'realisasi',
        'lebih_kurang',
        'persentase',
        'keterangan',
        'sort_order',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
