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
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->dropColumn([
                'gcs_path',
                'processing_status',
                'processing_percent',
                'processing_message',
                'stt_status',
                'stt_error',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->string('gcs_path')->nullable();
            $table->string('processing_status')->nullable();
            $table->integer('processing_percent')->default(0);
            $table->text('processing_message')->nullable();
            $table->string('stt_status')->nullable();
            $table->text('stt_error')->nullable();
        });
    }
};
