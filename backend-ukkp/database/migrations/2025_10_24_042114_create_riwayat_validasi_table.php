<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('riwayat_validasis', function (Blueprint $table) {
            $table->id('id_riwayat_validasi');
            $table->foreignId('id_khotbah')->references('id_khotbah')->on('khotbahs')->onDelete('cascade');
            $table->foreignId('id_user')->constrained(table: 'users', column: 'id_user')->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_validasi')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_validasis');
    }
};
