<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ReviewKhotbah;
use App\Models\ReviewKesaksian;

echo "=== DATA VERIFICATION ===\n\n";

// Check ReviewKhotbah
echo "1. ReviewKhotbah (Should be displayed on /admin/review-khotbah):\n";
$khotbahs = ReviewKhotbah::with('user', 'khotbah')
    ->whereNotNull('komentar')
    ->latest('created_at')
    ->take(3)
    ->get();

foreach ($khotbahs as $r) {
    echo "   ID: {$r->id_review} | User: {$r->user->nama} | Khotbah: {$r->khotbah->judul} | Comment: " . substr($r->komentar, 0, 30) . "...\n";
}

// Check ReviewKesaksian  
echo "\n2. ReviewKesaksian (Should NOT be displayed on /admin/review-khotbah):\n";
$kesaksians = ReviewKesaksian::with('user', 'kesaksian')
    ->whereNotNull('komentar')
    ->latest('created_at')
    ->take(3)
    ->get();

foreach ($kesaksians as $r) {
    echo "   ID: {$r->id_review} | User: {$r->user->nama} | Kesaksian: {$r->kesaksian->judul} | Comment: " . substr($r->komentar, 0, 30) . "...\n";
}

echo "\nNote: Check if displayed data matches ReviewKhotbah or ReviewKesaksian\n";
