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
        Schema::create('kesaksian_kategori', function (Blueprint $table) {
            $table->id('id_kesaksian_kategori');
            $table->unsignedBigInteger('id_kesaksian');
            $table->unsignedBigInteger('id_kategori_kesaksian');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_kesaksian')->references('id_kesaksian')->on('kesaksians')->onDelete('cascade');
            $table->foreign('id_kategori_kesaksian')->references('id_kategori_kesaksian')->on('kategori_kesaksians')->onDelete('cascade');
            
            // Unique constraint to prevent duplicate category assignments
            $table->unique(['id_kesaksian', 'id_kategori_kesaksian']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kesaksian_kategori');
    }
};
