<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusKhotbahSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['id_status_khotbah' => 1, 'nama_status' => 'Draft', 'deskripsi' => 'Hasil STT & ringkasan mentah (belum diedit admin)'],
            ['id_status_khotbah' => 2, 'nama_status' => 'Edit Admin', 'deskripsi' => 'Hasil STT & ringkasan sudah diedit admin'],
            ['id_status_khotbah' => 3, 'nama_status' => 'Revisi Gembala', 'deskripsi' => 'Hasil STT & ringkasan sudah diedit gembala'],
            ['id_status_khotbah' => 4, 'nama_status' => 'Siap Publish', 'deskripsi' => 'Sudah disetujui admin, siap dipublish'],
            ['id_status_khotbah' => 5, 'nama_status' => 'Dipublish', 'deskripsi' => 'Sudah dipublikasikan ke jemaat'],
        ];

        foreach ($statuses as $status) {
            DB::table('status_khotbahs')->updateOrInsert(
                ['id_status_khotbah' => $status['id_status_khotbah']],
                $status
            );
        }
    }
}
