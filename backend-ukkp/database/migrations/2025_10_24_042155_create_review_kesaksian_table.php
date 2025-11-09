<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('review_kesaksians', function (Blueprint $table) {
            $table->id('id_review');
            $table->foreignId('id_kesaksian')->references('id_kesaksian')->on('kesaksians')->onDelete('cascade');
            $table->foreignId('id_user')->constrained(table: 'users', column: 'id_user')->cascadeOnDelete();
            $table->string('report', 255)->nullable();
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_kesaksians');
    }
};
