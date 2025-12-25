<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('refleksis', function (Blueprint $table) {
            // Add created_at and updated_at columns using tanggal_refleksi as base
            if (!Schema::hasColumn('refleksis', 'created_at')) {
                $table->timestamp('created_at')->nullable()->after('isi_refleksi');
            }
            if (!Schema::hasColumn('refleksis', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });

        // Migrate data from tanggal_refleksi to created_at if needed
        DB::statement('UPDATE refleksis SET created_at = tanggal_refleksi WHERE created_at IS NULL');
        DB::statement('UPDATE refleksis SET updated_at = tanggal_refleksi WHERE updated_at IS NULL');
    }

    public function down(): void
    {
        Schema::table('refleksis', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};
