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
        Schema::table('import_data_laporan', function (Blueprint $table) {
            $table->enum('tipe_laporan', [
                'lra',
                'neraca', 
                'operasional',
                'perubahan_ekuitas',
                'calk'
            ])->default('lra');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('import_data_laporan', function (Blueprint $table) {
            $table->dropColumn('tipe_laporan');
        });
    }
};
