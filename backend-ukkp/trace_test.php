<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Enable query log
DB::enableQueryLog();

echo "=== TEST CREATE WITH QUERY LOG ===\n\n";

// BEFORE: Check existing count
$beforeCount = DB::table('khotbah_topiks')->count();
echo "khotbah_topiks count BEFORE: {$beforeCount}\n\n";

// Create new khotbah
$judul = 'TRACE TEST - ' . now()->format('H:i:s');
$khotbahId = DB::table('khotbahs')->insertGetId([
    'judul' => $judul,
    'nama_pengkhotbah' => 'Test Trace',
    'tanggal_khotbah' => now()->format('Y-m-d'),
    'audio_file' => 'test/trace.mp3',
    'id_status_khotbah' => 1,
    'created_at' => now(),
    'updated_at' => now(),
]);

echo "✅ Khotbah #{$khotbahId} created\n\n";

// Wait
sleep(1);

// AFTER: Check pivot
$pivots = DB::table('khotbah_topiks')
    ->where('id_khotbah', $khotbahId)
    ->get();

echo "Pivot count AFTER creation: " . $pivots->count() . "\n";

if ($pivots->count() > 0) {
    echo "❌ AUTO-ATTACH DETECTED:\n";
    foreach ($pivots as $pivot) {
        $topik = DB::table('topik_khotbahs')
            ->where('id_topik_khotbah', $pivot->id_topik_khotbah)
            ->first();
        echo "- ID {$pivot->id_topik_khotbah}: {$topik->nama_topik}\n";
    }
}

echo "\n=== QUERY LOG ===\n";
$queries = DB::getQueryLog();
foreach ($queries as $q) {
    echo "{$q['query']}\n";
    if (!empty($q['bindings'])) {
        echo "Bindings: " . json_encode($q['bindings']) . "\n";
    }
    echo "\n";
}

// Cleanup
DB::table('khotbahs')->where('id_khotbah', $khotbahId)->delete();
DB::table('khotbah_topiks')->where('id_khotbah', $khotbahId)->delete();
echo "✅ Cleanup done\n";
