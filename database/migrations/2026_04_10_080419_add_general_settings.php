<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
//tambahan
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    $this->migrator->add('general.site_name', 'UPTD LABORATORIUM ESDM');
    $this->migrator->add('general.site_address', 'Jl. Sukarno Hatta No. 576, Bandung');
    $this->migrator->add('general.chief_name', 'Dr. Ir. Teuku Iskandar, M.Sc.');
    $this->migrator->add('general.chief_nip', '197101011995121001');
    $this->migrator->add('general.chief_position', 'Kepala UPTD');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
