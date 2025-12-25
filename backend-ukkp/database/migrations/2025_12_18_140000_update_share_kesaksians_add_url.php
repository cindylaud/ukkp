<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('share_kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('share_kesaksians', 'id_share')) {
                $table->renameColumn('id_share', 'id_share_kesaksian');
            }
            if (!Schema::hasColumn('share_kesaksians', 'url')) {
                $table->string('url', 500)->nullable()->after('id_kesaksian');
            }
        });
    }

    public function down(): void
    {
        Schema::table('share_kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('share_kesaksians', 'url')) {
                $table->dropColumn('url');
            }
            if (Schema::hasColumn('share_kesaksians', 'id_share_kesaksian')) {
                $table->renameColumn('id_share_kesaksian', 'id_share');
            }
        });
    }
};
