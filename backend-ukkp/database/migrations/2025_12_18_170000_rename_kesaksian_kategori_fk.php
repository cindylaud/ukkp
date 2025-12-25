<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Handle possible existing column names
        $hasOld = Schema::hasColumn('kesaksians', 'kategori_kesaksian_id_kategori');
        $hasNew = Schema::hasColumn('kesaksians', 'id_kategori_kesaksian');

        if ($hasOld || $hasNew) {
            // Drop FK constraints and indexes safely
            foreach ([
                'ALTER TABLE `kesaksians` DROP FOREIGN KEY `kesaksians_kategori_kesaksian_id_kategori_foreign`',
                'ALTER TABLE `kesaksians` DROP FOREIGN KEY `kesaksians_id_kategori_kesaksian_foreign`',
                'ALTER TABLE `kesaksians` DROP INDEX `kesaksians_kategori_kesaksian_id_kategori_foreign`',
                'ALTER TABLE `kesaksians` DROP INDEX `kesaksians_id_kategori_kesaksian_foreign`',
            ] as $sql) {
                try { \DB::statement($sql); } catch (\Throwable $e) {}
            }

            if ($hasOld && !$hasNew) {
                Schema::table('kesaksians', function (Blueprint $table) {
                    $table->renameColumn('kategori_kesaksian_id_kategori', 'id_kategori_kesaksian');
                });
            }

            Schema::table('kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('kesaksians', 'id_kategori_kesaksian')) {
                    $table->foreign('id_kategori_kesaksian')
                          ->references('id_kategori_kesaksian')
                          ->on('kategori_kesaksians')
                          ->cascadeOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        $hasNew = Schema::hasColumn('kesaksians', 'id_kategori_kesaksian');
        $hasOld = Schema::hasColumn('kesaksians', 'kategori_kesaksian_id_kategori');

        if ($hasNew || $hasOld) {
            foreach ([
                'ALTER TABLE `kesaksians` DROP FOREIGN KEY `kesaksians_id_kategori_kesaksian_foreign`',
                'ALTER TABLE `kesaksians` DROP FOREIGN KEY `kesaksians_kategori_kesaksian_id_kategori_foreign`',
                'ALTER TABLE `kesaksians` DROP INDEX `kesaksians_id_kategori_kesaksian_foreign`',
                'ALTER TABLE `kesaksians` DROP INDEX `kesaksians_kategori_kesaksian_id_kategori_foreign`',
            ] as $sql) {
                try { \DB::statement($sql); } catch (\Throwable $e) {}
            }

            if ($hasNew && !$hasOld) {
                Schema::table('kesaksians', function (Blueprint $table) {
                    $table->renameColumn('id_kategori_kesaksian', 'kategori_kesaksian_id_kategori');
                });
            }

            Schema::table('kesaksians', function (Blueprint $table) {
                if (Schema::hasColumn('kesaksians', 'kategori_kesaksian_id_kategori')) {
                    $table->foreign('kategori_kesaksian_id_kategori')
                          ->references('id_kategori_kesaksian')
                          ->on('kategori_kesaksians')
                          ->cascadeOnDelete();
                }
            });
        }
    }
};
