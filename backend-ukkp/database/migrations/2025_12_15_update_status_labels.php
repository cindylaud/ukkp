<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update status label id = 4: "Siap Publish" → "Siap Dipublikasi"
        DB::table('status_khotbahs')->where('id_status_khotbah', 4)->update(['nama_status' => 'Siap Dipublikasi']);
        
        // Update status label id = 5: "Dipublish" → "Dipublikasi"
        DB::table('status_khotbahs')->where('id_status_khotbah', 5)->update(['nama_status' => 'Dipublikasi']);
    }

    public function down(): void
    {
        // Rollback to previous names
        DB::table('status_khotbahs')->where('id_status_khotbah', 4)->update(['nama_status' => 'Siap Publish']);
        DB::table('status_khotbahs')->where('id_status_khotbah', 5)->update(['nama_status' => 'Dipublish']);
    }
};
