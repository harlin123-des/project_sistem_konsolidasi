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
        Schema::create('import_data_laporan', function (Blueprint $table) {
            $table->id();
            $table->string('periode'); // contoh: 2025
            $table->enum('jenis_sistem', ['SIPD', 'BLUD']);
            // Kolom file per jenis laporan
            $table->string('file_lra')->nullable();
            $table->string('file_lo')->nullable();
            $table->string('file_lak')->nullable();
            $table->string('file_lpsal')->nullable();
            $table->string('file_neraca')->nullable();
            $table->string('file_lpe')->nullable();
            $table->string('file_calk')->nullable();
            $table->string('status')->default('Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_data_laporan');
    }
};
