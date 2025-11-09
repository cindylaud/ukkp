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
        // Refleksis
        if (!Schema::hasColumn('refleksis', 'created_at')) {
            Schema::table('refleksis', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }
        if (!Schema::hasColumn('refleksis', 'updated_at')) {
            Schema::table('refleksis', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable();
            });
        }

        // Like khotbahs
        if (!Schema::hasColumn('like_khotbahs', 'created_at')) {
            Schema::table('like_khotbahs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }
        if (!Schema::hasColumn('like_khotbahs', 'updated_at')) {
            Schema::table('like_khotbahs', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable();
            });
        }

        // Bookmark khotbahs
        if (!Schema::hasColumn('bookmark_khotbahs', 'created_at')) {
            Schema::table('bookmark_khotbahs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }
        if (!Schema::hasColumn('bookmark_khotbahs', 'updated_at')) {
            Schema::table('bookmark_khotbahs', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable();
            });
        }

        // Done khotbahs
        if (!Schema::hasColumn('done_khotbahs', 'created_at')) {
            Schema::table('done_khotbahs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }
        if (!Schema::hasColumn('done_khotbahs', 'updated_at')) {
            Schema::table('done_khotbahs', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Refleksis
        if (Schema::hasColumn('refleksis', 'created_at')) {
            Schema::table('refleksis', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
        if (Schema::hasColumn('refleksis', 'updated_at')) {
            Schema::table('refleksis', function (Blueprint $table) {
                $table->dropColumn('updated_at');
            });
        }

        // Like khotbahs
        if (Schema::hasColumn('like_khotbahs', 'created_at')) {
            Schema::table('like_khotbahs', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
        if (Schema::hasColumn('like_khotbahs', 'updated_at')) {
            Schema::table('like_khotbahs', function (Blueprint $table) {
                $table->dropColumn('updated_at');
            });
        }

        // Bookmark khotbahs
        if (Schema::hasColumn('bookmark_khotbahs', 'created_at')) {
            Schema::table('bookmark_khotbahs', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
        if (Schema::hasColumn('bookmark_khotbahs', 'updated_at')) {
            Schema::table('bookmark_khotbahs', function (Blueprint $table) {
                $table->dropColumn('updated_at');
            });
        }

        // Done khotbahs
        if (Schema::hasColumn('done_khotbahs', 'created_at')) {
            Schema::table('done_khotbahs', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
        if (Schema::hasColumn('done_khotbahs', 'updated_at')) {
            Schema::table('done_khotbahs', function (Blueprint $table) {
                $table->dropColumn('updated_at');
            });
        }
    }
};
