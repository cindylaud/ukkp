<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('share_kesaksian', function (Blueprint $table) {
            $table->id('id_share');
            $table->foreignId('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreignId('id_kesaksian')->references('id_kesaksian')->on('kesaksian')->onDelete('cascade');
            $table->timestamp('tanggal_share')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_kesaksian');
    }
};
