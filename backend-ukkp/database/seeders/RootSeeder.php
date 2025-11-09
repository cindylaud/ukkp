<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RootSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AyatReferensiSeeder::class,
            StatusKhotbahSeeder::class,
            KhotbahDummySeeder::class,
        ]);
    }
}
