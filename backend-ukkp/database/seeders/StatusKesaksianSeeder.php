<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusKesaksianSeeder extends Seeder
{
    public function run(): void
    {
        // Standar status untuk kesaksian di aplikasi:
        // - baru: status awal ketika kesaksian dibuat
        // - dilaporkan: jika sudah dilaporkan oleh >= 3 user
        // Status lama dibiarkan jika sudah ada, tapi kita pastikan yang baru tersedia
        $rows = [
            ['nama_status' => 'baru'],
            ['nama_status' => 'dilaporkan'],
        ];

        foreach ($rows as $row) {
            DB::table('status_kesaksians')->updateOrInsert(
                ['nama_status' => $row['nama_status']],
                []
            );
        }
    }
}
