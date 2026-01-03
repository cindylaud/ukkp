<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('khotbahs', 'durasi')) {
            Schema::table('khotbahs', function (Blueprint $table) {
                $table->dropColumn('durasi');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('khotbahs', 'durasi')) {
            Schema::table('khotbahs', function (Blueprint $table) {
                $table->unsignedInteger('durasi')->nullable()->after('estimasi');
            });
        }
    }
};
