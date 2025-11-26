<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusKhotbahSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['id_status_khotbah' => 1, 'nama_status' => 'Draft'],
            ['id_status_khotbah' => 2, 'nama_status' => 'Diproses'],
            ['id_status_khotbah' => 3, 'nama_status' => 'Direvisi'],
            ['id_status_khotbah' => 4, 'nama_status' => 'Disetujui'],
            ['id_status_khotbah' => 5, 'nama_status' => 'Dipublikasikan'],
        ];

        foreach ($statuses as $status) {
            DB::table('status_khotbahs')->updateOrInsert(
                ['id_status_khotbah' => $status['id_status_khotbah']],
                $status
            );
        }
    }
}
