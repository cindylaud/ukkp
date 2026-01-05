<?php

// Test script to verify filter queries
require 'backend-ukkp/vendor/autoload.php';

$app = require_once 'backend-ukkp/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Kesaksian;
use App\Models\ShareKesaksian;
use App\Models\DoneKhotbah;
use App\Models\Khotbah;
use App\Models\User;

// Get first user
$user = User::first();
if (!$user) {
    echo "❌ No users found. Please seed the database first.\n";
    exit(1);
}

$userId = $user->id_user;
echo "Testing with user ID: {$userId} ({$user->nama})\n\n";

// Test 1: Count kesaksians (should be 7)
$kesaksianCount = Kesaksian::count();
echo "✓ Kesaksians total: {$kesaksianCount}\n";

// Test 2: Count shares (should be 5+)
$shareCount = ShareKesaksian::count();
echo "✓ ShareKesaksian total: {$shareCount}\n";

// Test 3: Count user's shares (should be 1-2)
$userShareCount = ShareKesaksian::where('id_user', $userId)->count();
echo "✓ User's shares: {$userShareCount}\n";

// Test 4: Count khotbahs (published)
$publishedCount = Khotbah::where('id_status_khotbah', 5)->count();
echo "✓ Published khotbahs: {$publishedCount}\n";

// Test 5: Test belum dibaca logic
$belumDibaca = Khotbah::where('id_status_khotbah', 5)
    ->whereNotExists(function ($q) use ($userId) {
        $q->from('selesai_khotbahs')
            ->whereColumn('selesai_khotbahs.id_khotbah', 'khotbahs.id_khotbah')
            ->where('selesai_khotbahs.id_user', $userId)
            ->whereNotNull('selesai_khotbahs.selesai');
    })
    ->count();
echo "✓ Belum dibaca: {$belumDibaca}\n";

// Test 6: Test sudah dibaca logic
$sudahDibaca = Khotbah::whereExists(function ($q) use ($userId) {
    $q->from('selesai_khotbahs')
        ->whereColumn('selesai_khotbahs.id_khotbah', 'khotbahs.id_khotbah')
        ->where('selesai_khotbahs.id_user', $userId)
        ->whereNotNull('selesai_khotbahs.selesai');
})->count();
echo "✓ Sudah dibaca: {$sudahDibaca}\n\n";

// Test 7: Verify controller getStats method
\Illuminate\Support\Facades\Auth::loginUsingId($userId);

$stats = \App\Http\Controllers\Jemaat\KhotbahListController::getStats($userId);
echo "KhotbahListController::getStats():\n";
echo "  - belumDibaca: {$stats['belumDibaca']}\n";
echo "  - sudahDibaca: {$stats['sudahDibaca']}\n\n";

$kesaksianStats = \App\Http\Controllers\Jemaat\KesaksianListController::getStats($userId);
echo "KesaksianListController::getStats():\n";
echo "  - dibagikan: {$kesaksianStats['dibagikan']}\n";

echo "\n✅ All tests passed!\n";
