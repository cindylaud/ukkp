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
        // Add created_at to simpan_khotbahs (bookmarks)
        if (Schema::hasTable('simpan_khotbahs') && !Schema::hasColumn('simpan_khotbahs', 'created_at')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable()->after('id_khotbah');
            });
            
            // Set current timestamp for existing records
            DB::statement('UPDATE simpan_khotbahs SET created_at = NOW() WHERE created_at IS NULL');
        }

        // Add created_at to suka_khotbahs (likes)
        if (Schema::hasTable('suka_khotbahs') && !Schema::hasColumn('suka_khotbahs', 'created_at')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable()->after('id_khotbah');
            });
            
            // Set current timestamp for existing records
            DB::statement('UPDATE suka_khotbahs SET created_at = NOW() WHERE created_at IS NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('simpan_khotbahs') && Schema::hasColumn('simpan_khotbahs', 'created_at')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }

        if (Schema::hasTable('suka_khotbahs') && Schema::hasColumn('suka_khotbahs', 'created_at')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
    }
};
