<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sipd_lra', function (Blueprint $table) {
            $table->dropColumn('nilai');
            $table->text('nama_rekening')->after('kode_rekening');
            $table->decimal('anggaran', 18, 2)->default(0)->after('nama_rekening');
            $table->decimal('realisasi', 18, 2)->default(0)->after('anggaran');
            $table->decimal('lebih_kurang', 18, 2)->default(0)->after('realisasi');
            $table->decimal('persentase', 8, 2)->default(0)->after('lebih_kurang');
        });

        Schema::table('blud_lra', function (Blueprint $table) {
            $table->dropColumn('nilai');
            $table->text('nama_rekening')->after('kode_rekening');
            $table->decimal('anggaran', 18, 2)->default(0)->after('nama_rekening');
            $table->decimal('realisasi', 18, 2)->default(0)->after('anggaran');
            $table->decimal('lebih_kurang', 18, 2)->default(0)->after('realisasi');
            $table->decimal('persentase', 8, 2)->default(0)->after('lebih_kurang');
        });
    }

    public function down(): void
    {
        Schema::table('sipd_lra', function (Blueprint $table) {
            $table->dropColumn(['nama_rekening', 'anggaran', 'realisasi', 'lebih_kurang', 'persentase']);
            $table->decimal('nilai', 18, 2);
        });

        Schema::table('blud_lra', function (Blueprint $table) {
            $table->dropColumn(['nama_rekening', 'anggaran', 'realisasi', 'lebih_kurang', 'persentase']);
            $table->decimal('nilai', 18, 2);
        });
    }
};
