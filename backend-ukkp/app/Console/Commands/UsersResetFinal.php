<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UsersResetFinal extends Command
{
    protected $signature = 'users:reset-final {--force : Skip confirmation}';
    protected $description = 'Finalisasi tabel users: TRUNCATE + insert 4 user final (2 admin, 2 gembala)';

    public function handle()
    {
        if (!$this->option('force')) {
            $this->warn('⚠️  PERINGATAN: Command ini akan MENGHAPUS SELURUH DATA TABEL USERS!');
            $this->warn('Setelah itu akan di-insert 4 user final (id_user 1-4).');
            if (!$this->confirm('Lanjutkan?')) {
                $this->info('❌ Dibatalkan.');
                return 1;
            }
        }

        try {
            // 1. Disable foreign key checks
            $this->info('🔓 Disable foreign key checks...');
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // 2. TRUNCATE tabel users (menghapus semua + reset AUTO_INCREMENT)
            $this->info('🗑️  TRUNCATE tabel users...');
            DB::statement('TRUNCATE TABLE users');
            $this->info('  ✓ Tabel users dibersihkan & AUTO_INCREMENT reset');

            // 3. Re-enable foreign key checks
            $this->info('🔒 Re-enable foreign key checks...');
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            // 4. Insert 4 user final
            $this->info('📝 Insert 4 user final...');
            $this->insertFinalUsers();

            $this->info('✅ Selesai! Tabel users siap untuk jemaat register.');
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Insert 4 user final (2 admin, 2 gembala)
     */
    private function insertFinalUsers(): void
    {
        $users = [
            // ADMIN 1
            [
                'nama' => 'Lady Gracia',
                'email' => 'lady.gracia@mail.com',
                'no_telp' => '123456789567',
                'username' => 'lady',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
                'tanggal_join' => Carbon::now(),
            ],
            // ADMIN 2
            [
                'nama' => 'Marshinta',
                'email' => 'marshinta@mail.com',
                'no_telp' => '123456789234',
                'username' => 'shinta',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
                'tanggal_join' => Carbon::now(),
            ],
            // GEMBALA 1
            [
                'nama' => 'Rony Yosefh',
                'email' => 'rony.yosefh@mail.com',
                'no_telp' => '123456789112',
                'username' => 'rony',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
                'tanggal_join' => Carbon::now(),
            ],
            // GEMBALA 2
            [
                'nama' => 'Widianata Ng',
                'email' => 'widianata@mail.com',
                'no_telp' => '123456789678',
                'username' => 'widianata',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'is_verified' => 1,
                'verified_at' => Carbon::now(),
                'tanggal_join' => Carbon::now(),
            ],
        ];

        foreach ($users as $index => $user) {
            DB::table('users')->insert($user);
            $id = $index + 1;
            $this->info("  ✓ ID {$id}: {$user['nama']} ({$user['role']}) | {$user['username']}");
        }
    }
}
