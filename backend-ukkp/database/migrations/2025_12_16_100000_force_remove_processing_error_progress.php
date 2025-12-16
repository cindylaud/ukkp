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
        // Force drop kolom processing_error dan processing_progress
        if (Schema::hasColumn('khotbahs', 'processing_error')) {
            Schema::table('khotbahs', function (Blueprint $table) {
                $table->dropColumn('processing_error');
            });
        }
        
        if (Schema::hasColumn('khotbahs', 'processing_progress')) {
            Schema::table('khotbahs', function (Blueprint $table) {
                $table->dropColumn('processing_progress');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->text('processing_error')->nullable();
            $table->integer('processing_progress')->default(0);
        });
    }
};
