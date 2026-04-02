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
        Schema::create('validasi_laporan', function (Blueprint $table) {
            $table->id();
                // Relasi ke tabel Periode (Pastikan nama tabel periode Anda benar)
            $table->foreignId('periode_id')->constrained('periodes')->onDelete('cascade');
            
            // Status kelengkapan berkas (boolean)
            $table->boolean('file_sipd_lengkap')->default(false);
            $table->boolean('file_blud_lengkap')->default(false);
            
            // Inti Validasi
            $table->string('status_validasi')->default('Belum Dicek'); // Belum Dicek, Gagal, Valid
            $table->text('log_terakhir')->nullable(); // Pesan error jika gagal
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('validasi_laporan');
    }
};
