<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Clean up orphaned pivot data caused by KhotbahDummySeeder
        // that incorrectly matched khotbah by non-unique 'judul' field
        DB::statement("
            DELETE kt 
            FROM khotbah_topiks kt
            INNER JOIN khotbahs k ON kt.id_khotbah = k.id_khotbah
            WHERE k.id_status_khotbah = 1
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback - data was erroneous
    }
};
