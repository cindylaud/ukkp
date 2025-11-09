<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Drop FKs on old columns if present
        Schema::table('done_khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('done_khotbahs', 'id_user')) {
                try { $table->dropForeign(['id_user']); } catch (\Throwable $e) { /* ignore if not exists */ }
            }
            if (Schema::hasColumn('done_khotbahs', 'id_khotbah')) {
                try { $table->dropForeign(['id_khotbah']); } catch (\Throwable $e) { /* ignore if not exists */ }
            }
        });

        // Drop old columns individually if they exist
        Schema::table('done_khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('done_khotbahs', 'id_user')) {
                $table->dropColumn('id_user');
            }
            if (Schema::hasColumn('done_khotbahs', 'id_khotbah')) {
                $table->dropColumn('id_khotbah');
            }
            if (Schema::hasColumn('done_khotbahs', 'tanggal_selesai')) {
                $table->dropColumn('tanggal_selesai');
            }
            if (Schema::hasColumn('done_khotbahs', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('done_khotbahs', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }

    public function down(): void
    {
        // Recreate old columns (without data)
        Schema::table('done_khotbahs', function (Blueprint $table) {
            if (!Schema::hasColumn('done_khotbahs', 'id_user')) {
                $table->unsignedBigInteger('id_user')->nullable()->after('id_done');
            }
            if (!Schema::hasColumn('done_khotbahs', 'id_khotbah')) {
                $table->unsignedBigInteger('id_khotbah')->nullable()->after('id_user');
            }
            if (!Schema::hasColumn('done_khotbahs', 'tanggal_selesai')) {
                $table->timestamp('tanggal_selesai')->nullable()->after('id_khotbah');
            }
            if (!Schema::hasColumn('done_khotbahs', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('done_khotbahs', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        // Restore foreign keys for old columns
        Schema::table('done_khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('done_khotbahs', 'id_user')) {
                $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
            }
            if (Schema::hasColumn('done_khotbahs', 'id_khotbah')) {
                $table->foreign('id_khotbah')->references('id_khotbah')->on('khotbahs')->cascadeOnDelete();
            }
        });
    }
};
