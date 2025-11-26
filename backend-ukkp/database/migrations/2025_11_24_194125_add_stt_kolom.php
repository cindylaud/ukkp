<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->string('gcs_path')->nullable()->after('audio_file');
            $table->string('stt_status')->default('pending')->after('ringkasan_final');
            $table->text('stt_error')->nullable()->after('stt_status');
        });
    }

    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            $table->dropColumn(['gcs_path', 'stt_status', 'stt_error']);
        });
    }
};
