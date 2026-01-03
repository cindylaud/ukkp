<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class CleanAndSeedUsers extends Command
{
    protected $signature = 'clean:users-only {--force : Skip confirmation}';
    protected $description = 'Hapus user dummy & jemaat, sisakan 4 user (2 admin, 2 gembala) dengan ID 1-4 (AMAN)';

    public function handle()
    {
        if (!$this->option('force')) {
            $this->warn('⚠️  Peringatan: Command ini akan menghapus data dummy dan user jemaat!');
            if (!$this->confirm('Lanjutkan?')) {
                $this->info('❌ Dibatalkan.');
                return 1;
            }
        }

        try {
            // 1. Hapus user dummy (Olivia, William, Nathan, Grace)
            $this->info('🗑️  Menghapus user dummy...');
            $this->deleteDummyUsers();

            // 2. Hapus semua user jemaat
            $this->info('🗑️  Menghapus user jemaat...');
            $this->deleteAllJemaatUsers();

            // 3. Reset AUTO_INCREMENT users ke 1
            $this->info('🔄 Reset AUTO_INCREMENT users...');
            $this->resetUserAutoIncrement();

            // 4. Insert 4 user baru dengan ID 1-4
            $this->info('📝 Insert 4 user (2 admin, 2 gembala)...');
            $this->insertFourUsers();

            $this->info('✅ Selesai! Tabel users dibersihkan dan siap untuk testing.');
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Hapus user dummy berdasarkan nama
     */
    private function deleteDummyUsers(): void
    {
        $dummyNames = [
            'Olivia Bennett',
            'William Scott',
            'Nathan Brooks',
            'Grace Miller'
        ];

        foreach ($dummyNames as $name) {
            $count = DB::table('users')->where('nama', $name)->delete();
            if ($count > 0) {
                $this->info("  ✓ Hapus: {$name}");
            }
        }
    }

    /**
     * Hapus semua user dengan role 'jemaat'
     */
    private function deleteAllJemaatUsers(): void
    {
        $count = DB::table('users')
            ->where('role', 'jemaat')
            ->delete();

        if ($count > 0) {
            $this->info("  ✓ Hapus {$count} user jemaat");
        }
    }

    /**
     * Reset AUTO_INCREMENT tabel users ke 1
     */
    private function resetUserAutoIncrement(): void
    {
        // Pastikan tabel kosong atau hampir kosong sebelum reset
        DB::statement('ALTER TABLE users AUTO_INCREMENT = 1');
        $this->info("  ✓ AUTO_INCREMENT users = 1");
    }

    /**
     * Insert 4 user dengan ID 1-4 dalam urutan yang tepat
     */
    private function insertFourUsers(): void
    {
        // Pastikan tabel kosong sebelum insert
        $existingCount = DB::table('users')->count();
        if ($existingCount > 0) {
            $this->warn("  ⚠️  Tabel users masih memiliki {$existingCount} user. Pastikan sudah dihapus.");
            return;
        }

        $users = [
            // ADMIN
            [
                'nama' => 'Lady Gracia',
                'email' => 'lady.gracia@mail.com',
                'no_telp' => '123456789567',
                'username' => 'lady',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
            ],
            [
                'nama' => 'Marshinta',
                'email' => 'marshinta@mail.com',
                'no_telp' => '123456789234',
                'username' => 'shinta',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
            ],
            // GEMBALA
            [
                'nama' => 'Rony Yosefh',
                'email' => 'rony.yosefh@mail.com',
                'no_telp' => '123456789112',
                'username' => 'rony',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
            ],
            [
                'nama' => 'Widianata Ng',
                'email' => 'widianata@mail.com',
                'no_telp' => '123456789678',
                'username' => 'widianata',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
            ],
        ];

        foreach ($users as $index => $user) {
            DB::table('users')->insert($user);
            $id = $index + 1;
            $this->info("  ✓ ID {$id}: {$user['nama']} ({$user['role']})");
        }
    }
}
