<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop dan buat ulang karena perubahan besar
        Schema::dropIfExists('consolidated_lra');

        Schema::create('consolidated_lra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periodes');
            $table->string('kode_rekening');
            $table->text('nama_rekening');
            $table->decimal('anggaran_sipd', 18, 2)->default(0);
            $table->decimal('realisasi_sipd', 18, 2)->default(0);
            $table->decimal('anggaran_blud', 18, 2)->default(0);
            $table->decimal('realisasi_blud', 18, 2)->default(0);
            $table->decimal('anggaran_total', 18, 2)->default(0);
            $table->decimal('realisasi_total', 18, 2)->default(0);
            $table->decimal('lebih_kurang', 18, 2)->default(0);
            $table->decimal('persentase', 8, 2)->default(0);
            $table->timestamps();

            $table->unique(['periode_id', 'kode_rekening']);
            $table->index('kode_rekening');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consolidated_lra');

        Schema::create('consolidated_lra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periodes');
            $table->string('sipd_code');
            $table->string('blud_code')->nullable();
            $table->decimal('nilai_sipd', 18, 2);
            $table->decimal('nilai_blud', 18, 2)->default(0);
            $table->decimal('nilai_total', 18, 2);
            $table->timestamps();
            $table->unique(['periode_id', 'sipd_code', 'blud_code']);
        });
    }
};
