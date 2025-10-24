<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('review_kesaksian', function (Blueprint $table) {
            $table->id('id_review');
            $table->foreignId('id_kesaksian')->references('id_kesaksian')->on('kesaksian')->onDelete('cascade');
            $table->foreignId('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->string('report', 255)->nullable();
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_kesaksian');
    }
};
