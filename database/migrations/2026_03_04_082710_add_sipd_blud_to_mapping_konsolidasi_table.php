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
            $table->string('kode_sipd')->nullable()->after('nama_konsolidasi');
            $table->string('nama_sipd')->nullable()->after('kode_sipd');
            $table->string('kode_blud')->nullable()->after('nama_sipd');
            $table->string('nama_blud')->nullable()->after('kode_blud');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_konsolidasi')->table('mapping_konsolidasi', function (Blueprint $table) {
            $table->dropColumn(['kode_sipd', 'nama_sipd', 'kode_blud', 'nama_blud']);
        });
    }
};
