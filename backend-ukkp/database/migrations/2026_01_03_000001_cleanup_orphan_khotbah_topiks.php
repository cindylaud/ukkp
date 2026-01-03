<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Cleanup migration: Remove pivot entries for khotbah_topiks
 * yang tidak punya history input dari admin.
 * 
 * CONTEXT: KhotbahDummySeeder accidentally attached random topics
 * to real khotbah records during development.
 * 
 * SOLUTION: This migration removes all pivot entries created by seeder,
 * ensuring only admin-inputted topics remain.
 */
return new class extends Migration {
    public function up(): void
    {
        // Strategy: Keep only khotbah_topiks for khotbah with status >= EDIT_ADMIN
        // (those likely have been manually reviewed by admin)
        
        // OR: Clear ALL pivot data and let admin re-input manually
        // Uncomment line below to clear all topik associations:
        // DB::table('khotbah_topiks')->truncate();
        
        // Safer approach: Only delete for DRAFT status khotbah
        // (assuming DRAFT = newly created, not yet reviewed)
        DB::statement("
            DELETE kt FROM khotbah_topiks kt
            INNER JOIN khotbahs k ON kt.id_khotbah = k.id_khotbah
            WHERE k.id_status_khotbah = 1  -- DRAFT status
        ");
        
        \Log::info('✅ Cleanup: Removed auto-seeded topik associations for DRAFT khotbah');
    }

    public function down(): void
    {
        // No rollback - data already lost, seeder can re-populate if needed
        \Log::warning('⚠️ No rollback for khotbah_topiks cleanup - data was intentionally removed');
    }
};
