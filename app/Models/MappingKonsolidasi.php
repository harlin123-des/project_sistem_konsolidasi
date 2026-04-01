<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MappingKonsolidasi extends Model
{
    use HasFactory;

    protected $connection = 'mysql_konsolidasi';

    protected $table = 'db_konsolidasi.mapping_konsolidasi';

    protected $fillable = [
        'coa_id',
        'kode_konsolidasi',
        'nama_konsolidasi',
        'kode_sipd',
        'nama_sipd',
        'kode_blud',
        'nama_blud',
    ];

    public static function booted()
    {
        static::saving(function ($model) {
            if ($model->coa_id && $model->coa) {
                $model->kode_konsolidasi = $model->coa->kode_akun;
                $model->nama_konsolidasi = $model->coa->nama_akun;
            }
        });
    }

    public function coa()
    {
        return $this->belongsTo(Coa::class, 'coa_id');
    }
}
