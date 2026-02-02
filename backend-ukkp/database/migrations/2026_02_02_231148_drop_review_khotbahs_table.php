<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Drop the review_khotbahs table (safely removes this table that should not exist)
     */
    public function up(): void
    {
        Schema::dropIfExists('review_khotbahs');
    }

    /**
     * Reverse the migrations.
     * Not needed since this table should not exist in production
     */
    public function down(): void
    {
        // Intentionally left empty - we do not restore this table
    }
};
