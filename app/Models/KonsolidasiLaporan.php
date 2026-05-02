<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonsolidasiLaporan extends Model
{
    use HasFactory;

    protected $table = 'konsolidasi_laporan';

    protected $fillable = [
        'periode_id', 
        'user_id', 
        'status',
    ];

    /**
     * Relasi ke Periode
     */
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    /**
     * Relasi ke User (yang mengesahkan)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
