<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriKesaksianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['id_kategori_kesaksian' => 1, 'nama_kategori' => 'Pemulihan'],
            ['id_kategori_kesaksian' => 2, 'nama_kategori' => 'Mujizat'],
            ['id_kategori_kesaksian' => 3, 'nama_kategori' => 'Kekuatan Iman'],
            ['id_kategori_kesaksian' => 4, 'nama_kategori' => 'Pertobatan'],
            ['id_kategori_kesaksian' => 5, 'nama_kategori' => 'Pengampunan'],
            ['id_kategori_kesaksian' => 6, 'nama_kategori' => 'Penyertaan Tuhan'],
            ['id_kategori_kesaksian' => 7, 'nama_kategori' => 'Pengharapan'],
            ['id_kategori_kesaksian' => 8, 'nama_kategori' => 'Keluarga'],
            ['id_kategori_kesaksian' => 9, 'nama_kategori' => 'Pekerjaan dan Berkat'],
            ['id_kategori_kesaksian' => 10, 'nama_kategori' => 'Kesembuhan'],
        ];

        DB::table('kategori_kesaksians')->upsert(
            $rows,
            ['id_kategori_kesaksian'],
            ['nama_kategori']
        );
    }
}