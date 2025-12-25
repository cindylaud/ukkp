<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix existing refleksis with NULL created_at
        // Set created_at to tanggal_refleksi if available, otherwise NOW()
        DB::statement("
            UPDATE refleksis 
            SET created_at = COALESCE(tanggal_refleksi, NOW()),
                updated_at = COALESCE(tanggal_refleksi, NOW())
            WHERE created_at IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed - we're just fixing data
    }
};
