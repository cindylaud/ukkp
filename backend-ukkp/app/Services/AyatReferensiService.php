<?php

namespace App\Services;

use App\Models\AyatReferensi;
use App\Models\Kitab;
use App\Models\Khotbah;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AyatReferensiService
{
    /**
     * Simpan range ayat referensi untuk khotbah
     * Loop dari ayat_mulai sampai ayat_selesai dan insert each ke pivot
     * 
     * @param Khotbah $khotbah
     * @param string $kitab (singkatan, contoh: Mat, 1Yo)
     * @param int $pasal
     * @param int $ayat_mulai
     * @param int $ayat_selesai (optional, default = ayat_mulai)
     * @return array ['success' => bool, 'message' => string, 'count' => int]
     */
    public static function addRange(Khotbah $khotbah, string $kitab, int $pasal, int $ayat_mulai, int $ayat_selesai = null)
    {
        try {
            // Default selesai = mulai
            if ($ayat_selesai === null || $ayat_selesai < $ayat_mulai) {
                $ayat_selesai = $ayat_mulai;
            }

            // Normalisasi kitab: terima kode (1Yo) atau nama lengkap (1 Yohanes)
            $kitabCode = $kitab;
            $kitabRecord = \App\Models\Kitab::where('nama', $kitabCode)->first();
            if (!$kitabRecord) {
                // Coba cocokan berdasarkan nama_lengkap (aksesori)
                $kitabRecord = \App\Models\Kitab::all()->first(function ($k) use ($kitab) {
                    return strcasecmp($k->nama_lengkap, $kitab) === 0;
                });
                if ($kitabRecord) {
                    $kitabCode = $kitabRecord->nama;
                }
            }

            if (!$kitabRecord) {
                \Log::error("AyatReferensi: Kitab '{$kitab}' tidak ditemukan");
                return [
                    'success' => false,
                    'message' => "Kitab '{$kitab}' tidak ditemukan di database.",
                    'count' => 0,
                    'inserted' => 0,
                ];
            }

            $saved = 0;
            $duplicates = 0;
            $notFound = 0;
            $notFoundList = [];

            for ($ayat = $ayat_mulai; $ayat <= $ayat_selesai; $ayat++) {
                try {
                    // Cari ayat di tabel ayat_referensis dengan pasal sebagai string
                    $ayatRef = AyatReferensi::where('kitab', $kitabCode)
                        ->where('pasal', (string) $pasal)
                        ->where('ayat', (string) $ayat)
                        ->first();

                    if (!$ayatRef) {
                        $notFoundList[] = $ayat;
                        $notFound++;
                        \Log::warning("AyatReferensi: Ayat {$kitab} {$pasal}:{$ayat} tidak ditemukan");
                        continue;
                    }

                    // Cek duplikasi untuk khotbah ini
                    $exists = DB::table('ayat_referensi_khotbahs')
                        ->where('id_khotbah', $khotbah->id_khotbah)
                        ->where('id_ayat_referensi', $ayatRef->id_ayat_referensi)
                        ->exists();

                    if ($exists) {
                        $duplicates++;
                        continue;
                    }

                    // Insert ke pivot (tabel ini tanpa timestamps)
                    DB::table('ayat_referensi_khotbahs')->insert([
                        'id_khotbah' => $khotbah->id_khotbah,
                        'id_ayat_referensi' => $ayatRef->id_ayat_referensi,
                    ]);

                    $saved++;
                } catch (\Exception $e) {
                    \Log::error("AyatReferensi: Error processing {$kitab} {$pasal}:{$ayat}: {$e->getMessage()}");
                    return [
                        'success' => false,
                        'message' => 'Gagal menyimpan ayat: ' . $e->getMessage(),
                        'count' => $saved,
                        'inserted' => $saved,
                        'duplicates' => $duplicates,
                        'notFound' => $notFound + ($ayatRef ? 0 : 1),
                    ];
                }
            }

            // Guard: jika tidak ada ayat yang berhasil diproses, beri pesan jelas
            if ($saved === 0) {
                $rangeLabel = $ayat_mulai === $ayat_selesai ? (string) $ayat_mulai : ($ayat_mulai . '–' . $ayat_selesai);
                $message = "Ayat tidak ditemukan untuk {$kitabCode} {$pasal}:{$rangeLabel}";
                if ($notFound > 0) {
                    $message .= " ({$notFound} tidak ditemukan)";
                }

                \Log::warning("AyatReferensi::addRange - {$message}");

                return [
                    'success' => false,
                    'message' => $message,
                    'count' => 0,
                    'inserted' => 0,
                    'duplicates' => $duplicates,
                    'notFound' => $notFound,
                ];
            }

            $message = "Berhasil menyimpan {$saved} ayat";
            if ($duplicates > 0) {
                $message .= " ({$duplicates} duplikat)";
            }
            if ($notFound > 0) {
                $message .= " ({$notFound} tidak ditemukan)";
            }

            \Log::info("AyatReferensi::addRange - Khotbah {$khotbah->id_khotbah}: {$message}");

            return [
                'success' => true,
                'message' => $message,
                'count' => $saved,
                'inserted' => $saved,
                'duplicates' => $duplicates,
                'notFound' => $notFound,
            ];
        } catch (\Exception $e) {
            \Log::error("AyatReferensi::addRange Error: {$e->getMessage()}", ['exception' => $e]);
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'count' => 0,
                'inserted' => 0,
            ];
        }
    }

    /**
     * Hapus satu ayat referensi dari khotbah
     */
    public static function remove(Khotbah $khotbah, string $kitab, int $pasal, int $ayat)
    {
        try {
            $ayatRef = AyatReferensi::where('kitab', $kitab)
                ->where('pasal', (string) $pasal)
                ->where('ayat', (string) $ayat)
                ->first();

            if (!$ayatRef) {
                Log::warning("AyatReferensi: Ayat {$kitab} {$pasal}:{$ayat} tidak ditemukan saat menghapus");
                return false;
            }

            $deleted = DB::table('ayat_referensi_khotbahs')
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->where('id_ayat_referensi', $ayatRef->id_ayat_referensi)
                ->delete() > 0;

            if ($deleted) {
                Log::info("AyatReferensi: Menghapus {$kitab} {$pasal}:{$ayat} dari Khotbah {$khotbah->id_khotbah}");
            }

            return $deleted;
        } catch (\Exception $e) {
            Log::error("AyatReferensi::remove Error: {$e->getMessage()}", ['exception' => $e]);
            return false;
        }
    }

    /**
     * Get all ayat referensi for khotbah, grouped by kitab+pasal and consolidated into ranges
     * Returns: 
     * {
     *   kitab: '1Yo',
     *   pasal: '2',
     *   ayat_mulai: 15,
     *   ayat_selesai: 17,
     *   ayats: [15, 16, 17]  // for reference
     * }
     */
    public static function getForKhotbah(Khotbah $khotbah)
    {
        $khotbah->load(['ayatReferensis']);

        $grouped = $khotbah->ayatReferensis->groupBy('kitab')->map(function ($ayats) {
            return $ayats->groupBy('pasal')->map(function ($pasal) {
                // Sort by ayat numerically
                $sorted = $pasal->sortBy(function ($a) {
                    return (int) $a->ayat;
                })->values();

                // Group consecutive verses into ranges
                $ranges = [];
                $current_range = [];

                foreach ($sorted as $ayat) {
                    $ayat_num = (int) $ayat->ayat;

                    if (empty($current_range)) {
                        $current_range = [$ayat_num];
                    } else {
                        // Check if consecutive
                        $last_num = end($current_range);
                        if ($ayat_num === $last_num + 1) {
                            $current_range[] = $ayat_num;
                        } else {
                            // Range ended, save it
                            $ranges[] = [
                                'ayat_mulai' => $current_range[0],
                                'ayat_selesai' => end($current_range),
                                'ayats' => $current_range,
                            ];
                            $current_range = [$ayat_num];
                        }
                    }
                }

                // Add last range
                if (!empty($current_range)) {
                    $ranges[] = [
                        'ayat_mulai' => $current_range[0],
                        'ayat_selesai' => end($current_range),
                        'ayats' => $current_range,
                    ];
                }

                return $ranges;
            });
        });

        // Flatten to array format for JSON response
        $result = [];
        foreach ($grouped as $kitab => $pasals) {
            foreach ($pasals as $pasal => $ranges) {
                foreach ($ranges as $range) {
                    $result[] = array_merge([
                        'kitab' => $kitab,
                        'pasal' => $pasal,
                    ], $range);
                }
            }
        }

        return $result;
    }
}
