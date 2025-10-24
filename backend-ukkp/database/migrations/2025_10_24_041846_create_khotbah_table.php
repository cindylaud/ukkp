<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('khotbah', function (Blueprint $table) {
            $table->id('id_khotbah');
            $table->string('judul', 200);
            $table->text('isi_khotbah');
            $table->foreignId('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreignId('id_status_khotbah')->references('id_status_khotbah')->on('status_khotbah')->onDelete('cascade');
            $table->timestamp('tanggal_upload')->useCurrent();
            $table->integer('jumlah_like')->default(0);
            $table->integer('jumlah_share')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khotbah');
    }
};
