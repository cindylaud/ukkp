<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom id_pengkhotbah sebagai FK ke tabel pengkhotbahs
     * AMAN: Tidak menghapus kolom nama_pengkhotbah lama (untuk fallback)
     */
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            // Tambah kolom id_pengkhotbah setelah nama_pengkhotbah
            // nullable = true agar data lama tidak error
            $table->unsignedBigInteger('id_pengkhotbah')->nullable()->after('nama_pengkhotbah');
            
            // Foreign key dengan onDelete SET NULL
            // Jika pengkhotbah dihapus, khotbah tidak ikut terhapus, hanya FK-nya jadi NULL
            $table->foreign('id_pengkhotbah')
                  ->references('id_pengkhotbah')
                  ->on('pengkhotbahs')
                  ->onDelete('set null');
            
            // Index untuk performa query
            $table->index('id_pengkhotbah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            // Drop foreign key dulu sebelum drop column
            $table->dropForeign(['id_pengkhotbah']);
            $table->dropColumn('id_pengkhotbah');
        });
    }
};
