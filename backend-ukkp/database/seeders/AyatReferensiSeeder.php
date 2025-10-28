<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class AyatReferensiSeeder extends Seeder
{
    public function run()
    {
        $csv = Reader::createFromPath(storage_path('app/tb.csv'), 'r');
        $csv->setHeaderOffset(0); // Assuming first row contains headers
        
        foreach ($csv->getRecords() as $record) {
            DB::table('ayat_referensi')->updateOrInsert(
                [
                    'kitab' => $record['kitab'],
                    'pasal' => intval($record['pasal']),
                    'ayat' => $record['ayat'],
                ],
                [
                    'firman' => $record['firman']
                ]
            );
        }
    }
}