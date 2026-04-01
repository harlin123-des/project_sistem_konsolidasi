<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coa extends Model
{
    use HasFactory;

    protected $table = 'tugasakhir.coas';

    protected $fillable = [
        'kode_akun',
        'header_akun',
        'nama_akun',
        'status',
    ];

    public function mappingKonsolidasi()
    {
        return $this->hasOne(MappingKonsolidasi::class, 'coa_id');
    }
}
