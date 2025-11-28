<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->text('audio_file')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->string('audio_file', 255)->nullable()->change();
        });
    }
};
