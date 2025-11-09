<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('like_kesaksians', function (Blueprint $table) {
            $table->id('id_like_kesaksian');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_kesaksian');
            $table->timestamp('created_at')->useCurrent();

            // Foreign keys
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->foreign('id_kesaksian')->references('id_kesaksian')->on('kesaksians')->onDelete('cascade');

            // Unique constraint - user tidak bisa like kesaksian yang sama lebih dari sekali
            $table->unique(['id_user', 'id_kesaksian']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('like_kesaksians');
    }
};
