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
        Schema::table('khotbahs', function (Blueprint $table) {
            // Add summary_status column with enum values
            $table->enum('summary_status', ['pending', 'processing', 'done', 'failed'])
                ->default('pending')
                ->after('ringkasan_final');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->dropColumn('summary_status');
        });
    }
};
