<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kategori_kesaksians', function (Blueprint $table) {
            $table->id('id_kategori_kesaksian');
            $table->string('nama_kategori', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_kesaksians');
    }
};
