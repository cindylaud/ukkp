<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('like_khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('like_khotbahs', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('like_khotbahs', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });

        Schema::table('bookmark_khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('bookmark_khotbahs', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('bookmark_khotbahs', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('like_khotbahs', function (Blueprint $table) {
            if (!Schema::hasColumn('like_khotbahs', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('like_khotbahs', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        Schema::table('bookmark_khotbahs', function (Blueprint $table) {
            if (!Schema::hasColumn('bookmark_khotbahs', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('bookmark_khotbahs', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }
};
