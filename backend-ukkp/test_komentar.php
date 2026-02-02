<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Khotbah;
use App\Models\User;
use App\Models\ReviewKhotbah;

echo "Testing comment system...\n";

// Get first khotbah and user
$khotbah = Khotbah::first();
$user = User::first();

if (!$khotbah || !$user) {
    echo "Error: No khotbah or user found\n";
    exit(1);
}

// Create test comment
$comment = ReviewKhotbah::create([
    'id_khotbah' => $khotbah->id_khotbah,
    'id_user' => $user->id_user,
    'komentar' => 'Ini adalah komentar test untuk khotbah: ' . $khotbah->judul
]);

echo "✓ Comment created successfully!\n";
echo "  - Comment ID: {$comment->id_review}\n";
echo "  - Khotbah: {$khotbah->judul}\n";
echo "  - User: {$user->nama}\n";
echo "  - Comment: " . substr($comment->komentar, 0, 50) . "...\n";

// Load comments for this khotbah
$comments = ReviewKhotbah::where('id_khotbah', $khotbah->id_khotbah)
    ->whereNotNull('komentar')
    ->with('user')
    ->latest('created_at')
    ->get();

echo "\nTotal comments for this khotbah: {$comments->count()}\n";
foreach ($comments as $c) {
    echo "  - {$c->user->nama}: " . substr($c->komentar, 0, 40) . "...\n";
}

echo "\nDone!\n";
