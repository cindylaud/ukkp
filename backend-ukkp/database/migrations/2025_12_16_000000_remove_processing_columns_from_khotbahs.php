<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menghapus kolom-kolom processing yang tidak terpakai lagi
     * dari tabel khotbahs (STT/AI pipeline sudah tidak digunakan).
     */
    public function up(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            // Hapus kolom processing yang tidak digunakan
            $columns = [
                'processing_status',
                'processing_error',
                'processing_progress',
                'processing_percent', 
                'processing_message'
            ];

            // Hanya drop kolom yang masih ada
            foreach ($columns as $column) {
                if (Schema::hasColumn('khotbahs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Mengembalikan kolom-kolom processing jika perlu rollback.
     */
    public function down(): void
    {
        Schema::table('khotbahs', function (Blueprint $table) {
            // Tambahkan kembali kolom dengan tipe data aslinya
            if (!Schema::hasColumn('khotbahs', 'processing_status')) {
                $table->string('processing_status', 50)->nullable()->after('ringkasan_final');
            }
            
            if (!Schema::hasColumn('khotbahs', 'processing_error')) {
                $table->text('processing_error')->nullable()->after('processing_status');
            }
            
            if (!Schema::hasColumn('khotbahs', 'processing_progress')) {
                $table->integer('processing_progress')->default(0)->after('processing_error');
            }
            
            if (!Schema::hasColumn('khotbahs', 'processing_percent')) {
                $table->unsignedTinyInteger('processing_percent')->default(0)->after('processing_progress');
            }
            
            if (!Schema::hasColumn('khotbahs', 'processing_message')) {
                $table->text('processing_message')->nullable()->after('processing_percent');
            }
        });
    }
};
