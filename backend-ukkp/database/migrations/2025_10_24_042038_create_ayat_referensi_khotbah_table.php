<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ayat_referensi_khotbahs', function (Blueprint $table) {
            $table->id('id_ayat_referensi_khotbah');
            $table->foreignId('id_khotbah')->references('id_khotbah')->on('khotbahs')->onDelete('cascade');
            $table->foreignId('id_ayat_referensi')->references('id_ayat_referensi')->on('ayat_referensis')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ayat_referensi_khotbahs');
    }
};
