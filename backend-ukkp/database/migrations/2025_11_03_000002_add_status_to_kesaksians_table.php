<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('kesaksians', function (Blueprint $table) {
            if (!Schema::hasColumn('kesaksians', 'id_status_kesaksian')) {
                $table->foreignId('id_status_kesaksian')
                    ->nullable()
                    ->after('jumlah_share')
                    ->references('id_status_kesaksian')
                    ->on('status_kesaksians')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('kesaksians', 'id_status_kesaksian')) {
                $table->dropForeign(['id_status_kesaksian']);
                $table->dropColumn('id_status_kesaksian');
            }
        });
    }
};
