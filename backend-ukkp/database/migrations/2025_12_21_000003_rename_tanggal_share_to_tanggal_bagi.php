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
        // 1. Rename tanggal_share to tanggal_bagi and make nullable in bagi_kesaksians
        if (Schema::hasTable('bagi_kesaksians') && Schema::hasColumn('bagi_kesaksians', 'tanggal_share')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                $table->renameColumn('tanggal_share', 'tanggal_bagi');
            });
        }

        if (Schema::hasTable('bagi_kesaksians') && Schema::hasColumn('bagi_kesaksians', 'tanggal_bagi')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                $table->timestamp('tanggal_bagi')->nullable()->change();
            });
        }

        // 2. Rename tanggal_share to tanggal_bagi and make nullable in bagi_khotbahs
        if (Schema::hasTable('bagi_khotbahs') && Schema::hasColumn('bagi_khotbahs', 'tanggal_share')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                $table->renameColumn('tanggal_share', 'tanggal_bagi');
            });
        }

        if (Schema::hasTable('bagi_khotbahs') && Schema::hasColumn('bagi_khotbahs', 'tanggal_bagi')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                $table->timestamp('tanggal_bagi')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse bagi_khotbahs changes
        if (Schema::hasTable('bagi_khotbahs') && Schema::hasColumn('bagi_khotbahs', 'tanggal_bagi')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                $table->timestamp('tanggal_bagi')->nullable(false)->change();
            });
        }

        if (Schema::hasTable('bagi_khotbahs') && Schema::hasColumn('bagi_khotbahs', 'tanggal_bagi')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                $table->renameColumn('tanggal_bagi', 'tanggal_share');
            });
        }

        // Reverse bagi_kesaksians changes
        if (Schema::hasTable('bagi_kesaksians') && Schema::hasColumn('bagi_kesaksians', 'tanggal_bagi')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                $table->timestamp('tanggal_bagi')->nullable(false)->change();
            });
        }

        if (Schema::hasTable('bagi_kesaksians') && Schema::hasColumn('bagi_kesaksians', 'tanggal_bagi')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                $table->renameColumn('tanggal_bagi', 'tanggal_share');
            });
        }
    }
};
