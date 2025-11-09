<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Backfill timestamps for activity tables where created_at/updated_at are NULL.
        // Using COALESCE to avoid overwriting existing non-null values.
        if (Schema::hasTable('like_khotbahs')) {
            if (Schema::hasColumn('like_khotbahs', 'created_at')) {
                DB::statement("UPDATE like_khotbahs SET created_at = COALESCE(created_at, NOW()) WHERE created_at IS NULL");
            }
            if (Schema::hasColumn('like_khotbahs', 'updated_at')) {
                DB::statement("UPDATE like_khotbahs SET updated_at = COALESCE(updated_at, NOW()) WHERE updated_at IS NULL");
            }
        }
        if (Schema::hasTable('bookmark_khotbahs')) {
            if (Schema::hasColumn('bookmark_khotbahs', 'created_at')) {
                DB::statement("UPDATE bookmark_khotbahs SET created_at = COALESCE(created_at, NOW()) WHERE created_at IS NULL");
            }
            if (Schema::hasColumn('bookmark_khotbahs', 'updated_at')) {
                DB::statement("UPDATE bookmark_khotbahs SET updated_at = COALESCE(updated_at, NOW()) WHERE updated_at IS NULL");
            }
        }
        if (Schema::hasTable('like_kesaksians')) {
            if (Schema::hasColumn('like_kesaksians', 'created_at')) {
                DB::statement("UPDATE like_kesaksians SET created_at = COALESCE(created_at, NOW()) WHERE created_at IS NULL");
            }
            if (Schema::hasColumn('like_kesaksians', 'updated_at')) {
                DB::statement("UPDATE like_kesaksians SET updated_at = COALESCE(updated_at, NOW()) WHERE updated_at IS NULL");
            }
        }
    }

    public function down(): void
    {
        // No safe rollback for data backfill; leaving as no-op.
    }
};
