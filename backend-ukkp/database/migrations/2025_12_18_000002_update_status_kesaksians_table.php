<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Nonaktifkan foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Hapus kolom created_at dan updated_at dari status_kesaksians
        Schema::table('status_kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('status_kesaksians', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('status_kesaksians', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });

        // Update data status kesaksian
        DB::table('status_kesaksians')->truncate();
        
        DB::table('status_kesaksians')->insert([
            ['id_status_kesaksian' => 1, 'nama_status' => 'Dipublikasi'],
            ['id_status_kesaksian' => 2, 'nama_status' => 'Dilaporkan'],
            ['id_status_kesaksian' => 3, 'nama_status' => 'Dihapus'],
        ]);

        // Aktifkan kembali foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down(): void
    {
        // Tambahkan kembali kolom created_at dan updated_at
        Schema::table('status_kesaksians', function (Blueprint $table) {
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        // Kembalikan data awal (jika diperlukan, sesuaikan dengan data asli Anda)
        DB::table('status_kesaksians')->truncate();
    }
};
