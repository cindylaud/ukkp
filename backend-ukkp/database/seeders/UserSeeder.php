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
                'nama' => 'Riley Donovan',
                'email' => 'riley.donovan@mail.com',
                'no_telp' => '081200112233',
                'username' => 'rileyd',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 2,
                'nama' => 'Avery Collins',
                'email' => 'avery.collins@mail.com',
                'no_telp' => '081233344455',
                'username' => 'averyc',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'tanggal_join' => now(),
            ],

            // === GEMBALA (2) ===
            [
                'id_user' => 3,
                'nama' => 'Micah Owens',
                'email' => 'micah.owens@mail.com',
                'no_telp' => '082266677788',
                'username' => 'mico',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 4,
                'nama' => 'Selene Ward',
                'email' => 'selene.ward@mail.com',
                'no_telp' => '082299900011',
                'username' => 'selene',
                'password' => Hash::make('gembala'),
                'role' => 'gembala',
                'tanggal_join' => now(),
            ],

            // === JEMAAT (6) ===
            [
                'id_user' => 8,
                'nama' => 'Noelle Park',
                'email' => 'noelle.park@mail.com',
                'no_telp' => '083377788899',
                'username' => 'noellep',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 10,
                'nama' => 'Ezra Lin',
                'email' => 'ezra.lin@mail.com',
                'no_telp' => '083311144455',
                'username' => 'ezralin',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 11,
                'nama' => 'Leona Cruz',
                'email' => 'leona.cruz@mail.com',
                'no_telp' => '083322255566',
                'username' => 'leonac',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 12,
                'nama' => 'Dorian Hale',
                'email' => 'dorian.hale@mail.com',
                'no_telp' => '083333366677',
                'username' => 'dorianh',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 13,
                'nama' => 'Mira Elson',
                'email' => 'mira.elson@mail.com',
                'no_telp' => '083344477788',
                'username' => 'mirae',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
            [
                'id_user' => 14,
                'nama' => 'Jonas Patel',
                'email' => 'jonas.patel@mail.com',
                'no_telp' => '083355588899',
                'username' => 'jonasp',
                'password' => Hash::make('jemaat'),
                'role' => 'jemaat',
                'tanggal_join' => now(),
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
