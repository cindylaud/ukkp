<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\StatusKhotbah;
use App\Models\Khotbah;
use App\Helpers\KitabHelper;

class KhotbahDummySeeder extends Seeder
{
    public function run(): void
    {
        // Map status ID from your INSERT statement to seeded status names
        // id_status_khotbah: 2 = 'Direvisi', 3 = 'Disetujui', 4 = 'Dipublikasikan'
        $statusMap = [
            2 => 'Direvisi',
            3 => 'Disetujui',
            4 => 'Dipublikasikan',
        ];

        $khotbahs = [
            [
                'judul' => 'Kerendahan Hati yang Mengangkat Hidup',
                'nama_pengkhotbah' => 'Pdt. Yosep Siahaan',
                'tanggal_khotbah' => '2025-08-17',
                'audio_file' => 'audio/kerendahan_hati.mp3',
                'transkrip_awal' => 'Tentang pentingnya kerendahan hati di hadapan Tuhan.',
                'transkrip_final' => 'Saudara yang dikasihi Tuhan, dunia kita hari ini terlalu kagum pada kehebatan, kekuasaan, dan pengakuan. Namun di hadapan Allah, justru yang berharga adalah hati yang rendah.

Dalam Mi 6:8, Tuhan mengingatkan bahwa hidup yang berkenan bukan soal prestasi besar, melainkan hati yang mau berjalan rendah di hadapan-Nya. Orang yang rendah hati sadar bahwa semua yang ia miliki adalah anugerah. Ia tidak mencari pujian manusia, karena ia tahu kemuliaan hanya milik Tuhan.

Rasul Petrus menulis dalam 1Pe 5:6, "Rendahkanlah dirimu di bawah tangan Tuhan yang kuat." Kerendahan hati bukan berarti minder, tapi pengakuan bahwa tanpa Tuhan, kita tidak bisa apa-apa. Orang sombong menutup pintu anugerah, tetapi orang rendah hati justru mengalami pengangkatan pada waktu Tuhan.

Yesus berkata dalam Mat 23:12, "Barangsiapa merendahkan diri, ia akan ditinggikan." Prinsip Kerajaan Allah selalu terbalik dari logika dunia. Dunia berkata: "Naiklah setinggi-tingginya!" tetapi Tuhan berkata: "Rendahkan dirimu, dan Aku yang akan meninggikanmu."

Saudara, kerendahan hati adalah jalan menuju kedewasaan rohani. Di mana ada kerendahan hati, di situ ada damai, kasih, dan kuasa Tuhan dinyatakan. Mari kita belajar seperti Kristus — yang walaupun Allah, Ia rela merendahkan diri dan menjadi hamba.',
                'ringkasan_awal' => 'Tentang kerendahan hati yang berkenan di hadapan Tuhan.',
                'ringkasan_final' => 'Kerendahan hati membuka jalan bagi kasih karunia Tuhan. Tuhan meninggikan orang yang rela merendahkan diri dan bersandar penuh kepada-Nya.',
                'estimasi' => 28,
                'status_id' => 4,
                'status_highlight' => true,
                'topics' => ['Anugerah'],
                'ayat_refs' => [
                    ['kitab' => 'Mikha', 'pasal' => '6', 'ayat' => '8'],
                    ['kitab' => '1 Petrus', 'pasal' => '5', 'ayat' => '6'],
                    ['kitab' => 'Matius', 'pasal' => '23', 'ayat' => '12'],
                ],
            ],
            [
                'judul' => 'Ketekunan dalam Doa yang Mengubahkan',
                'nama_pengkhotbah' => 'Pdt. Maria Sitorus',
                'tanggal_khotbah' => '2025-08-24',
                'audio_file' => 'audio/ketekunan_dalam_doa.mp3',
                'transkrip_awal' => 'Tentang ketekunan dalam doa yang membentuk iman dan kesetiaan.',
                'transkrip_final' => 'Banyak orang berdoa, tapi sedikit yang bertahan dalam doa. Mereka berhenti ketika doa belum dijawab. Padahal, Yesus mengajar kita untuk bertekun.

Dalam Luk 18:1, Yesus menceritakan perumpamaan tentang janda yang tidak menyerah meminta keadilan. Pesan utamanya sederhana: "Jangan berhenti berdoa." Tuhan bukan tidak peduli, tapi Ia sedang membentuk iman dan karakter melalui waktu menunggu.

Rasul Paulus menulis singkat namun dalam maknanya: 1Tes 5:17, "Tetaplah berdoa." Artinya, doa bukan sekadar aktivitas, tapi gaya hidup. Setiap napas kita bisa menjadi persekutuan dengan Tuhan.

Yak 5:16 berkata, "Doa orang benar sangat besar kuasanya." Kuasa itu bukan berasal dari kata-kata, tapi dari hubungan yang benar dengan Allah. Ketika hati kita sejalan dengan kehendak Tuhan, doa kita menjadi alat untuk menggenapi rencana-Nya.

Saudara, mungkin hari ini engkau sudah lama menunggu jawaban doa. Jangan menyerah. Ketekunan dalam doa bukan soal berapa lama, tapi seberapa setia kita percaya kepada Tuhan yang mendengar. Setiap doa yang keluar dari hati yang benar tidak pernah sia-sia.',
                'ringkasan_awal' => 'Tentang pentingnya doa yang tekun dan percaya kepada Tuhan.',
                'ringkasan_final' => 'Ketekunan dalam doa bukan hanya soal meminta, tapi melatih iman dan kesetiaan. Tuhan mendengar setiap doa, dan menjawabnya pada waktu yang terbaik.',
                'estimasi' => 27,
                'status_id' => 4,
                'status_highlight' => true,
                'topics' => ['Harapan'],
                'ayat_refs' => [
                    ['kitab' => 'Lukas', 'pasal' => '18', 'ayat' => '1'],
                    ['kitab' => '1 Tesalonika', 'pasal' => '5', 'ayat' => '17'],
                    ['kitab' => 'Yakobus', 'pasal' => '5', 'ayat' => '16'],
                ],
            ],
            [
                'judul' => 'Pengampunan yang Membebaskan Hati',
                'nama_pengkhotbah' => 'Pdt. Samuel Pardede',
                'tanggal_khotbah' => '2025-08-31',
                'audio_file' => 'audio/pengampunan_yang_membebaskan.mp3',
                'transkrip_awal' => 'Tentang pengampunan sebagai jalan menuju kebebasan dan pemulihan hati.',
                'transkrip_final' => 'Saudara, salah satu ujian terbesar dalam hidup rohani adalah mengampuni. Tidak mudah mengampuni orang yang melukai kita, tetapi itulah jalan yang Yesus tunjukkan.

Kol 3:13 berkata, "Sabarlah kamu seorang terhadap yang lain, dan ampunilah seorang akan yang lain." Pengampunan bukan karena orang itu layak, tapi karena kita telah lebih dulu diampuni.

Yesus menegaskan dalam Mat 6:14, "Karena jikalau kamu mengampuni kesalahan orang, Bapamu yang di sorga akan mengampuni kamu juga." Artinya, pengampunan adalah bukti kasih karunia yang kita terima.

Ef 4:32 berkata, "Hendaklah kamu ramah seorang terhadap yang lain, penuh kasih mesra dan saling mengampuni." Orang yang mengampuni adalah orang yang bebas. Ia tidak hidup dalam dendam, melainkan dalam kasih.

Saudara, mengampuni bukan berarti melupakan, tapi memilih untuk tidak membiarkan luka itu menguasai kita. Saat kita mengampuni, Tuhan memulihkan hati dan memberi damai yang sejati.

Jangan biarkan kepahitan mengikat hidupmu. Jika Tuhan sudah menghapus dosa kita, siapa kita hingga menahan pengampunan bagi orang lain? Bebaskan hatimu hari ini — karena pengampunan membebaskan, bukan hanya orang lain, tetapi juga dirimu sendiri.',
                'ringkasan_awal' => 'Tentang kekuatan pengampunan yang memulihkan hati dan relasi.',
                'ringkasan_final' => 'Pengampunan bukan kelemahan, melainkan kekuatan rohani yang memulihkan. Ketika kita mengampuni, kita hidup dalam kebebasan dan damai sejahtera Kristus.',
                'estimasi' => 29,
                'status_id' => 4,
                'status_highlight' => true,
                'topics' => ['Kasih', 'Damai Sejahtera'],
                'ayat_refs' => [
                    ['kitab' => 'Kolose', 'pasal' => '3', 'ayat' => '13'],
                    ['kitab' => 'Matius', 'pasal' => '6', 'ayat' => '14'],
                    ['kitab' => 'Efesus', 'pasal' => '4', 'ayat' => '32'],
                ],
            ],
        ];

        $inserted = 0;
        foreach ($khotbahs as $row) {
            $statusId = $row['status_id'] ?? 3;
            $targetName = $statusMap[$statusId] ?? 'Disetujui';
            $status = StatusKhotbah::where('nama_status', $targetName)->first();

            // Upsert by title to avoid duplicates on repeated seeding
            $exists = DB::table('khotbahs')->where('judul', $row['judul'])->exists();
            if ($exists) {
                DB::table('khotbahs')->where('judul', $row['judul'])->update([
                    'nama_pengkhotbah' => $row['nama_pengkhotbah'],
                    'tanggal_khotbah' => $row['tanggal_khotbah'],
                    'audio_file' => $row['audio_file'] ?? null,
                    'transkrip_awal' => $row['transkrip_awal'],
                    'transkrip_final' => $row['transkrip_final'],
                    'ringkasan_awal' => $row['ringkasan_awal'],
                    'ringkasan_final' => $row['ringkasan_final'],
                    'id_status_khotbah' => $status ? $status->id_status_khotbah : DB::raw('id_status_khotbah'),
                    'estimasi' => $row['estimasi'],
                    'status_highlight' => $row['status_highlight'],
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('khotbahs')->insert([
                    'judul' => $row['judul'],
                    'nama_pengkhotbah' => $row['nama_pengkhotbah'],
                    'tanggal_khotbah' => $row['tanggal_khotbah'],
                    'audio_file' => $row['audio_file'] ?? null,
                    'transkrip_awal' => $row['transkrip_awal'],
                    'transkrip_final' => $row['transkrip_final'],
                    'ringkasan_awal' => $row['ringkasan_awal'],
                    'ringkasan_final' => $row['ringkasan_final'],
                    'id_status_khotbah' => $status ? $status->id_status_khotbah : null,
                    'estimasi' => $row['estimasi'],
                    'status_highlight' => $row['status_highlight'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $inserted++;
            }
            $idKhotbah = DB::table('khotbahs')
                ->where('judul', $row['judul'])
                ->orderByDesc('id_khotbah')
                ->value('id_khotbah');

            // Attach topics via pivot (remove old ones first to avoid duplicates)
            $topicNames = $row['topics'] ?? [];
            if (!empty($topicNames) && $idKhotbah) {
                // Delete existing pivot entries for this khotbah
                DB::table('khotbah_topiks')->where('id_khotbah', $idKhotbah)->delete();
                
                $topicIds = DB::table('topik_khotbahs')
                    ->whereIn('nama_topik', $topicNames)
                    ->pluck('id_topik_khotbah')
                    ->all();

                foreach ($topicIds as $idTopik) {
                    DB::table('khotbah_topiks')->insert([
                        'id_khotbah' => $idKhotbah,
                        'id_topik_khotbah' => $idTopik,
                    ]);
                }
            }

            // Attach ayat referensi via pivot (remove old ones first to avoid duplicates)
            $ayatRefs = $row['ayat_refs'] ?? [];
            if (!empty($ayatRefs) && $idKhotbah) {
                DB::table('ayat_referensi_khotbahs')->where('id_khotbah', $idKhotbah)->delete();
                foreach ($ayatRefs as $ref) {
                    $namaLengkap = $ref['kitab'];
                    $singkatan = \App\Helpers\KitabHelper::getSingkatan($namaLengkap);
                    $dbAbbrMap = [
                        'Mikha' => 'Mik',
                        '1 Petrus' => '1Pt',
                        'Matius' => 'Mat',
                        'Lukas' => 'Luk',
                        '1 Tesalonika' => '1Te',
                        'Yakobus' => 'Yak',
                        'Kolose' => 'Kol',
                        'Efesus' => 'Efe',
                    ];
                    $dbCode = $dbAbbrMap[$namaLengkap] ?? null;
                    $pasal = $ref['pasal'];
                    $ayat = $ref['ayat'];

                    // Try exact (support multiple kitab encodings)
                    $query = DB::table('ayat_referensis')
                        ->where('pasal', $pasal)
                        ->where('ayat', $ayat)
                        ->where(function($q) use ($namaLengkap, $singkatan, $dbCode) {
                            $q->where('kitab', $singkatan)
                              ->orWhere('kitab', $namaLengkap);
                            if ($dbCode) {
                                $q->orWhere('kitab', $dbCode);
                            }
                        });
                    $ayatId = $query->value('id_ayat_referensi');

                    // Fallback: partial like on ayat (for ranges / suffixes)
                    if (!$ayatId) {
                        $fallback = DB::table('ayat_referensis')
                            ->where('pasal', $pasal)
                            ->where('ayat', 'like', $ayat . '%')
                            ->where(function($q) use ($namaLengkap, $singkatan, $dbCode) {
                                $q->where('kitab', $singkatan)
                                  ->orWhere('kitab', $namaLengkap);
                                if ($dbCode) {
                                    $q->orWhere('kitab', $dbCode);
                                }
                            })
                            ->orderBy('ayat')
                            ->value('id_ayat_referensi');
                        $ayatId = $fallback;
                    }

                    if ($ayatId) {
                        DB::table('ayat_referensi_khotbahs')->insert([
                            'id_khotbah' => $idKhotbah,
                            'id_ayat_referensi' => $ayatId,
                        ]);
                    } else if (property_exists($this, 'command') && $this->command) {
                        $this->command->warn("Ayat referensi tidak ditemukan untuk: {$namaLengkap} ({$singkatan}) {$pasal}:{$ayat}");
                    }
                }
            }
        }
        if (property_exists($this, 'command') && $this->command) {
            $this->command->info("KhotbahDummySeeder: inserted $inserted new rows (others updated if existed).");
        }
    }
}
