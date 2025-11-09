<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('share_kesaksians', function (Blueprint $table) {
            $table->id('id_share');
            $table->foreignId('id_user')->constrained(table: 'users', column: 'id_user')->cascadeOnDelete();
            $table->foreignId('id_kesaksian')->references('id_kesaksian')->on('kesaksians')->onDelete('cascade');
            $table->timestamp('tanggal_share')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_kesaksians');
    }
};
