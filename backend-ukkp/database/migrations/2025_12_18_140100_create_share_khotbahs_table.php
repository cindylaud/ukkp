<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('share_khotbahs', function (Blueprint $table) {
            $table->id('id_share_khotbah');
            $table->foreignId('id_user')->constrained(table: 'users', column: 'id_user')->cascadeOnDelete();
            $table->foreignId('id_khotbah')->references('id_khotbah')->on('khotbahs')->cascadeOnDelete();
            $table->string('url', 500);
            $table->timestamp('tanggal_share')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_khotbahs');
    }
};
