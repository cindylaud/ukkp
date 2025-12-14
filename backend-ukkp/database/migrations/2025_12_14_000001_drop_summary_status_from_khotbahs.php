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
            if (Schema::hasColumn('khotbahs', 'summary_status')) {
                $table->dropColumn('summary_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->enum('summary_status', ['pending', 'processing', 'done', 'failed'])
                ->nullable()
                ->after('ringkasan_final');
        });
    }
};
