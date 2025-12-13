<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            if (!Schema::hasColumn('khotbahs', 'durasi')) {
                $table->unsignedInteger('durasi')->nullable()
                    ->after('estimasi')
                    ->comment('Durasi khotbah dalam menit (input manual admin)');
            }
        });
    }

    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('khotbahs', 'durasi')) {
                $table->dropColumn('durasi');
            }
        });
    }
};
