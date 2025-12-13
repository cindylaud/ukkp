<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Kitab extends Model
{
    protected $table = 'kitabs';
    protected $guarded = [];
    
    // Auto-append computed attributes
    protected $appends = ['nama_lengkap', 'canonical_order'];

    /**
     * Mapping kode kitab → nama lengkap Alkitab Terjemahan Baru (TB)
     * Urutan sesuai kanonik Alkitab
     */
    private static array $namaLengkapMap = [
        // Perjanjian Lama
        'Kej' => 'Kejadian',
        'Kel' => 'Keluaran',
        'Ima' => 'Imamat',
        'Bil' => 'Bilangan',
        'Ula' => 'Ulangan',
        'Yos' => 'Yosua',
        'Hak' => 'Hakim-hakim',
        'Rut' => 'Rut',
        '1Sa' => '1 Samuel',
        '2Sa' => '2 Samuel',
        '1Ra' => '1 Raja-raja',
        '2Ra' => '2 Raja-raja',
        '1Ta' => '1 Tawarikh',
        '2Ta' => '2 Tawarikh',
        'Ezr' => 'Ezra',
        'Neh' => 'Nehemia',
        'Est' => 'Ester',
        'Ayb' => 'Ayub',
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
        'Yoe' => 'Yoel',
        'Amo' => 'Amos',
        'Oba' => 'Obaja',
        'Yun' => 'Yunus',
        'Mik' => 'Mikha',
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
        '1Ko' => '1 Korintus',
        '2Ko' => '2 Korintus',
        'Gal' => 'Galatia',
        'Efe' => 'Efesus',
        'Flp' => 'Filipi',
        'Kol' => 'Kolose',
        '1Te' => '1 Tesalonika',
        '2Te' => '2 Tesalonika',
        '1Ti' => '1 Timotius',
        '2Ti' => '2 Timotius',
        'Tit' => 'Titus',
        'Flm' => 'Filemon',
        'Ibr' => 'Ibrani',
        'Yak' => 'Yakobus',
        '1Pt' => '1 Petrus',
        '2Pt' => '2 Petrus',
        '1Yo' => '1 Yohanes',
        '2Yo' => '2 Yohanes',
        '3Yo' => '3 Yohanes',
        'Yud' => 'Yudas',
        'Why' => 'Wahyu',
    ];

    /**
     * Urutan kanonik kitab Alkitab (1-66)
     */
    private static array $canonicalOrder = [
        'Kej' => 1, 'Kel' => 2, 'Ima' => 3, 'Bil' => 4, 'Ula' => 5,
        'Yos' => 6, 'Hak' => 7, 'Rut' => 8, '1Sa' => 9, '2Sa' => 10,
        '1Ra' => 11, '2Ra' => 12, '1Ta' => 13, '2Ta' => 14, 'Ezr' => 15,
        'Neh' => 16, 'Est' => 17, 'Ayb' => 18, 'Mzm' => 19, 'Ams' => 20,
        'Pkh' => 21, 'Kid' => 22, 'Yes' => 23, 'Yer' => 24, 'Rat' => 25,
        'Yeh' => 26, 'Dan' => 27, 'Hos' => 28, 'Yoe' => 29, 'Amo' => 30,
        'Oba' => 31, 'Yun' => 32, 'Mik' => 33, 'Nah' => 34, 'Hab' => 35,
        'Zef' => 36, 'Hag' => 37, 'Zak' => 38, 'Mal' => 39,
        'Mat' => 40, 'Mrk' => 41, 'Luk' => 42, 'Yoh' => 43, 'Kis' => 44,
        'Rom' => 45, '1Ko' => 46, '2Ko' => 47, 'Gal' => 48, 'Efe' => 49,
        'Flp' => 50, 'Kol' => 51, '1Te' => 52, '2Te' => 53, '1Ti' => 54,
        '2Ti' => 55, 'Tit' => 56, 'Flm' => 57, 'Ibr' => 58, 'Yak' => 59,
        '1Pt' => 60, '2Pt' => 61, '1Yo' => 62, '2Yo' => 63, '3Yo' => 64,
        'Yud' => 65, 'Why' => 66,
    ];

    /**
     * Accessor: Nama lengkap kitab untuk tampilan UI
     */
    protected function namaLengkap(): Attribute
    {
        return Attribute::make(
            get: fn () => self::$namaLengkapMap[$this->nama] ?? $this->nama,
        );
    }

    /**
     * Accessor: Urutan kanonik kitab (1-66)
     */
    protected function canonicalOrder(): Attribute
    {
        return Attribute::make(
            get: fn () => self::$canonicalOrder[$this->nama] ?? 999,
        );
    }

    /**
     * Scope: Urutkan berdasarkan urutan kanonik Alkitab
     */
    public function scopeOrderedCanonically($query)
    {
        $kitabs = $query->get();
        
        $sorted = $kitabs->sortBy(function ($kitab) {
            return self::$canonicalOrder[$kitab->nama] ?? 999;
        })->values();
        
        return $sorted;
    }

    public function pasals(): HasMany
    {
        return $this->hasMany(Pasal::class, 'kitab_id');
    }
}
