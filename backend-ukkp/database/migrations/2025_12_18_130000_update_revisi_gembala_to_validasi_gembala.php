<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update status khotbahs id 3 dari "Revisi Gembala" ke "Validasi Gembala"
        DB::table('status_khotbahs')
            ->where('id_status_khotbah', 3)
            ->update(['nama_status' => 'Validasi Gembala']);
    }

    public function down(): void
    {
        // Rollback ke "Revisi Gembala"
        DB::table('status_khotbahs')
            ->where('id_status_khotbah', 3)
            ->update(['nama_status' => 'Revisi Gembala']);
    }
};
