<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add new column 'firman', copy data from isi_ayat, then drop isi_ayat
        Schema::table('ayat_referensis', function (Blueprint $table) {
            $table->text('firman')->nullable();
        });

        // Copy existing data
        DB::table('ayat_referensis')->whereNotNull('isi_ayat')->update(['firman' => DB::raw('isi_ayat')]);

        // Drop old column if exists (use raw statement for portability)
        Schema::table('ayat_referensis', function (Blueprint $table) {
            if (Schema::hasColumn('ayat_referensis', 'isi_ayat')) {
                $table->dropColumn('isi_ayat');
            }
        });
    }

    public function down(): void
    {
        // Restore isi_ayat from firman, then drop firman
        Schema::table('ayat_referensis', function (Blueprint $table) {
            $table->text('isi_ayat')->nullable();
        });

        DB::table('ayat_referensis')->whereNotNull('firman')->update(['isi_ayat' => DB::raw('firman')]);

        Schema::table('ayat_referensis', function (Blueprint $table) {
            if (Schema::hasColumn('ayat_referensis', 'firman')) {
                $table->dropColumn('firman');
            }
        });
    }
};
