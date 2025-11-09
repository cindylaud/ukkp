<?php

namespace App\Helpers;

class KitabHelper
{
    /**
     * Mapping singkatan kitab ke nama lengkap dengan urutan Alkitab
     */
    public static function getKitabMapping()
    {
        return [
            // Perjanjian Lama
            'Kej' => 'Kejadian',
            'Kel' => 'Keluaran',
            'Im' => 'Imamat',
            'Bil' => 'Bilangan',
            'Ul' => 'Ulangan',
            'Yos' => 'Yosua',
            'Hak' => 'Hakim-hakim',
            'Rut' => 'Rut',
            '1Sam' => '1 Samuel',
            '2Sam' => '2 Samuel',
            '1Raj' => '1 Raja-raja',
            '2Raj' => '2 Raja-raja',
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
            'Am' => 'Amos',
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
    }

    /**
     * Get nama lengkap dari singkatan
     */
    public static function getNamaLengkap($singkatan)
    {
        $mapping = self::getKitabMapping();
        return $mapping[$singkatan] ?? $singkatan;
    }

    /**
     * Get singkatan dari nama lengkap
     */
    public static function getSingkatan($namaLengkap)
    {
        $mapping = array_flip(self::getKitabMapping());
        return $mapping[$namaLengkap] ?? $namaLengkap;
    }

    /**
     * Get ordered list of kitab (singkatan => nama lengkap) yang ada di database
     */
    public static function getOrderedKitabs($kitabsFromDb)
    {
        $mapping = self::getKitabMapping();
        $result = [];
        
        // Loop through mapping (already in Bible order) and check if exists in DB
        foreach ($mapping as $singkatan => $namaLengkap) {
            if ($kitabsFromDb->contains($singkatan)) {
                $result[$singkatan] = $namaLengkap;
            }
        }
        
        return $result;
    }
}
