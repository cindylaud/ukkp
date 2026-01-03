<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST: CREATE NEW KHOTBAH ===\n\n";

// Create new test khotbah
$khotbahId = DB::table('khotbahs')->insertGetId([
    'judul' => 'TEST BUG INVESTIGATION - ' . now()->format('H:i:s'),
    'nama_pengkhotbah' => 'Test Pengkhotbah',
    'tanggal_khotbah' => now()->format('Y-m-d'),
    'audio_file' => 'test/audio.mp3',
    'id_status_khotbah' => 1, // DRAFT
    'created_at' => now(),
    'updated_at' => now(),
]);

echo "✅ Khotbah created with ID: {$khotbahId}\n\n";

// Wait 1 second (in case there's any async trigger)
sleep(1);

// Check pivot IMMEDIATELY after creation
$pivots = DB::table('khotbah_topiks')
    ->where('id_khotbah', $khotbahId)
    ->get();

echo "=== PIVOT CHECK (immediately after creation) ===\n";
echo "Pivot count: " . $pivots->count() . "\n";

if ($pivots->count() > 0) {
    echo "❌ BUG DETECTED! Topiks auto-attached:\n";
    foreach ($pivots as $pivot) {
        $topik = DB::table('topik_khotbahs')
            ->where('id_topik_khotbah', $pivot->id_topik_khotbah)
            ->first();
        echo "- {$topik->nama_topik}\n";
    }
} else {
    echo "✅ CLEAN - No auto-attach detected\n";
}

// Cleanup
DB::table('khotbahs')->where('id_khotbah', $khotbahId)->delete();
echo "\n✅ Test khotbah deleted (cleanup)\n";
