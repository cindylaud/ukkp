<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // === ADMIN (2) ===
            [
                'id_user' => 1,
                'nama' => 'Emily Carter',
                'email' => 'emily.carter@mail.com',
                'no_telp' => '081234567890',
                'username' => 'emily',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 2,
                'nama' => 'James Anderson',
                'email' => 'james.anderson@mail.com',
                'no_telp' => '082345678901',
                'username' => 'james',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'tanggal_join' => now(),
            ],

            // === GEMBALA (2) ===
            [
                'id_user' => 3,
                'nama' => 'John Matthews',
                'email' => 'john.matthews@mail.com',
                'no_telp' => '083456789012',
                'username' => 'john',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 4,
                'nama' => 'Sarah Thompson',
                'email' => 'sarah.thompson@mail.com',
                'no_telp' => '084567890123',
                'username' => 'sarah',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'tanggal_join' => now(),
            ],

            // === JEMAAT (3) ===
            [
                'id_user' => 5,
                'nama' => 'Michael Roberts',
                'email' => 'michael.roberts@mail.com',
                'no_telp' => '085678901234',
                'username' => 'michael',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 6,
                'nama' => 'Laura Wilson',
                'email' => 'laura.wilson@mail.com',
                'no_telp' => '086789012345',
                'username' => 'laura',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 7,
                'nama' => 'Daniel Harris',
                'email' => 'daniel.harris@mail.com',
                'no_telp' => '087890123456',
                'username' => 'daniel',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['id_user' => $user['id_user']],
                $user
            );
        }
    }
}
