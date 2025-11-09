<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('khotbahs', 'gambar')) {
            Schema::table('khotbahs', function (Blueprint $table) {
                $table->dropColumn('gambar');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('khotbahs', 'gambar')) {
            Schema::table('khotbahs', function (Blueprint $table) {
                // Assuming original type was string path; adjust if needed
                $table->string('gambar')->nullable();
            });
        }
    }
};
