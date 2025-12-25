<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Rename column "report" to "laporan" in review_kesaksians table
        if (Schema::hasTable('review_kesaksians') && Schema::hasColumn('review_kesaksians', 'report')) {
            Schema::table('review_kesaksians', function (Blueprint $table) {
                $table->renameColumn('report', 'laporan');
            });
        }

        // 2. Rename column "user_id_user" to "id_user" in selesai_khotbahs table
        if (Schema::hasTable('selesai_khotbahs') && Schema::hasColumn('selesai_khotbahs', 'user_id_user')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                $table->renameColumn('user_id_user', 'id_user');
            });
        }

        // 3. Add created_at TIMESTAMP to simpan_khotbahs, suka_khotbahs, kesaksians
        if (Schema::hasTable('simpan_khotbahs') && !Schema::hasColumn('simpan_khotbahs', 'created_at')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }

        if (Schema::hasTable('suka_khotbahs') && !Schema::hasColumn('suka_khotbahs', 'created_at')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }

        if (Schema::hasTable('kesaksians') && !Schema::hasColumn('kesaksians', 'created_at')) {
            Schema::table('kesaksians', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }

        // 4. Drop created_at and updated_at from kesaksian_kategoris
        if (Schema::hasTable('kesaksian_kategoris')) {
            Schema::table('kesaksian_kategoris', function (Blueprint $table) {
                if (Schema::hasColumn('kesaksian_kategoris', 'created_at')) {
                    $table->dropColumn('created_at');
                }
                if (Schema::hasColumn('kesaksian_kategoris', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
            });
        }

        // 5. Rename tables
        if (Schema::hasTable('bookmark_khotbahs')) {
            Schema::rename('bookmark_khotbahs', 'simpan_khotbahs');
        }

        if (Schema::hasTable('like_khotbahs')) {
            Schema::rename('like_khotbahs', 'suka_khotbahs');
        }

        if (Schema::hasTable('share_khotbahs')) {
            Schema::rename('share_khotbahs', 'bagi_khotbahs');
        }

        if (Schema::hasTable('done_khotbahs')) {
            Schema::rename('done_khotbahs', 'selesai_khotbahs');
        }

        if (Schema::hasTable('like_kesaksians')) {
            Schema::rename('like_kesaksians', 'suka_kesaksians');
        }

        if (Schema::hasTable('share_kesaksians')) {
            Schema::rename('share_kesaksians', 'bagi_kesaksians');
        }

        // 6. Make columns NOT NULL in khotbahs table
        // First, fill NULL values with defaults
        if (Schema::hasTable('khotbahs')) {
                if (Schema::hasColumn('khotbahs', 'transkrip_awal')) {
                    DB::table('khotbahs')->whereNull('transkrip_awal')->update(['transkrip_awal' => '']);
                }
                if (Schema::hasColumn('khotbahs', 'ringkasan_awal')) {
                    DB::table('khotbahs')->whereNull('ringkasan_awal')->update(['ringkasan_awal' => '']);
                }
                if (Schema::hasColumn('khotbahs', 'firman')) {
                    DB::table('khotbahs')->whereNull('firman')->update(['firman' => '']);
                }
                if (Schema::hasColumn('khotbahs', 'tanggal_khotbah')) {
                    DB::table('khotbahs')->whereNull('tanggal_khotbah')->update(['tanggal_khotbah' => now()]);
                }
                if (Schema::hasColumn('khotbahs', 'audio_file')) {
                    DB::table('khotbahs')->whereNull('audio_file')->update(['audio_file' => '']);
                }
                if (Schema::hasColumn('khotbahs', 'estimasi')) {
                    DB::table('khotbahs')->whereNull('estimasi')->update(['estimasi' => 0]);
                }
                if (Schema::hasColumn('khotbahs', 'kondisi_sesudah')) {
                    DB::table('khotbahs')->whereNull('kondisi_sesudah')->update(['kondisi_sesudah' => '']);
                }

            Schema::table('khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('khotbahs', 'transkrip_awal')) {
                    $table->text('transkrip_awal')->nullable(false)->change();
                }
                if (Schema::hasColumn('khotbahs', 'ringkasan_awal')) {
                    $table->text('ringkasan_awal')->nullable(false)->change();
                }
                if (Schema::hasColumn('khotbahs', 'firman')) {
                    $table->text('firman')->nullable(false)->change();
                }
                if (Schema::hasColumn('khotbahs', 'tanggal_khotbah')) {
                    $table->date('tanggal_khotbah')->nullable(false)->change();
                }
                if (Schema::hasColumn('khotbahs', 'audio_file')) {
                    $table->text('audio_file')->nullable(false)->change();
                }
                if (Schema::hasColumn('khotbahs', 'estimasi')) {
                    $table->integer('estimasi')->nullable(false)->change();
                }
                if (Schema::hasColumn('khotbahs', 'kondisi_sesudah')) {
                    $table->text('kondisi_sesudah')->nullable(false)->change();
                }
            });
        }

        // 7. Make isi_refleksi and tanggal_refleksi nullable in refleksis table
        if (Schema::hasTable('refleksis')) {
            Schema::table('refleksis', function (Blueprint $table) {
                if (Schema::hasColumn('refleksis', 'isi_refleksi')) {
                    $table->text('isi_refleksi')->nullable()->change();
                }
                if (Schema::hasColumn('refleksis', 'tanggal_refleksi')) {
                    $table->date('tanggal_refleksi')->nullable()->change();
                }
            });
        }

        // 8. Make url nullable in bagi_kesaksians and bagi_khotbahs
        if (Schema::hasTable('bagi_kesaksians')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_kesaksians', 'url')) {
                    $table->string('url')->nullable()->change();
                }
            });
        }

        if (Schema::hasTable('bagi_khotbahs')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_khotbahs', 'url')) {
                    $table->string('url')->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse url nullable changes
        if (Schema::hasTable('bagi_khotbahs')) {
            Schema::table('bagi_khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_khotbahs', 'url')) {
                    $table->string('url')->nullable(false)->change();
                }
            });
        }

        if (Schema::hasTable('bagi_kesaksians')) {
            Schema::table('bagi_kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('bagi_kesaksians', 'url')) {
                    $table->string('url')->nullable(false)->change();
                }
            });
        }

        // Reverse refleksis nullable changes
        if (Schema::hasTable('refleksis')) {
            Schema::table('refleksis', function (Blueprint $table) {
                if (Schema::hasColumn('refleksis', 'tanggal_refleksi')) {
                    $table->date('tanggal_refleksi')->nullable(false)->change();
                }
                if (Schema::hasColumn('refleksis', 'isi_refleksi')) {
                    $table->text('isi_refleksi')->nullable(false)->change();
                }
            });
        }

        // Reverse khotbahs NOT NULL changes
        if (Schema::hasTable('khotbahs')) {
            Schema::table('khotbahs', function (Blueprint $table) {
                if (Schema::hasColumn('khotbahs', 'kondisi_sesudah')) {
                    $table->text('kondisi_sesudah')->nullable()->change();
                }
                if (Schema::hasColumn('khotbahs', 'estimasi')) {
                    $table->integer('estimasi')->nullable()->change();
                }
                if (Schema::hasColumn('khotbahs', 'audio_file')) {
                    $table->text('audio_file')->nullable()->change();
                }
                if (Schema::hasColumn('khotbahs', 'tanggal_khotbah')) {
                    $table->date('tanggal_khotbah')->nullable()->change();
                }
                if (Schema::hasColumn('khotbahs', 'firman')) {
                    $table->text('firman')->nullable()->change();
                }
                if (Schema::hasColumn('khotbahs', 'ringkasan_awal')) {
                    $table->text('ringkasan_awal')->nullable()->change();
                }
                if (Schema::hasColumn('khotbahs', 'transkrip_awal')) {
                    $table->text('transkrip_awal')->nullable()->change();
                }
            });
        }

        // Reverse table renames
        if (Schema::hasTable('bagi_kesaksians')) {
            Schema::rename('bagi_kesaksians', 'share_kesaksians');
        }

        if (Schema::hasTable('suka_kesaksians')) {
            Schema::rename('suka_kesaksians', 'like_kesaksians');
        }

        if (Schema::hasTable('selesai_khotbahs')) {
            Schema::rename('selesai_khotbahs', 'done_khotbahs');
        }

        if (Schema::hasTable('bagi_khotbahs')) {
            Schema::rename('bagi_khotbahs', 'share_khotbahs');
        }

        if (Schema::hasTable('suka_khotbahs')) {
            Schema::rename('suka_khotbahs', 'like_khotbahs');
        }

        if (Schema::hasTable('simpan_khotbahs')) {
            Schema::rename('simpan_khotbahs', 'bookmark_khotbahs');
        }

        // Reverse kesaksian_kategoris timestamp additions
        if (Schema::hasTable('kesaksian_kategoris')) {
            Schema::table('kesaksian_kategoris', function (Blueprint $table) {
                if (!Schema::hasColumn('kesaksian_kategoris', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('kesaksian_kategoris', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }

        // Reverse created_at additions
        if (Schema::hasTable('kesaksians') && Schema::hasColumn('kesaksians', 'created_at')) {
            Schema::table('kesaksians', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }

        if (Schema::hasTable('suka_khotbahs') && Schema::hasColumn('suka_khotbahs', 'created_at')) {
            Schema::table('suka_khotbahs', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }

        if (Schema::hasTable('simpan_khotbahs') && Schema::hasColumn('simpan_khotbahs', 'created_at')) {
            Schema::table('simpan_khotbahs', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }

        // Reverse selesai_khotbahs column rename
        if (Schema::hasTable('selesai_khotbahs') && Schema::hasColumn('selesai_khotbahs', 'id_user')) {
            Schema::table('selesai_khotbahs', function (Blueprint $table) {
                $table->renameColumn('id_user', 'user_id_user');
            });
        }

        // Reverse review_kesaksians column rename
        if (Schema::hasTable('review_kesaksians') && Schema::hasColumn('review_kesaksians', 'laporan')) {
            Schema::table('review_kesaksians', function (Blueprint $table) {
                $table->renameColumn('laporan', 'report');
            });
        }
    }
};
