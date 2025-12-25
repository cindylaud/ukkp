<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Rename id_like to id_suka in suka_khotbahs (previously like_khotbahs)
        if (Schema::hasTable('suka_khotbahs')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                $table->renameColumn('id_like', 'id_suka');
            });
        }

        // 2. Rename id_bookmark to id_simpan in simpan_khotbahs (previously bookmark_khotbahs)
        if (Schema::hasTable('simpan_khotbahs')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                $table->renameColumn('id_bookmark', 'id_simpan');
            });
        }

        // 3. Rename id_suka_kesaksian to id_suka in suka_kesaksians
        if (Schema::hasTable('suka_kesaksians')) {
            Schema::table('suka_kesaksians', function (Blueprint $table) {
                $table->renameColumn('id_suka_kesaksian', 'id_suka');
            });
        }

        // 4. Rename id_bagi_kesaksian to id_bagi in bagi_kesaksians
        if (Schema::hasTable('bagi_kesaksians')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                $table->renameColumn('id_bagi_kesaksian', 'id_bagi');
            });
        }

        // 5. Rename id_bagi_khotbah to id_bagi in bagi_khotbahs
        if (Schema::hasTable('bagi_khotbahs')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                $table->renameColumn('id_bagi_khotbah', 'id_bagi');
            });
        }
    }

    public function down(): void
    {
        // 1. Revert id_suka to id_like in suka_khotbahs
        if (Schema::hasTable('suka_khotbahs')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                $table->renameColumn('id_suka', 'id_like');
            });
        }

        // 2. Revert id_simpan to id_bookmark in simpan_khotbahs
        if (Schema::hasTable('simpan_khotbahs')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                $table->renameColumn('id_simpan', 'id_bookmark');
            });
        }

        // 3. Revert id_suka to id_suka_kesaksian in suka_kesaksians
        if (Schema::hasTable('suka_kesaksians')) {
            Schema::table('suka_kesaksians', function (Blueprint $table) {
                $table->renameColumn('id_suka', 'id_suka_kesaksian');
            });
        }

        // 4. Revert id_bagi to id_bagi_kesaksian in bagi_kesaksians
        if (Schema::hasTable('bagi_kesaksians')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                $table->renameColumn('id_bagi', 'id_bagi_kesaksian');
            });
        }

        // 5. Revert id_bagi to id_bagi_khotbah in bagi_khotbahs
        if (Schema::hasTable('bagi_khotbahs')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                $table->renameColumn('id_bagi', 'id_bagi_khotbah');
            });
        }
    }
};
