<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('done_khotbahs', function (Blueprint $table) {
            // Add new columns without renaming (avoid doctrine/dbal requirement)
            if (!Schema::hasColumn('done_khotbahs', 'user_id_user')) {
                $table->unsignedBigInteger('user_id_user')->nullable()->after('id_done');
            }
            if (!Schema::hasColumn('done_khotbahs', 'khotbah_id_khotbah')) {
                $table->unsignedBigInteger('khotbah_id_khotbah')->nullable()->after('user_id_user');
            }
            if (!Schema::hasColumn('done_khotbahs', 'mulai')) {
                $table->timestamp('mulai')->nullable()->after('khotbah_id_khotbah');
            }
            if (!Schema::hasColumn('done_khotbahs', 'selesai')) {
                $table->timestamp('selesai')->nullable()->after('mulai');
            }
            if (!Schema::hasColumn('done_khotbahs', 'durasi')) {
                $table->unsignedInteger('durasi')->nullable()->after('selesai')->comment('Durasi membaca khotbah (menit)');
            }
        });

        // Copy data from old columns if they exist
        if (Schema::hasColumn('done_khotbahs', 'id_user')) {
            \DB::statement('UPDATE done_khotbahs SET user_id_user = id_user WHERE user_id_user IS NULL');
        }
        if (Schema::hasColumn('done_khotbahs', 'id_khotbah')) {
            \DB::statement('UPDATE done_khotbahs SET khotbah_id_khotbah = id_khotbah WHERE khotbah_id_khotbah IS NULL');
        }
        if (Schema::hasColumn('done_khotbahs', 'tanggal_selesai')) {
            \DB::statement('UPDATE done_khotbahs SET selesai = tanggal_selesai WHERE selesai IS NULL');
        }

        // Add foreign keys for new columns
        Schema::table('done_khotbahs', function (Blueprint $table) {
            if (Schema::hasColumn('done_khotbahs', 'user_id_user')) {
                $table->foreign('user_id_user')->references('id_user')->on('users')->cascadeOnDelete();
            }
            if (Schema::hasColumn('done_khotbahs', 'khotbah_id_khotbah')) {
                $table->foreign('khotbah_id_khotbah')->references('id_khotbah')->on('khotbahs')->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('done_khotbahs', function (Blueprint $table) {
            // Drop new foreign keys then columns
            if (Schema::hasColumn('done_khotbahs', 'user_id_user')) {
                $table->dropForeign(['user_id_user']);
            }
            if (Schema::hasColumn('done_khotbahs', 'khotbah_id_khotbah')) {
                $table->dropForeign(['khotbah_id_khotbah']);
            }

            if (Schema::hasColumn('done_khotbahs', 'durasi')) {
                $table->dropColumn('durasi');
            }
            if (Schema::hasColumn('done_khotbahs', 'selesai')) {
                $table->dropColumn('selesai');
            }
            if (Schema::hasColumn('done_khotbahs', 'mulai')) {
                $table->dropColumn('mulai');
            }
            if (Schema::hasColumn('done_khotbahs', 'khotbah_id_khotbah')) {
                $table->dropColumn('khotbah_id_khotbah');
            }
            if (Schema::hasColumn('done_khotbahs', 'user_id_user')) {
                $table->dropColumn('user_id_user');
            }
        });
    }
};
