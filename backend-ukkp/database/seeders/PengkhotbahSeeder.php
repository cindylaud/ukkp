<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengkhotbah;

class PengkhotbahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seed data awal pengkhotbah yang sering memberikan khotbah
     */
    public function run(): void
    {
        $pengkhotbahs = [
            'Ps. Henny Kristianus',
            'Ps. Gideon Simajuntak',
            'Ps. Michael Gunawan',
            'Ps. Amanda Zevannya',
            'Ev. Intan Sri',
            'Ps. Debby Basjir',
        ];

        foreach ($pengkhotbahs as $nama) {
            Pengkhotbah::firstOrCreate(
                ['nama_pengkhotbah' => $nama],
                ['nama_pengkhotbah' => $nama]
            );
        }
    }
}
