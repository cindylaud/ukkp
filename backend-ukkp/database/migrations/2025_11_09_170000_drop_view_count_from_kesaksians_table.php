<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('kesaksians') && Schema::hasColumn('kesaksians', 'view_count')) {
            Schema::table('kesaksians', function (Blueprint $table) {
                $table->dropColumn('view_count');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kesaksians') && !Schema::hasColumn('kesaksians', 'view_count')) {
            Schema::table('kesaksians', function (Blueprint $table) {
                $table->unsignedBigInteger('view_count')->default(0)->after('judul');
            });
        }
    }
};
