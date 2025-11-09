<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('status_khotbahs', function (Blueprint $table) {
            $table->id('id_status_khotbah');
            $table->string('nama_status', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_khotbahs');
    }
};
