<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update existing status names
        DB::table('status_khotbahs')->where('id_status_khotbah', 2)->update(['nama_status' => 'Edit Admin']);
        DB::table('status_khotbahs')->where('id_status_khotbah', 3)->update(['nama_status' => 'Validasi Gembala']);
        DB::table('status_khotbahs')->where('id_status_khotbah', 4)->update(['nama_status' => 'Siap Publish']);
        DB::table('status_khotbahs')->where('id_status_khotbah', 5)->update(['nama_status' => 'Dipublish']);
    }

    public function down(): void
    {
        // Rollback status names
        DB::table('status_khotbahs')->where('id_status_khotbah', 2)->update(['nama_status' => 'Diproses']);
        DB::table('status_khotbahs')->where('id_status_khotbah', 3)->update(['nama_status' => 'Direvisi']);
        DB::table('status_khotbahs')->where('id_status_khotbah', 4)->update(['nama_status' => 'Disetujui']);
        DB::table('status_khotbahs')->where('id_status_khotbah', 5)->update(['nama_status' => 'Dipublikasikan']);
    }
};
