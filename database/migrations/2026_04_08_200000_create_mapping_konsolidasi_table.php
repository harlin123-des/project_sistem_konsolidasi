<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mapping_konsolidasi', function (Blueprint $table) {
            $table->id();
            $table->string('sipd_kode_rekening');     // Kode rekening di sisi SIPD
            $table->string('blud_kode_rekening');     // Kode rekening di sisi BLUD
            $table->string('nama_konsolidasi');       // Nama rekening hasil konsolidasi
            $table->enum('jenis_laporan', ['LRA', 'LO', 'LAK', 'LPSAL', 'Neraca', 'LPE', 'CALK'])->default('LRA');
            $table->text('keterangan')->nullable();   // Catatan tambahan (opsional)
            $table->timestamps();

            // Index untuk pencarian cepat
            $table->index('sipd_kode_rekening');
            $table->index('blud_kode_rekening');
            $table->unique(['sipd_kode_rekening', 'blud_kode_rekening', 'jenis_laporan'], 'mapping_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapping_konsolidasi');
    }
};
