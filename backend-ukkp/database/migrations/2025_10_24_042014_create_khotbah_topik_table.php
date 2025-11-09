<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('khotbah_topiks', function (Blueprint $table) {
            $table->id('id_khotbah_topik');
            $table->foreignId('id_khotbah')->references('id_khotbah')->on('khotbahs')->onDelete('cascade');
            $table->foreignId('id_topik_khotbah')->references('id_topik_khotbah')->on('topik_khotbahs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khotbah_topiks');
    }
};
