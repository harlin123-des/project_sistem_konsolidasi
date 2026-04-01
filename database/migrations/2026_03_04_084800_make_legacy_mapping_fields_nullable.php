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
        Schema::connection('mysql_konsolidasi')->table('mapping_konsolidasi', function (Blueprint $table) {
            $table->string('kode_konsolidasi')->nullable()->change();
            $table->string('nama_konsolidasi')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_konsolidasi')->table('mapping_konsolidasi', function (Blueprint $table) {
            $table->string('kode_konsolidasi')->nullable(false)->change();
            $table->string('nama_konsolidasi')->nullable(false)->change();
        });
    }
};
