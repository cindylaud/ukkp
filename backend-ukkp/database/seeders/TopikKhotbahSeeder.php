<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopikKhotbahSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['id_topik_khotbah' => 1, 'nama_topik' => 'Kasih'],
            ['id_topik_khotbah' => 2, 'nama_topik' => 'Anugerah'],
            ['id_topik_khotbah' => 3, 'nama_topik' => 'Kegelisahan'],
            ['id_topik_khotbah' => 4, 'nama_topik' => 'Harapan'],
            ['id_topik_khotbah' => 5, 'nama_topik' => 'Depresi'],
            ['id_topik_khotbah' => 6, 'nama_topik' => 'Damai Sejahtera'],
            ['id_topik_khotbah' => 7, 'nama_topik' => 'Ketakutan'],
            ['id_topik_khotbah' => 8, 'nama_topik' => 'Sukacita'],
            ['id_topik_khotbah' => 9, 'nama_topik' => 'Kehilangan'],
            ['id_topik_khotbah' => 10, 'nama_topik' => 'Penyembuhan'],
        ];

        foreach ($topics as $t) {
            DB::table('topik_khotbahs')->updateOrInsert(
                ['id_topik_khotbah' => $t['id_topik_khotbah']],
                $t
            );
        }
    }
}
