<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KodeRekening extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel tidak mencari 'kode_rekenings'
    protected $table = 'kode_rekening';
    
    protected $fillable = [
        'parent_id',
        'kode_rekening',
        'header_rekening',
        'nama_rekening'
    ];

    // Relasi ke induknya (misal: 5.1 ke 5)
    public function parent()
    {
        return $this->belongsTo(KodeRekening::class, 'parent_id');
    }

    // Relasi ke anak-anaknya (misal: 5 ke 5.1, 5.2, dst)
    public function children()
    {
        return $this->hasMany(KodeRekening::class, 'parent_id');
    }
}
