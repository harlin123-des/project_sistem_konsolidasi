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
            // Tambahkan kolom periode_id sebagai foreign key
        $table->foreignId('periode_id')->nullable()->after('id')->constrained('periodes')->onDelete('set null');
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
