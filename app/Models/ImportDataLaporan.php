<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportDataLaporan extends Model
{
   protected $table = 'import_data_laporan'; // atau 'import data laporan' sesuai migration
    protected $fillable = [
        'periode',
        'jenis_sistem',
        'status',
        'file_lra',
        'file_lo',
        'file_lak',
        'file_lpsal',
        'file_neraca',
        'file_lpe',
        'file_calk',
    ];

    public function periodeRelasi() // Gunakan nama unik agar tidak bentrok dengan nama kolom
    {
        return $this->belongsTo(Periode::class, 'periode_id'); // periode_id adalah foreign key-nya
    }

    //yang ditambahkan untuk menghitung jumlah file yang sudah diupload hari ini 17 maret 2026
    protected static function booted()
{
    static::saving(function ($model) {
        $files = ['file_lra', 'file_lo', 'file_lak', 'file_lpsal', 'file_neraca', 'file_lpe', 'file_calk'];
        $uploadedCount = 0;

        foreach ($files as $file) {
            if ($model->$file) {
                $uploadedCount++;
            }
        }

        // Logika Otomatis: Jika 7 file lengkap, status jadi 'Siap Validasi'
        if ($uploadedCount === 7) {
            $model->status = 'Siap Validasi';
        } else {
            $model->status = 'Draft';
        }
    });
}
}
