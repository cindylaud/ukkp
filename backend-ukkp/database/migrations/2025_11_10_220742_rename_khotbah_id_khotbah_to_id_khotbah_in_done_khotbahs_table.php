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
        // Step 1: Drop foreign key constraint on khotbah_id_khotbah
        Schema::table('done_khotbahs', function (Blueprint $table) {
            $table->dropForeign(['khotbah_id_khotbah']);
        });

        // Step 2: Rename column using raw SQL (avoid doctrine/dbal)
        DB::statement('ALTER TABLE done_khotbahs CHANGE khotbah_id_khotbah id_khotbah BIGINT UNSIGNED NOT NULL');

        // Step 3: Add back foreign key constraint with new column name
        Schema::table('done_khotbahs', function (Blueprint $table) {
            $table->foreign('id_khotbah')->references('id_khotbah')->on('khotbahs')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Step 1: Drop foreign key constraint on id_khotbah
        Schema::table('done_khotbahs', function (Blueprint $table) {
            $table->dropForeign(['id_khotbah']);
        });

        // Step 2: Rename column back
        DB::statement('ALTER TABLE done_khotbahs CHANGE id_khotbah khotbah_id_khotbah BIGINT UNSIGNED NOT NULL');

        // Step 3: Add back foreign key constraint with old column name
        Schema::table('done_khotbahs', function (Blueprint $table) {
            $table->foreign('khotbah_id_khotbah')->references('id_khotbah')->on('khotbahs')->cascadeOnDelete();
        });
    }
};
