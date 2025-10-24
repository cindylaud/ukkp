<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kesaksian', function (Blueprint $table) {
            $table->id('id_kesaksian');
            $table->foreignId('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreignId('id_kategori_kesaksian')->references('id_kategori_kesaksian')->on('kategori_kesaksian')->onDelete('cascade');
            $table->string('judul', 200);
            $table->text('isi_kesaksian');
            $table->timestamp('tanggal_upload')->useCurrent();
            $table->integer('jumlah_like')->default(0);
            $table->integer('jumlah_share')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kesaksian');
    }
};
