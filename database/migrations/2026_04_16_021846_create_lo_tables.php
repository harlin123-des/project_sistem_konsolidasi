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
        Schema::create('sipd_lo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periodes');
            $table->string('kode_rekening');
            $table->text('nama_rekening');
            $table->decimal('anggaran', 18, 2)->default(0);
            $table->decimal('realisasi', 18, 2)->default(0);
            $table->decimal('lebih_kurang', 18, 2)->default(0);
            $table->decimal('persentase', 8, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->index(['periode_id', 'kode_rekening']);
        });

        Schema::create('blud_lo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periodes');
            $table->string('kode_rekening');
            $table->text('nama_rekening');
            $table->decimal('anggaran', 18, 2)->default(0);
            $table->decimal('realisasi', 18, 2)->default(0);
            $table->decimal('lebih_kurang', 18, 2)->default(0);
            $table->decimal('persentase', 8, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->index(['periode_id', 'kode_rekening']);
        });

        Schema::create('consolidated_lo', function (Blueprint $table) {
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
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->index(['periode_id', 'kode_rekening']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consolidated_lo');
        Schema::dropIfExists('blud_lo');
        Schema::dropIfExists('sipd_lo');
    }
};
