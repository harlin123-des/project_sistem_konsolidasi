<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Drop dependent data and table
        Schema::dropIfExists('detail_konsolidasi_laporans');
        Schema::dropIfExists('mapping_konsolidasi');
        
        // Create new correct schema
        Schema::create('mapping_konsolidasi', function (Blueprint $table) {
            $table->id();
            $table->string('sipd_kode_rekening');
            $table->string('blud_kode_rekening');
            $table->string('nama_konsolidasi');
            $table->enum('jenis_laporan', ['LRA', 'LO', 'LAK', 'LPSAL', 'Neraca', 'LPE', 'CALK'])->default('LRA');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index('sipd_kode_rekening');
            $table->index('blud_kode_rekening');
            $table->unique(['sipd_kode_rekening', 'blud_kode_rekening', 'jenis_laporan'], 'mapping_unique');
        });
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down(): void
    {
        Schema::dropIfExists('mapping_konsolidasi');
    }
};

