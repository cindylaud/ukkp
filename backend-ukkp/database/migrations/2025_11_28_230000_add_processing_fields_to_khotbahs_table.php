<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            if (!Schema::hasColumn('khotbahs','processing_status')) {
                $table->string('processing_status', 50)->nullable()->after('ringkasan_final');
            }
            if (!Schema::hasColumn('khotbahs','processing_percent')) {
                $table->unsignedTinyInteger('processing_percent')->default(0)->after('processing_status');
            }
            if (!Schema::hasColumn('khotbahs','processing_message')) {
                $table->text('processing_message')->nullable()->after('processing_percent');
            }
        });
    }

    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('khotbahs','processing_message')) {
                $table->dropColumn('processing_message');
            }
            if (Schema::hasColumn('khotbahs','processing_percent')) {
                $table->dropColumn('processing_percent');
            }
            if (Schema::hasColumn('khotbahs','processing_status')) {
                $table->dropColumn('processing_status');
            }
        });
    }
};
