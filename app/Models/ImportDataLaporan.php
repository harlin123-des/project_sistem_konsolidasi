<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportDataLaporan extends Model
{
    protected $table = 'import_data_laporan';

    protected $fillable = [
        'periode_id',
        'tipe_laporan',
        'status',
        
        // SIPD Files & Status
        'file_lra_sipd',
        'file_lo_sipd',
        'file_lak_sipd',
        'file_lpsal_sipd',
        'file_neraca_sipd',
        'file_lpe_sipd',
        'file_calk_sipd',
        'status_sipd',
        'error_sipd',

        // BLUD Files & Status
        'file_lra_blud',
        'file_lo_blud',
        'file_lak_blud',
        'file_lpsal_blud',
        'file_neraca_blud',
        'file_lpe_blud',
        'file_calk_blud',
        'status_blud',
        'error_blud',
    ];

    public function periodeRelasi()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function consolidatedLra()
    {
        return $this->hasMany(ConsolidatedLra::class, 'periode_id', 'periode_id');
    }

    public function consolidatedLo()
    {
        return $this->hasMany(ConsolidatedLo::class, 'periode_id', 'periode_id');
    }

    public function consolidatedNeraca()
    {
        return $this->hasMany(ConsolidatedNeraca::class, 'periode_id', 'periode_id');
    }

    public function consolidatedLak()
    {
        return $this->hasMany(ConsolidatedLak::class, 'periode_id', 'periode_id');
    }

    protected static function booted()
    {
        // Logika otomatis dimatikan untuk mendukung alur manual step-by-step
    }
}
