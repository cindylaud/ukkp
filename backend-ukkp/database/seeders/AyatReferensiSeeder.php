<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use League\Csv\Reader;

class AyatReferensiSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan kita menggunakan CSV yang benar (bukan file lain di storage)
        $csvPath = base_path('resources/views/temp/uiukkp/ayat_referensi/tb.csv');

        if (!file_exists($csvPath)) {
            $this->command?->error("File CSV tidak ditemukan: {$csvPath}");
            return;
        }

        $this->command?->info('Memuat file CSV ayat referensi...');

        // Reader CSV
        $csv = Reader::createFromPath($csvPath, 'r');
        $csv->setHeaderOffset(0); // baris header

        // Tentukan nama kolom isi ayat yang aktif di DB
        $textColumn = Schema::hasColumn('ayat_referensis', 'firman') ? 'firman' : (Schema::hasColumn('ayat_referensis', 'isi_ayat') ? 'isi_ayat' : null);
        if ($textColumn === null) {
            $this->command?->error('Kolom firman / isi_ayat tidak ditemukan pada tabel ayat_referensis.');
            return;
        }

        // Bersihkan data lama secara aman (kadang disable FK Schema tidak efektif di sebagian driver)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        // Truncate tabel pivot lebih dulu jika ada
        if (Schema::hasTable('ayat_referensi_khotbahs')) {
            DB::table('ayat_referensi_khotbahs')->truncate();
        }
        DB::table('ayat_referensis')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        $this->command?->info('Tabel ayat_referensis di-reset (truncate).');

        $batchSize = 1000; // tradeoff antara memory & kecepatan
        $batch = [];
        $total = 0;

        foreach ($csv->getRecords() as $record) {
            // Normalisasi data (biarkan ID auto-increment mengikuti urutan CSV)
            $batch[] = [
                'kitab' => trim($record['kitab']),
                'pasal' => (int)$record['pasal'],
                'ayat' => trim($record['ayat']),
                $textColumn => $record['firman'],
            ];

            if (count($batch) >= $batchSize) {
                DB::table('ayat_referensis')->insert($batch);
                $total += count($batch);
                $this->command?->info("Inserted {$total} ayat...");
                $batch = [];
            }
        }

        if ($batch) {
            DB::table('ayat_referensis')->insert($batch);
            $total += count($batch);
        }

        $this->command?->info("Seeding selesai. Total {$total} ayat tersimpan. Verifikasi: id 1 harus kitab 'Kej'. Jalankan query SELECT kitab, pasal, ayat FROM ayat_referensis WHERE id_ayat_referensi = 1;");
    }
}