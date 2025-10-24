<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('like_khotbah', function (Blueprint $table) {
            $table->id('id_like');
            $table->foreignId('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreignId('id_khotbah')->references('id_khotbah')->on('khotbah')->onDelete('cascade');
            $table->timestamp('created_at')->useCurrent();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('like_khotbah');
    }
};
