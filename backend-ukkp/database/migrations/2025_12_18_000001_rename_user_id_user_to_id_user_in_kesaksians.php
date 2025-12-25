<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom user_id_user menjadi id_user di table kesaksians
        Schema::table('kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('kesaksians', 'user_id_user')) {
                $table->renameColumn('user_id_user', 'id_user');
            }
        });
    }

    public function down(): void
    {
        // Rename kembali id_user ke user_id_user
        Schema::table('kesaksians', function (Blueprint $table) {
            if (Schema::hasColumn('kesaksians', 'id_user')) {
                $table->renameColumn('id_user', 'user_id_user');
            }
        });
    }
};
