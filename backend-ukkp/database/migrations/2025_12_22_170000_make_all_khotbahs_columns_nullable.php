<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('khotbahs')) {
            // Make all columns nullable to avoid "Field doesn't have a default value" errors
            // Only modify columns that exist in the schema
            
            DB::statement('ALTER TABLE khotbahs MODIFY judul VARCHAR(200) NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY nama_pengkhotbah VARCHAR(100) NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY tanggal_khotbah DATE NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY audio_file LONGTEXT NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY transkrip_awal LONGTEXT NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY transkrip_final LONGTEXT NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY ringkasan_awal LONGTEXT NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY ringkasan_final LONGTEXT NULL');
            
            // Make foreign key nullable too
            DB::statement('ALTER TABLE khotbahs MODIFY id_status_khotbah BIGINT UNSIGNED NULL');
            
            DB::statement('ALTER TABLE khotbahs MODIFY estimasi INT NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY status_highlight BOOLEAN NULL DEFAULT NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY created_at TIMESTAMP NULL');
            DB::statement('ALTER TABLE khotbahs MODIFY updated_at TIMESTAMP NULL');
        }
    }

    public function down(): void
    {
        // Rollback: Restore original constraints (optional)
        // For safety, we won't automatically revert to NOT NULL
    }
};
