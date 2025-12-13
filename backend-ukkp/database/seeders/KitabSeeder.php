<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KitabSeeder extends Seeder
{
    public function run(): void
    {
        $existing = DB::table('kitabs')->count();
        if ($existing > 0) {
            return;
        }

        // Format: ['kode' => 'nama_lengkap']
        $kitabs = [
            // Perjanjian Lama
            'Kej' => 'Kejadian',
            'Kel' => 'Keluaran',
            'Im' => 'Imamat',
            'Bil' => 'Bilangan',
            'Ul' => 'Ulangan',
            'Yos' => 'Yosua',
            'Hak' => 'Hakim-Hakim',
            'Rut' => 'Rut',
            '1Sam' => '1 Samuel',
            '2Sam' => '2 Samuel',
            '1Raj' => '1 Raja-Raja',
            '2Raj' => '2 Raja-Raja',
            '1Taw' => '1 Tawarikh',
            '2Taw' => '2 Tawarikh',
            'Ezr' => 'Ezra',
            'Neh' => 'Nehemia',
            'Est' => 'Ester',
            'Ayub' => 'Ayub',
            'Mzm' => 'Mazmur',
            'Ams' => 'Amsal',
            'Pkh' => 'Pengkhotbah',
            'Kid' => 'Kidung Agung',
            'Yes' => 'Yesaya',
            'Yer' => 'Yeremia',
            'Rat' => 'Ratapan',
            'Yeh' => 'Yehezkiel',
            'Dan' => 'Daniel',
            'Hos' => 'Hosea',
            'Yoel' => 'Yoel',
            'Amos' => 'Amos',
            'Ob' => 'Obaja',
            'Yun' => 'Yunus',
            'Mi' => 'Mikha',
            'Nah' => 'Nahum',
            'Hab' => 'Habakuk',
            'Zef' => 'Zefanya',
            'Hag' => 'Hagai',
            'Zak' => 'Zakharia',
            'Mal' => 'Maleakhi',
            // Perjanjian Baru
            'Mat' => 'Matius',
            'Mrk' => 'Markus',
            'Luk' => 'Lukas',
            'Yoh' => 'Yohanes',
            'Kis' => 'Kisah Para Rasul',
            'Rom' => 'Roma',
            '1Kor' => '1 Korintus',
            '2Kor' => '2 Korintus',
            'Gal' => 'Galatia',
            'Ef' => 'Efesus',
            'Flp' => 'Filipi',
            'Kol' => 'Kolose',
            '1Tes' => '1 Tesalonika',
            '2Tes' => '2 Tesalonika',
            '1Tim' => '1 Timotius',
            '2Tim' => '2 Timotius',
            'Tit' => 'Titus',
            'Flm' => 'Filemon',
            'Ibr' => 'Ibrani',
            'Yak' => 'Yakobus',
            '1Pet' => '1 Petrus',
            '2Pet' => '2 Petrus',
            '1Yoh' => '1 Yohanes',
            '2Yoh' => '2 Yohanes',
            '3Yoh' => '3 Yohanes',
            'Yud' => 'Yudas',
            'Why' => 'Wahyu',
        ];

        $now = now();
        $rows = [];
        foreach ($kitabs as $kode => $namaLengkap) {
            $rows[] = [
                'nama' => $kode,
                'nama_lengkap' => $namaLengkap,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        
        DB::table('kitabs')->insert($rows);
    }
}
