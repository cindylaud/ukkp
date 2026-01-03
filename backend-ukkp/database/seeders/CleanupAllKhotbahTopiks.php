<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CleanupAllKhotbahTopiks extends Seeder
{
    /**
     * EMERGENCY CLEANUP: Hapus SEMUA pivot khotbah_topiks
     * Gunakan ini jika topik masih muncul otomatis
     */
    public function run(): void
    {
        echo "⚠️  EMERGENCY CLEANUP: Menghapus SEMUA pivot khotbah_topiks...\n";
        
        $count = DB::table('khotbah_topiks')->count();
        echo "Current pivot count: {$count}\n";
        
        if ($count > 0) {
            DB::table('khotbah_topiks')->truncate();
            echo "✅ DELETED all {$count} pivot entries\n";
        } else {
            echo "✅ Already clean (0 entries)\n";
        }
        
        echo "\n📋 Verification:\n";
        $remaining = DB::table('khotbah_topiks')->count();
        echo "Remaining pivot count: {$remaining}\n";
        
        if ($remaining === 0) {
            echo "✅ SUCCESS - All pivot data removed\n";
        } else {
            echo "❌ WARNING - Still have {$remaining} entries\n";
        }
    }
}
