<?php
/**
 * RESTORE ORIGINAL USERS SCRIPT
 * 
 * Edit data di bawah dengan info users asli kamu!
 * Lalu run di tinker untuk restore users
 */

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "👤 Restoring original users...\n\n";

// ========================================
// EDIT DATA INI DENGAN USERS ASLI KAMU
// ========================================

// USER 1: ADMIN
$adminData = [
    'email' => 'admin@ukkp.ac.id',           // ← GANTI dengan email admin asli
    'nama' => 'Admin UKKP',                  // ← GANTI dengan nama admin
    'username' => 'admin',
    'password' => Hash::make('password'),    // ← GANTI dengan password baru
    'role' => 'admin',
    'no_telp' => '081234567890',
    'is_verified' => true,
    'verified_at' => now(),
    'tanggal_join' => now(),
];

// USER 2: GEMBALA
$gembalData = [
    'email' => 'gembala@ukkp.ac.id',        // ← GANTI dengan email gembala asli
    'nama' => 'Gembala UKKP',               // ← GANTI dengan nama gembala
    'username' => 'gembala',
    'password' => Hash::make('password'),    // ← GANTI dengan password baru
    'role' => 'gembala',
    'no_telp' => '081234567891',
    'is_verified' => true,
    'verified_at' => now(),
    'tanggal_join' => now(),
];

// USER 3: KAMU (JEMAAT)
$jemaatData = [
    'email' => 'cindy@ukkp.ac.id',          // ← GANTI dengan email kamu asli
    'nama' => 'Cindy Laurencia',            // ← GANTI dengan nama kamu
    'username' => 'cindy',
    'password' => Hash::make('password'),    // ← GANTI dengan password baru
    'role' => 'jemaat',
    'no_telp' => '081234567892',
    'is_verified' => true,
    'verified_at' => now(),
    'tanggal_join' => now(),
];

// ========================================
// INSERT USERS
// ========================================

try {
    User::updateOrCreate(
        ['email' => $adminData['email']],
        $adminData
    );
    echo "✓ Admin user restored: {$adminData['email']}\n";

    User::updateOrCreate(
        ['email' => $gembalData['email']],
        $gembalData
    );
    echo "✓ Gembala user restored: {$gembalData['email']}\n";

    User::updateOrCreate(
        ['email' => $jemaatData['email']],
        $jemaatData
    );
    echo "✓ Jemaat user restored: {$jemaatData['email']}\n";

    echo "\n✅ All users restored!\n";
    echo "\n⚠️  PENTING: Ganti semua password di atas dengan password yang aman!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
