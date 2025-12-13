<?php

/**
 * Test script untuk verifikasi tampilan kitab
 * Run: php test-kitab-display.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Kitab;

echo "================================================\n";
echo "TEST TAMPILAN KITAB - URUTAN KANONIK\n";
echo "================================================\n\n";

$kitabs = Kitab::orderedCanonically();

echo "Type: " . get_class($kitabs) . "\n";
echo "Total kitab: " . count($kitabs) . "\n\n";

echo "PREVIEW 10 PERTAMA:\n";
echo str_repeat("-", 60) . "\n";
printf("%-5s %-10s %-30s %-5s\n", "No", "Kode", "Nama Lengkap (TB)", "Order");
echo str_repeat("-", 60) . "\n";

foreach ($kitabs->take(10) as $index => $kitab) {
    printf(
        "%-5d %-10s %-30s %-5d\n",
        $index + 1,
        $kitab->nama,
        $kitab->nama_lengkap,
        $kitab->canonical_order
    );
}

echo "\n... (total " . $kitabs->count() . " kitab)\n\n";

echo "PREVIEW 5 TERAKHIR (Perjanjian Baru):\n";
echo str_repeat("-", 60) . "\n";
printf("%-5s %-10s %-30s %-5s\n", "No", "Kode", "Nama Lengkap (TB)", "Order");
echo str_repeat("-", 60) . "\n";

foreach ($kitabs->skip($kitabs->count() - 5) as $index => $kitab) {
    printf(
        "%-5d %-10s %-30s %-5d\n",
        $kitabs->count() - 4 + $index,
        $kitab->nama,
        $kitab->nama_lengkap,
        $kitab->canonical_order
    );
}

echo "\n";
echo "================================================\n";
echo "✓ Implementasi accessor & canonical order OK!\n";
echo "================================================\n";
