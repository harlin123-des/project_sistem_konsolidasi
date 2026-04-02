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
}
