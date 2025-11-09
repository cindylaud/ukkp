<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure required columns and names on kesaksians
        Schema::table('kesaksians', function (Blueprint $table) {
            // Rename foreign keys if legacy names still exist
            if (Schema::hasColumn('kesaksians', 'id_user') && !Schema::hasColumn('kesaksians', 'user_id_user')) {
                $table->renameColumn('id_user', 'user_id_user');
            }
            if (Schema::hasColumn('kesaksians', 'id_kategori_kesaksian') && !Schema::hasColumn('kesaksians', 'kategori_kesaksian_id_kategori')) {
                $table->renameColumn('id_kategori_kesaksian', 'kategori_kesaksian_id_kategori');
            }
        });

        Schema::table('kesaksians', function (Blueprint $table) {
            // Add created_at if missing
            if (!Schema::hasColumn('kesaksians', 'created_at')) {
                $table->timestamp('created_at')->useCurrent()->after('tipe_penulisan');
            }
        });

        // Adjust string length for judul to 20 if possible (may require doctrine/dbal)
        try {
            Schema::table('kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('kesaksians', 'judul')) {
                    $table->string('judul', 20)->change();
                }
            });
        } catch (\Throwable $e) {
            // If change() unsupported (doctrine/dbal missing), leave as-is and document in logs
            info('Skipping judul length change to 20: ' . $e->getMessage());
        }
    }

    public function down(): void
    {
        // Revert created_at only (non-destructive)
        Schema::table('kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('kesaksians', 'created_at')) {
                $table->dropColumn('created_at');
            }
        });
        // Note: we do not automatically revert renames or judul length to avoid data loss
    }
};
