<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('topik_khotbahs', function (Blueprint $table) {
            $table->id('id_topik_khotbah');
            $table->string('nama_topik', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topik_khotbahs');
    }
};
