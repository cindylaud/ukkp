<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ayat_referensis', function (Blueprint $table) {
            $table->id('id_ayat_referensi');
            $table->string('kitab', 100);
            $table->integer('pasal');
            $table->string('ayat', 20);
            $table->text('isi_ayat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ayat_referensis');
    }
};
