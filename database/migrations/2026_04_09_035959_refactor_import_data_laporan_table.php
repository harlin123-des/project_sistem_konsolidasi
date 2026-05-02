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
            // Rename existing file columns to _sipd
            $table->renameColumn('file_lra', 'file_lra_sipd');
            $table->renameColumn('file_lo', 'file_lo_sipd');
            $table->renameColumn('file_lak', 'file_lak_sipd');
            $table->renameColumn('file_lpsal', 'file_lpsal_sipd');
            $table->renameColumn('file_neraca', 'file_neraca_sipd');
            $table->renameColumn('file_lpe', 'file_lpe_sipd');
            $table->renameColumn('file_calk', 'file_calk_sipd');

            // Add new columns for BLUD files
            $table->string('file_lra_blud')->nullable();
            $table->string('file_lo_blud')->nullable();
            $table->string('file_lak_blud')->nullable();
            $table->string('file_lpsal_blud')->nullable();
            $table->string('file_neraca_blud')->nullable();
            $table->string('file_lpe_blud')->nullable();
            $table->string('file_calk_blud')->nullable();

            // Status and Error columns for both systems
            $table->string('status_sipd')->default('Draft');
            $table->string('status_blud')->default('Draft');
            $table->text('error_sipd')->nullable();
            $table->text('error_blud')->nullable();
        });

        // Data migration: Merge SIPD and BLUD records for the same period
        $records = \DB::table('import_data_laporan')->get();
        $processedIds = [];

        foreach ($records as $record) {
            if (in_array($record->id, $processedIds)) continue;

            // Find its partner (same period_id, opposite jenis_sistem)
            $partner = \DB::table('import_data_laporan')
                ->where('id', '!=', $record->id)
                ->where('periode_id', $record->periode_id)
                ->first();

            if ($partner) {
                // If this record is BLUD, move its data to the partner (assuming partner is SIPD or we pick one)
                // Actually, let's just unify everything to the first record found for that period
                if ($record->jenis_sistem === 'BLUD') {
                   \DB::table('import_data_laporan')->where('id', $partner->id)->update([
                        'file_lra_blud' => $record->file_lra_sipd, // its currently in sipd col due to earlier rename
                        'file_lo_blud' => $record->file_lo_sipd,
                        'file_lak_blud' => $record->file_lak_sipd,
                        'file_lpsal_blud' => $record->file_lpsal_sipd,
                        'file_neraca_blud' => $record->file_neraca_sipd,
                        'file_lpe_blud' => $record->file_lpe_sipd,
                        'file_calk_blud' => $record->file_calk_sipd,
                   ]);
                   \DB::table('import_data_laporan')->where('id', $record->id)->delete();
                } else {
                    \DB::table('import_data_laporan')->where('id', $record->id)->update([
                        'file_lra_blud' => $partner->file_lra_sipd,
                        'file_lo_blud' => $partner->file_lo_sipd,
                        'file_lak_blud' => $partner->file_lak_sipd,
                        'file_lpsal_blud' => $partner->file_lpsal_sipd,
                        'file_neraca_blud' => $partner->file_neraca_sipd,
                        'file_lpe_blud' => $partner->file_lpe_sipd,
                        'file_calk_blud' => $partner->file_calk_sipd,
                   ]);
                   \DB::table('import_data_laporan')->where('id', $partner->id)->delete();
                }
                $processedIds[] = $record->id;
                $processedIds[] = $partner->id;
            }
        }

        Schema::table('import_data_laporan', function (Blueprint $table) {
            $table->dropColumn('jenis_sistem');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('import_data_laporan', function (Blueprint $table) {
            $table->renameColumn('file_lra_sipd', 'file_lra');
            $table->renameColumn('file_lo_sipd', 'file_lo');
            $table->renameColumn('file_lak_sipd', 'file_lak');
            $table->renameColumn('file_lpsal_sipd', 'file_lpsal');
            $table->renameColumn('file_neraca_sipd', 'file_neraca');
            $table->renameColumn('file_lpe_sipd', 'file_lpe');
            $table->renameColumn('file_calk_sipd', 'file_calk');

            $table->dropColumn([
                'file_lra_blud', 'file_lo_blud', 'file_lak_blud', 'file_lpsal_blud',
                'file_neraca_blud', 'file_lpe_blud', 'file_calk_blud',
                'status_sipd', 'status_blud', 'error_sipd', 'error_blud'
            ]);
            
            $table->enum('jenis_sistem', ['SIPD', 'BLUD'])->after('periode_id');
        });
    }
};
