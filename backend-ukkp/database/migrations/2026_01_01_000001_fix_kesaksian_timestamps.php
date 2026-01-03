<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $hasCreatedAt = Schema::hasColumn('kesaksians', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('kesaksians', 'updated_at');

        // Jika tabel tidak punya kolom yang dimaksud, jangan lakukan apa pun
        if (!$hasCreatedAt && !$hasUpdatedAt) {
            return;
        }

        // Isi created_at yang masih NULL
        if ($hasCreatedAt) {
            DB::table('kesaksians')
                ->whereNull('created_at')
                ->update([
                    'created_at' => DB::raw('NOW()'),
                    // Set updated_at hanya jika kolomnya ada
                    ...( $hasUpdatedAt ? ['updated_at' => DB::raw('NOW()')] : [] ),
                ]);
        }

        // Isi updated_at yang masih NULL (jika kolom ada)
        if ($hasUpdatedAt) {
            DB::table('kesaksians')
                ->whereNull('updated_at')
                ->update([
                    'updated_at' => DB::raw('NOW()'),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu rollback karena hanya mengisi data yang NULL
    }
};
