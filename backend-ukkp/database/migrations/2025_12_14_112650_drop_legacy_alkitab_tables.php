<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Drop legacy tables: ayats, pasals, kitabs
     * These tables are no longer needed after refactoring to use ayat_referensis as single source of truth
     */
    public function up(): void
    {
        // Drop in order (child tables first due to foreign keys)
        Schema::dropIfExists('ayats');
        Schema::dropIfExists('pasals');
        Schema::dropIfExists('kitabs');
    }

    /**
     * Reverse the migrations.
     * Note: This down() method is intentionally left empty
     * Recreating these tables is not supported as the system now uses ayat_referensis
     */
    public function down(): void
    {
        // Cannot rollback - legacy structure is deprecated
        // System now uses ayat_referensis table exclusively
    }
};
