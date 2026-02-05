<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Pastikan tabel menggunakan InnoDB engine
        DB::statement('ALTER TABLE kesaksians ENGINE = InnoDB');
        DB::statement('ALTER TABLE status_kesaksians ENGINE = InnoDB');

        // Step 2: Cek dan tangani data orphan (nilai id_status_kesaksian yang tidak valid)
        $orphanCount = DB::table('kesaksians')
            ->whereNotNull('id_status_kesaksian')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('status_kesaksians')
                    ->whereColumn('status_kesaksians.id_status_kesaksian', 'kesaksians.id_status_kesaksian');
            })
            ->count();

        if ($orphanCount > 0) {
            // Strategi aman: Set id_status_kesaksian menjadi NULL untuk data orphan
            $updated = DB::table('kesaksians')
                ->whereNotNull('id_status_kesaksian')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('status_kesaksians')
                        ->whereColumn('status_kesaksians.id_status_kesaksian', 'kesaksians.id_status_kesaksian');
                })
                ->update(['id_status_kesaksian' => null]);

            // Log untuk tracking
            Log::info("Foreign Key Migration: {$updated} orphan records set to NULL (out of {$orphanCount} found)");
        }

        // Step 3: Tambahkan foreign key constraint
        Schema::table('kesaksians', function (Blueprint $table) {
            $table->foreign('id_status_kesaksian', 'fk_kesaksians_status')
                ->references('id_status_kesaksian')
                ->on('status_kesaksians')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hanya hapus foreign key constraint, TIDAK drop table atau data
        Schema::table('kesaksians', function (Blueprint $table) {
            $table->dropForeign('fk_kesaksians_status');
        });
    }
};
