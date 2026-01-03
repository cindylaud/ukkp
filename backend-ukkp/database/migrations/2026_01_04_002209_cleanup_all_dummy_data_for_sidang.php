<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * PRODUCTION CLEANUP: Hapus SEMUA data dummy untuk persiapan SIDANG
     * 
     * Urutan penghapusan berdasarkan FK constraint:
     * 1. Hapus children of khotbahs terlebih dahulu (dengan FK id_khotbah)
     * 2. Hapus children of kesaksians terlebih dahulu (dengan FK id_kesaksian)
     * 3. Baru hapus parent (khotbahs, kesaksians)
     * 4. Reset AUTO_INCREMENT semua tabel ke 1
     * 
     * Struktur tabel & relasi TIDAK berubah, hanya data yang dihapus.
     */
    public function up(): void
    {
        // Disable foreign key check sementara untuk kemudahan
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        echo "🗑️  Cleanup Data Dummy untuk SIDANG...\n\n";

        // ============ HAPUS CHILDREN OF KHOTBAHS ============
        echo "Phase 1: Menghapus child tables dari khotbahs...\n";
        
        DB::table('ayat_referensi_khotbahs')->truncate();
        echo "  ✅ ayat_referensi_khotbahs (0 rows)\n";
        
        DB::table('khotbah_topiks')->truncate();
        echo "  ✅ khotbah_topiks (0 rows)\n";
        
        DB::table('bagi_khotbahs')->truncate();
        echo "  ✅ bagi_khotbahs (0 rows)\n";
        
        DB::table('selesai_khotbahs')->truncate();
        echo "  ✅ selesai_khotbahs (0 rows)\n";
        
        DB::table('simpan_khotbahs')->truncate();
        echo "  ✅ simpan_khotbahs (0 rows)\n";
        
        DB::table('suka_khotbahs')->truncate();
        echo "  ✅ suka_khotbahs (0 rows)\n";
        
        DB::table('refleksis')->truncate();
        echo "  ✅ refleksis (0 rows)\n";
        
        DB::table('riwayat_validasis')->truncate();
        echo "  ✅ riwayat_validasis (0 rows)\n";

        // ============ HAPUS CHILDREN OF KESAKSIANS ============
        echo "\nPhase 2: Menghapus child tables dari kesaksians...\n";
        
        DB::table('bagi_kesaksians')->truncate();
        echo "  ✅ bagi_kesaksians (0 rows)\n";
        
        DB::table('kesaksian_panduans')->truncate();
        echo "  ✅ kesaksian_panduans (0 rows)\n";
        
        DB::table('review_kesaksians')->truncate();
        echo "  ✅ review_kesaksians (0 rows)\n";
        
        DB::table('suka_kesaksians')->truncate();
        echo "  ✅ suka_kesaksians (0 rows)\n";

        // ============ HAPUS PARENT TABLES ============
        echo "\nPhase 3: Menghapus parent tables...\n";
        
        DB::table('khotbahs')->truncate();
        echo "  ✅ khotbahs (0 rows)\n";
        
        DB::table('kesaksians')->truncate();
        echo "  ✅ kesaksians (0 rows)\n";

        // ============ RESET AUTO_INCREMENT ============
        echo "\nPhase 4: Reset AUTO_INCREMENT ke 1...\n";
        
        DB::statement('ALTER TABLE ayat_referensi_khotbahs AUTO_INCREMENT = 1');
        echo "  ✅ ayat_referensi_khotbahs\n";
        
        DB::statement('ALTER TABLE khotbah_topiks AUTO_INCREMENT = 1');
        echo "  ✅ khotbah_topiks\n";
        
        DB::statement('ALTER TABLE bagi_khotbahs AUTO_INCREMENT = 1');
        echo "  ✅ bagi_khotbahs\n";
        
        DB::statement('ALTER TABLE selesai_khotbahs AUTO_INCREMENT = 1');
        echo "  ✅ selesai_khotbahs\n";
        
        DB::statement('ALTER TABLE simpan_khotbahs AUTO_INCREMENT = 1');
        echo "  ✅ simpan_khotbahs\n";
        
        DB::statement('ALTER TABLE suka_khotbahs AUTO_INCREMENT = 1');
        echo "  ✅ suka_khotbahs\n";
        
        DB::statement('ALTER TABLE refleksis AUTO_INCREMENT = 1');
        echo "  ✅ refleksis\n";
        
        DB::statement('ALTER TABLE riwayat_validasis AUTO_INCREMENT = 1');
        echo "  ✅ riwayat_validasis\n";
        
        DB::statement('ALTER TABLE bagi_kesaksians AUTO_INCREMENT = 1');
        echo "  ✅ bagi_kesaksians\n";
        
        DB::statement('ALTER TABLE kesaksian_panduans AUTO_INCREMENT = 1');
        echo "  ✅ kesaksian_panduans\n";
        
        DB::statement('ALTER TABLE review_kesaksians AUTO_INCREMENT = 1');
        echo "  ✅ review_kesaksians\n";
        
        DB::statement('ALTER TABLE suka_kesaksians AUTO_INCREMENT = 1');
        echo "  ✅ suka_kesaksians\n";
        
        DB::statement('ALTER TABLE khotbahs AUTO_INCREMENT = 1');
        echo "  ✅ khotbahs\n";
        
        DB::statement('ALTER TABLE kesaksians AUTO_INCREMENT = 1');
        echo "  ✅ kesaksians\n";

        // Re-enable foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        echo "\n🎉 CLEANUP COMPLETE!\n";
        echo "✅ Semua data dummy telah dihapus\n";
        echo "✅ AUTO_INCREMENT reset ke 1 untuk semua tabel\n";
        echo "✅ Struktur & relasi tetap utuh\n";
        echo "✅ Siap untuk SIDANG!\n";
    }

    /**
     * Rollback bisa mengembalikan FK check, tapi data tidak bisa dikembalikan
     * (gunakan backup jika perlu restore)
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        echo "⚠️  WARNING: Data telah dihapus dan TIDAK BISA DIKEMBALIKAN!\n";
        echo "   Gunakan backup database jika perlu restore.\n";
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};

