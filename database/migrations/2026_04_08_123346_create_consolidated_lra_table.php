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
        Schema::create('consolidated_lra', function (Blueprint $table) {
            $table->id();
             $table->foreignId('periode_id')->constrained('periodes');
            $table->string('sipd_code');
            $table->string('blud_code')->nullable();   // null bila tidak ada mapping
            $table->decimal('nilai_sipd', 18, 2);
            $table->decimal('nilai_blud', 18, 2)->default(0);
            $table->decimal('nilai_total', 18, 2);
            $table->timestamps();
            $table->unique(['periode_id', 'sipd_code', 'blud_code']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consolidated_lra');
    }
};
