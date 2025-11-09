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
        // Step 1: Drop unwanted columns from kesaksians
        Schema::table('kesaksians', function (Blueprint $table) {
            $table->dropColumn([
                'isi_kesaksian', 
                'tanggal_upload', 
                'jumlah_like', 
                'jumlah_share'
            ]);
        });

        // Step 2: Add new columns to kesaksians
        Schema::table('kesaksians', function (Blueprint $table) {
            // Change judul length
            $table->string('judul', 200)->change();
            
            // Add anonim and tipe_penulisan
            $table->enum('anonim', ['yes', 'no'])->default('no')->after('judul');
            $table->enum('tipe_penulisan', ['bebas', 'panduan'])->after('anonim');
        });
        
        // Step 3: Rename columns in kesaksians
        Schema::table('kesaksians', function (Blueprint $table) {
            $table->renameColumn('id_user', 'user_id_user');
            $table->renameColumn('id_kategori_kesaksian', 'kategori_kesaksian_id_kategori');
        });

        // Step 4: Restructure kesaksian_panduans table
        Schema::table('kesaksian_panduans', function (Blueprint $table) {
            $table->dropColumn(['judul', 'isi_panduan', 'tanggal_upload']);
        });
        
        Schema::table('kesaksian_panduans', function (Blueprint $table) {
            $table->renameColumn('id_panduan', 'id_kesaksian_panduan');
        });
        
        Schema::table('kesaksian_panduans', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kesaksian')->after('id_kesaksian_panduan');
            $table->text('kondisi_sebelum')->nullable()->after('id_kesaksian');
            $table->text('perjumpaan')->nullable()->after('kondisi_sebelum');
            $table->text('kehidupan_sesudah')->nullable()->after('perjumpaan');
            
            $table->foreign('id_kesaksian')->references('id_kesaksian')->on('kesaksians')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kesaksians', function (Blueprint $table) {
            // Restore old columns
            $table->boolean('is_anonim')->default(false);
            $table->text('isi_kesaksian')->nullable();
            $table->date('tanggal_upload')->nullable();
            $table->integer('jumlah_like')->default(0);
            $table->integer('jumlah_share')->default(0);
            $table->string('tipe', 50)->nullable();
            
            // Drop new columns
            $table->dropColumn(['anonim', 'tipe_penulisan']);
            
            // Rename back
            if (Schema::hasColumn('kesaksians', 'user_id_user')) {
                $table->renameColumn('user_id_user', 'id_user');
            }
            if (Schema::hasColumn('kesaksians', 'kategori_kesaksian_id_kategori')) {
                $table->renameColumn('kategori_kesaksian_id_kategori', 'id_kategori_kesaksian');
            }
        });

        Schema::table('kesaksian_panduans', function (Blueprint $table) {
            // Restore old structure
            if (Schema::hasColumn('kesaksian_panduans', 'id_kesaksian_panduan')) {
                $table->renameColumn('id_kesaksian_panduan', 'id_panduan');
            }
            $table->dropColumn(['kondisi_sebelum', 'perjumpaan', 'kehidupan_sesudah', 'id_kesaksian']);
            $table->string('judul', 200);
            $table->text('isi_panduan');
            $table->timestamp('tanggal_upload')->useCurrent();
        });
    }
};
