<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add soft delete column to existing review_kesaksians table
        Schema::table('review_kesaksians', function (Blueprint $table) {
            if (!Schema::hasColumn('review_kesaksians', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('review_kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('review_kesaksians', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
