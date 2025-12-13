<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$mapping = [
    'Ima' => 'Imamat',
    'Ula' => 'Ulangan',
    '1Sa' => '1 Samuel',
    '2Sa' => '2 Samuel',
    '1Ra' => '1 Raja-raja',
    '2Ra' => '2 Raja-raja',
    '1Ta' => '1 Tawarikh',
    '2Ta' => '2 Tawarikh',
    'Ayb' => 'Ayub',
    'Yoe' => 'Yoel',
    'Amo' => 'Amos',
    'Oba' => 'Obaja',
    'Mik' => 'Mikha',
    '1Ko' => '1 Korintus',
    '2Ko' => '2 Korintus',
    'Efe' => 'Efesus',
    '1Te' => '1 Tesalonika',
    '2Te' => '2 Tesalonika',
    '1Ti' => '1 Timotius',
    '2Ti' => '2 Timotius',
    '1Pt' => '1 Petrus',
    '2Pt' => '2 Petrus',
    '1Yo' => '1 Yohanes',
    '2Yo' => '2 Yohanes',
    '3Yo' => '3 Yohanes',
];

echo "Updating nama_lengkap untuk kitab-kitab yang NULL...\n";
foreach ($mapping as $kode => $nama) {
    DB::table('kitabs')
        ->where('nama', $kode)
        ->update(['nama_lengkap' => $nama]);
    echo "✓ " . $kode . " → " . $nama . "\n";
}

echo "\n✓ Semua kitab berhasil diupdate!\n";

// Verify
echo "\nVerifikasi:\n";
$kitabs = DB::table('kitabs')->whereNull('nama_lengkap')->get();
echo "Kitab dengan nama_lengkap NULL: " . $kitabs->count() . "\n";
foreach ($kitabs as $k) {
    echo "  - " . $k->nama . "\n";
}
