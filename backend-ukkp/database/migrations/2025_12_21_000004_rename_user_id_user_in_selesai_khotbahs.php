<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('selesai_khotbahs') && Schema::hasColumn('selesai_khotbahs', 'user_id_user')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                $table->renameColumn('user_id_user', 'user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('selesai_khotbahs') && Schema::hasColumn('selesai_khotbahs', 'user_id')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                $table->renameColumn('user_id', 'user_id_user');
            });
        }
    }
};
