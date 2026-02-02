<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ReviewKhotbah;

echo "=== DETAILED VERIFICATION ===\n\n";

$rk = ReviewKhotbah::with('user', 'khotbah')
    ->whereNotNull('komentar')
    ->first();

if (!$rk) {
    echo "ERROR: No ReviewKhotbah with komentar found!\n";
    exit(1);
}

echo "1. ReviewKhotbah Record:\n";
echo "   ID Review: {$rk->id_review}\n";
echo "   ID Khotbah (FK): {$rk->id_khotbah}\n";
echo "   ID User (FK): {$rk->id_user}\n";
echo "   Komentar: " . substr($rk->komentar, 0, 50) . "...\n";
echo "   Created At: {$rk->created_at}\n";
echo "   Deleted At: {$rk->deleted_at}\n";

echo "\n2. User Relationship:\n";
echo "   User Name: {$rk->user->nama}\n";
echo "   User Email: {$rk->user->email}\n";

echo "\n3. Khotbah Relationship:\n";
if ($rk->khotbah) {
    echo "   Khotbah ID: {$rk->khotbah->id_khotbah}\n";
    echo "   Khotbah Judul: {$rk->khotbah->judul}\n";
} else {
    echo "   ERROR: Khotbah relationship is NULL!\n";
    echo "   Checking if khotbah record exists...\n";
    $khotbah = \App\Models\Khotbah::find($rk->id_khotbah);
    echo "   Khotbah in DB: " . ($khotbah ? $khotbah->judul : 'NOT FOUND') . "\n";
}

echo "\n4. Table Verification:\n";
echo "   review_khotbahs count: " . ReviewKhotbah::count() . "\n";
echo "   review_khotbahs with komentar: " . ReviewKhotbah::whereNotNull('komentar')->count() . "\n";
echo "   khotbahs count: " . \App\Models\Khotbah::count() . "\n";
