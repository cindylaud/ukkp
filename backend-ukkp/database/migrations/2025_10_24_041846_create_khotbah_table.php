<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('khotbahs', function (Blueprint $table) {
            $table->id('id_khotbah');
            $table->string('judul', 200);
            $table->string('nama_pengkhotbah', 100);
            $table->date('tanggal_khotbah')->nullable();
            $table->string('audio_file', 255)->nullable();

            $table->text('transkrip_awal')->nullable();
            $table->text('transkrip_final')->nullable();
            $table->text('ringkasan_awal')->nullable();
            $table->text('ringkasan_final')->nullable();

            // FK to status_khotbahs table
            $table->foreignId('id_status_khotbah')
                ->references('id_status_khotbah')
                ->on('status_khotbahs')
                ->cascadeOnDelete();

            $table->integer('estimasi')->nullable();
            $table->boolean('status_highlight')->default(false);

            $table->timestamps(); // created_at & updated_at TIMESTAMP
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khotbahs');
    }
};
