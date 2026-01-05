<?php
/**
 * CLEANUP SCRIPT: Hapus semua data dummy kesaksian
 * 
 * Run ini SEKALI saja untuk membersihkan dummy data
 * Usage: php artisan tinker
 * Lalu copy-paste kode di bawah ini
 */

use Illuminate\Support\Facades\DB;

echo "🧹 Memulai cleanup dummy kesaksian...\n";

DB::transaction(function () {
    // 1. Hapus semua dummy kesaksian (yang dibuat seeder) berdasarkan email dummy
    $dummyEmails = [
        'maria.dummy@ukkp.test',
        'daniel.dummy@ukkp.test',
        'sarah.dummy@ukkp.test',
        'david.dummy@ukkp.test',
        'rachel.dummy@ukkp.test',
        'jonathan.dummy@ukkp.test',
        'debora.dummy@ukkp.test',
    ];

    $dummyUserIds = DB::table('users')
        ->whereIn('email', $dummyEmails)
        ->pluck('id_user');

    echo "Found " . $dummyUserIds->count() . " dummy users\n";

    if ($dummyUserIds->count() > 0) {
        // Hapus share kesaksian dari dummy users
        $deletedShares = DB::table('bagi_kesaksians')
            ->whereIn('id_user', $dummyUserIds)
            ->delete();
        echo "✓ Deleted $deletedShares dummy shares\n";

        // Hapus review/report kesaksian
        $deletedReviews = DB::table('review_kesaksians')
            ->whereIn('id_user', $dummyUserIds)
            ->delete();
        echo "✓ Deleted $deletedReviews dummy reviews\n";

        // Hapus likes kesaksian
        $deletedLikes = DB::table('like_kesaksians')
            ->whereIn('id_user', $dummyUserIds)
            ->delete();
        echo "✓ Deleted $deletedLikes dummy likes\n";

        // Hapus semua kesaksian milik dummy users
        $deletedKesaksian = DB::table('kesaksians')
            ->whereIn('id_user', $dummyUserIds)
            ->delete();
        echo "✓ Deleted $deletedKesaksian dummy kesaksian\n";

        // Hapus dummy users
        $deletedUsers = DB::table('users')
            ->whereIn('email', $dummyEmails)
            ->delete();
        echo "✓ Deleted $deletedUsers dummy users\n";
    } else {
        echo "ℹ No dummy users found\n";
    }
});

echo "\n✅ Cleanup complete! Database cleaned from dummy kesaksian data.\n";
echo "Sekarang kamu bisa input users yang asli.\n";
