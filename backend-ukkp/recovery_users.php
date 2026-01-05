<?php
/**
 * EMERGENCY RECOVERY SCRIPT
 * Run this ONLY ONCE to restore admin/gembala users
 * 
 * Usage: php artisan tinker < recovery_users.php
 * OR just run the code inside tinker manually
 */

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// ========================================
// RECREATE ADMIN USER
// ========================================
// GANTI DATA INI SESUAI DATA ADMIN ASLI KAMU!
$admin = User::updateOrCreate(
    ['email' => 'admin@ukkp.ac.id'], // GANTI dengan email admin asli
    [
        'nama' => 'Administrator UKKP', // GANTI dengan nama admin asli
        'username' => 'admin',
        'password' => Hash::make('admin123'), // GANTI password
        'role' => 'admin',
        'no_telp' => '081234567890',
        'is_verified' => true,
        'verified_at' => now(),
        'tanggal_join' => now(),
    ]
);
echo "✓ Admin created: {$admin->email} (ID: {$admin->id_user})\n";

// ========================================
// RECREATE GEMBALA USER
// ========================================
// GANTI DATA INI SESUAI DATA GEMBALA ASLI KAMU!
$gembala = User::updateOrCreate(
    ['email' => 'gembala@ukkp.ac.id'], // GANTI dengan email gembala asli
    [
        'nama' => 'Gembala UKKP', // GANTI dengan nama gembala asli
        'username' => 'gembala',
        'password' => Hash::make('gembala123'), // GANTI password
        'role' => 'gembala',
        'no_telp' => '081234567891',
        'is_verified' => true,
        'verified_at' => now(),
        'tanggal_join' => now(),
    ]
);
echo "✓ Gembala created: {$gembala->email} (ID: {$gembala->id_user})\n";

// ========================================
// RECREATE JEMAAT USER (KAMU)
// ========================================
// GANTI DATA INI DENGAN DATA AKUN KAMU!
$jemaat = User::updateOrCreate(
    ['email' => 'cindy@ukkp.ac.id'], // GANTI dengan email asli kamu
    [
        'nama' => 'Cindy Laurencia', // GANTI dengan nama asli kamu
        'username' => 'cindy',
        'password' => Hash::make('cindy123'), // GANTI password
        'role' => 'jemaat',
        'no_telp' => '081234567892',
        'is_verified' => true,
        'verified_at' => now(),
        'tanggal_join' => now(),
    ]
);
echo "✓ Jemaat created: {$jemaat->email} (ID: {$jemaat->id_user})\n";

echo "\n🎉 User recovery completed!\n";
echo "Password untuk semua user diatas adalah default, WAJIB GANTI setelah login!\n";
