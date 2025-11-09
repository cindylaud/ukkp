<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kesaksians', function (Blueprint $table) {
            $table->id('id_kesaksian');
            
            // relasi ke tabel users
            $table->foreignId('id_user')
                ->constrained(table: 'users', column: 'id_user')
                ->cascadeOnDelete();
            
            // relasi ke tabel kategori_kesaksians
            $table->foreignId('id_kategori_kesaksian')
                ->references('id_kategori_kesaksian')
                ->on('kategori_kesaksians')
                ->onDelete('cascade');
            
            // kolom utama
            $table->string('judul', 200);
            $table->text('isi_kesaksian');
            
            // kolom tambahan
            $table->boolean('anonim')->default(false);
            $table->enum('tipe_penulisan', ['bebas', 'panduan'])->default('bebas');
            $table->timestamp('tanggal_upload')->useCurrent();
            
            // statistik
            $table->integer('jumlah_like')->default(0);
            $table->integer('jumlah_share')->default(0);

            // status kesaksian (optional)
            $table->foreignId('id_status_kesaksian')
                ->nullable()
                ->references('id_status_kesaksian')
                ->on('status_kesaksians')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kesaksians');
    }
};
