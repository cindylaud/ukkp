<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('refleksi', function (Blueprint $table) {
            $table->id('id_refleksi');
            $table->foreignId('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreignId('id_khotbah')->references('id_khotbah')->on('khotbah')->onDelete('cascade');
            $table->text('isi_refleksi');
            $table->timestamp('tanggal_refleksi')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refleksi');
    }
};
