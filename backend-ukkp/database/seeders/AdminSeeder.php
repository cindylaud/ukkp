<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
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
            [
                'id_user' => 3,
                'nama' => 'Olivia Bennett',
                'email' => 'olivia.bennett@mail.com',
                'no_telp' => '083456789012',
                'username' => 'olivia',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'tanggal_join' => now(),
            ],
        ];

        foreach ($admins as $admin) {
            // updateOrInsert makes this seeder idempotent and safe to run multiple times
            DB::table('user')->updateOrInsert(
                ['id_user' => $admin['id_user']],
                $admin
            );
        }
    }
}
