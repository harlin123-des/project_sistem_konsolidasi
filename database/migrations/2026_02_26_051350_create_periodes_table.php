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
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->year('tahun'); 
            $table->string('jenis_periode'); // Triwulan, Semester, Tahunan
            $table->integer('periode_ke');
            
            // Kolom Status (Progres Kerja)
            $table->enum('status', ['Draft', 'Proses', 'Closing'])->default('Draft');
            
            // Kolom is_final (Pengunci Data)
            $table->enum('is_final', ['Draft', 'Final'])->default('Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode');
    }
};
