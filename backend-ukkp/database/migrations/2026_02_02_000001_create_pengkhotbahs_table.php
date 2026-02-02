<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel master pengkhotbahs untuk normalisasi data
     */
    public function up(): void
    {
        Schema::create('pengkhotbahs', function (Blueprint $table) {
            $table->id('id_pengkhotbah');
            $table->string('nama_pengkhotbah', 150)->unique();
            $table->timestamps();
            
            // Index untuk performa pencarian
            $table->index('nama_pengkhotbah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengkhotbahs');
    }
};
