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
        // 1. Rename primary key di bagi_kesaksians: id_share_kesaksian -> id_bagi_kesaksian
        if (Schema::hasTable('bagi_kesaksians')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_kesaksians', 'id_share_kesaksian')) {
                    $table->renameColumn('id_share_kesaksian', 'id_bagi_kesaksian');
                }
            });
        }

        // 2. Rename primary key di bagi_khotbahs: id_share_khotbah -> id_bagi_khotbah
        if (Schema::hasTable('bagi_khotbahs')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_khotbahs', 'id_share_khotbah')) {
                    $table->renameColumn('id_share_khotbah', 'id_bagi_khotbah');
                }
            });
        }

        // 3. Rename primary key di suka_kesaksians: id_like_kesaksian -> id_suka_kesaksian
        if (Schema::hasTable('suka_kesaksians')) {
            Schema::table('suka_kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('suka_kesaksians', 'id_like_kesaksian')) {
                    $table->renameColumn('id_like_kesaksian', 'id_suka_kesaksian');
                }
            });
        }

        // 4. Rename primary key di suka_khotbahs: id_like_khotbah -> id_suka_khotbah
        if (Schema::hasTable('suka_khotbahs')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('suka_khotbahs', 'id_like_khotbah')) {
                    $table->renameColumn('id_like_khotbah', 'id_suka_khotbah');
                }
            });
        }

        // 5. Rename primary key di simpan_khotbahs: id_boomark -> id_simpan
        if (Schema::hasTable('simpan_khotbahs')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('simpan_khotbahs', 'id_boomark')) {
                    $table->renameColumn('id_boomark', 'id_simpan');
                }
            });
        }

        // 6. Rename primary key di selesai_khotbahs: id_done -> id_selesai
        if (Schema::hasTable('selesai_khotbahs')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('selesai_khotbahs', 'id_done')) {
                    $table->renameColumn('id_done', 'id_selesai');
                }
            });
        }

        // 7. Change user_id_user to user_id in selesai_khotbahs
        if (Schema::hasTable('selesai_khotbahs')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('selesai_khotbahs', 'user_id_user')) {
                    $table->renameColumn('user_id_user', 'user_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 7. Reverse user_id to user_id_user in selesai_khotbahs
        if (Schema::hasTable('selesai_khotbahs')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('selesai_khotbahs', 'user_id')) {
                    $table->renameColumn('user_id', 'user_id_user');
                }
            });
        }

        // 6. Reverse id_selesai to id_done in selesai_khotbahs
        if (Schema::hasTable('selesai_khotbahs')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('selesai_khotbahs', 'id_selesai')) {
                    $table->renameColumn('id_selesai', 'id_done');
                }
            });
        }

        // 5. Reverse id_simpan to id_boomark in simpan_khotbahs
        if (Schema::hasTable('simpan_khotbahs')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('simpan_khotbahs', 'id_simpan')) {
                    $table->renameColumn('id_simpan', 'id_boomark');
                }
            });
        }

        // 4. Reverse id_suka_khotbah to id_like_khotbah in suka_khotbahs
        if (Schema::hasTable('suka_khotbahs')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('suka_khotbahs', 'id_suka_khotbah')) {
                    $table->renameColumn('id_suka_khotbah', 'id_like_khotbah');
                }
            });
        }

        // 3. Reverse id_suka_kesaksian to id_like_kesaksian in suka_kesaksians
        if (Schema::hasTable('suka_kesaksians')) {
            Schema::table('suka_kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('suka_kesaksians', 'id_suka_kesaksian')) {
                    $table->renameColumn('id_suka_kesaksian', 'id_like_kesaksian');
                }
            });
        }

        // 2. Reverse id_bagi_khotbah to id_share_khotbah in bagi_khotbahs
        if (Schema::hasTable('bagi_khotbahs')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_khotbahs', 'id_bagi_khotbah')) {
                    $table->renameColumn('id_bagi_khotbah', 'id_share_khotbah');
                }
            });
        }

        // 1. Reverse id_bagi_kesaksian to id_share_kesaksian in bagi_kesaksians
        if (Schema::hasTable('bagi_kesaksians')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_kesaksians', 'id_bagi_kesaksian')) {
                    $table->renameColumn('id_bagi_kesaksian', 'id_share_kesaksian');
                }
            });
        }
    }
};
