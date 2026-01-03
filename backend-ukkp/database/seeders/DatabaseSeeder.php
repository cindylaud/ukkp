<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AyatReferensiSeeder::class,
            StatusKhotbahSeeder::class,
            StatusKesaksianSeeder::class,
            TopikKhotbahSeeder::class,
            KategoriKesaksianSeeder::class,
            // KhotbahDummySeeder::class,  // ← DISABLED: Mencegah auto-attach topik ke khotbah real
        ]);
    }
}