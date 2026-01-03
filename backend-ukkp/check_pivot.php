<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get latest khotbah
$latest = DB::table('khotbahs')->orderByDesc('id_khotbah')->first();

if ($latest) {
    echo "=== KHOTBAH TERBARU ===\n";
    echo "ID: {$latest->id_khotbah}\n";
    echo "Judul: {$latest->judul}\n";
    echo "Status: {$latest->id_status_khotbah}\n";
    echo "Created: {$latest->created_at}\n\n";
    
    // Check pivot
    $pivots = DB::table('khotbah_topiks')
        ->where('id_khotbah', $latest->id_khotbah)
        ->get();
    
    echo "=== PIVOT khotbah_topiks ===\n";
    echo "Count: " . $pivots->count() . "\n";
    
    if ($pivots->count() > 0) {
        foreach ($pivots as $pivot) {
            $topik = DB::table('topik_khotbahs')
                ->where('id_topik_khotbah', $pivot->id_topik_khotbah)
                ->first();
            echo "- Topik ID: {$pivot->id_topik_khotbah} | Nama: {$topik->nama_topik}\n";
        }
    } else {
        echo "✅ CLEAN - No topik attached\n";
    }
    
    // Check all DRAFT khotbahs with topiks
    echo "\n=== ALL DRAFT KHOTBAHS WITH TOPIKS ===\n";
    $draftWithTopiks = DB::table('khotbahs as k')
        ->join('khotbah_topiks as kt', 'k.id_khotbah', '=', 'kt.id_khotbah')
        ->where('k.id_status_khotbah', 1)
        ->select('k.id_khotbah', 'k.judul', DB::raw('COUNT(kt.id_topik_khotbah) as topik_count'))
        ->groupBy('k.id_khotbah', 'k.judul')
        ->get();
    
    if ($draftWithTopiks->count() > 0) {
        foreach ($draftWithTopiks as $item) {
            echo "- Khotbah #{$item->id_khotbah}: {$item->judul} → {$item->topik_count} topik(s)\n";
        }
    } else {
        echo "✅ No DRAFT khotbah has topiks (CLEAN)\n";
    }
} else {
    echo "No khotbah found in database.\n";
}
