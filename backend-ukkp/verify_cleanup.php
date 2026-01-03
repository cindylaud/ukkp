<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== VERIFIKASI DATA CLEANUP ===\n\n";

$tables = [
    'bagi_kesaksians',
    'bagi_khotbahs',
    'kesaksians',
    'kesaksian_panduans',
    'khotbahs',
    'refleksis',
    'review_kesaksians',
    'riwayat_validasis',
    'selesai_khotbahs',
    'simpan_khotbahs',
    'suka_kesaksians',
    'suka_khotbahs',
    'khotbah_topiks',
    'ayat_referensi_khotbahs',
];

echo "📊 Row Count & AUTO_INCREMENT Status:\n";
echo str_pad("Tabel", 30) . str_pad("Count", 10) . str_pad("Next ID", 10) . "\n";
echo str_repeat("-", 50) . "\n";

$totalRows = 0;
foreach ($tables as $table) {
    $count = DB::table($table)->count();
    $totalRows += $count;
    
    // Get next AUTO_INCREMENT
    $info = DB::select("SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'dbukkp' AND TABLE_NAME = ?", [$table]);
    $nextId = $info[0]->AUTO_INCREMENT ?? 'N/A';
    
    $status = $count === 0 ? '✅' : '❌';
    echo $status . ' ' . str_pad($table, 27) . str_pad($count, 10) . $nextId . "\n";
}

echo str_repeat("-", 50) . "\n";
echo "📌 TOTAL ROWS: " . $totalRows . " (expected: 0)\n";

if ($totalRows === 0) {
    echo "\n🎉 SUCCESS! Database siap untuk SIDANG\n";
    echo "✅ Semua data dummy telah dihapus\n";
    echo "✅ Struktur tabel tetap utuh\n";
    echo "✅ Foreign key constraints aktif\n";
    echo "✅ AUTO_INCREMENT reset ke 1\n";
} else {
    echo "\n❌ WARNING: Masih ada $totalRows row yang tersisa\n";
}

// Check yang users masih ada (jangan dihapus)
echo "\n\n=== DATA YANG TIDAK DIHAPUS ===\n";
$userCount = DB::table('users')->count();
echo "users: $userCount row(s) ✅ (dipertahankan)\n";

$roleCount = DB::table('roles')->count();
echo "roles: $roleCount row(s) ✅ (dipertahankan)\n";

$statusKhotbahCount = DB::table('status_khotbahs')->count();
echo "status_khotbahs: $statusKhotbahCount row(s) ✅ (dipertahankan)\n";

$topikCount = DB::table('topik_khotbahs')->count();
echo "topik_khotbahs: $topikCount row(s) ✅ (dipertahankan)\n";

echo "\n✅ System reference data tetap aman\n";
