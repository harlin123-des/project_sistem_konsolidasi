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
                $table->string('file_lra')->nullable();
                $table->string('file_lo')->nullable();
                $table->string('file_lak')->nullable();
                $table->string('file_lpsal')->nullable();
                $table->string('file_neraca')->nullable();
                $table->string('file_lpe')->nullable();
                $table->string('file_calk')->nullable();

    // opsional: drop kolom lama
    // $table->dropColumn('jenis_laporan');
    // $table->dropColumn('file_path');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('import_data_laporan', function (Blueprint $table) {
            //
        });
    }
};
