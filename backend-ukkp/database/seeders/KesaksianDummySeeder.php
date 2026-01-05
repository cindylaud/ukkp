<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KesaksianDummySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            // Pastikan status dasar tersedia sesuai flow moderasi
            $statusRows = [
                ['id_status_kesaksian' => 1, 'nama_status' => 'Dipublikasikan'],
                ['id_status_kesaksian' => 2, 'nama_status' => 'Dilaporkan'],
                ['id_status_kesaksian' => 3, 'nama_status' => 'Dihapus'],
            ];

            foreach ($statusRows as $row) {
                DB::table('status_kesaksians')->updateOrInsert(
                    ['id_status_kesaksian' => $row['id_status_kesaksian']],
                    $row
                );
            }

            // Insert dummy jemaat (ONLY if email not exists)
            // Gunakan email dummy agar tidak bentrok dengan admin/gembala yang sudah ada
            $password = Hash::make('jemaatukkp');
            $jemaat = [
                ['nama' => 'Maria Stefani',    'email' => 'maria.dummy@ukkp.test',    'no_telp' => '0812-1111-2222', 'username' => 'maria',    'password' => $password, 'role' => 'jemaat', 'is_verified' => true, 'verified_at' => $now, 'tanggal_join' => $now],
                ['nama' => 'Daniel Pratama',   'email' => 'daniel.dummy@ukkp.test',   'no_telp' => '0813-2222-3333', 'username' => 'daniel',   'password' => $password, 'role' => 'jemaat', 'is_verified' => true, 'verified_at' => $now, 'tanggal_join' => $now],
                ['nama' => 'Sarah Angelina',   'email' => 'sarah.dummy@ukkp.test',    'no_telp' => '0814-3333-4444', 'username' => 'sarah',    'password' => $password, 'role' => 'jemaat', 'is_verified' => true, 'verified_at' => $now, 'tanggal_join' => $now],
                ['nama' => 'David Kurniawan',  'email' => 'david.dummy@ukkp.test',    'no_telp' => '0815-4444-5555', 'username' => 'david',    'password' => $password, 'role' => 'jemaat', 'is_verified' => true, 'verified_at' => $now, 'tanggal_join' => $now],
                ['nama' => 'Rachel Christine',  'email' => 'rachel.dummy@ukkp.test',   'no_telp' => '0816-5555-6666', 'username' => 'rachel',   'password' => $password, 'role' => 'jemaat', 'is_verified' => true, 'verified_at' => $now, 'tanggal_join' => $now],
                ['nama' => 'Jonathan Andrew',  'email' => 'jonathan.dummy@ukkp.test', 'no_telp' => '0817-6666-7777', 'username' => 'jonathan', 'password' => $password, 'role' => 'jemaat', 'is_verified' => true, 'verified_at' => $now, 'tanggal_join' => $now],
                ['nama' => 'Debora Grace',     'email' => 'debora.dummy@ukkp.test',   'no_telp' => '0818-7777-8888', 'username' => 'debora',   'password' => $password, 'role' => 'jemaat', 'is_verified' => true, 'verified_at' => $now, 'tanggal_join' => $now],
            ];

            // Insert only (tidak update existing users)
            foreach ($jemaat as $user) {
                DB::table('users')->insertOrIgnore($user);
            }

            $userIds = DB::table('users')
                ->whereIn('email', array_column($jemaat, 'email'))
                ->pluck('id_user', 'email');

            $u = fn (string $email) => $userIds[$email];

            // Kesaksian definitions
            $kesaksianIds = [];
            $kesaksianDefs = [
                [
                    'key' => 'k1',
                    'email' => 'maria.dummy@ukkp.test',
                    'kategori' => 2,
                    'judul' => 'Pertolongan Tuhan di masa studi',
                    'anonim' => 'no',
                    'tipe' => 'panduan',
                    'status' => 1,
                    'created' => $now->copy()->subDays(10),
                    'panduan' => [
                        'kondisi_sebelum' => <<<TEXT
Sebelum mengalami pertolongan Tuhan, aku menjalani hari-hari kuliah dengan perasaan tertekan yang sulit dijelaskan. Aku sering bangun pagi dengan dada terasa berat, seperti ada beban yang menekan dari dalam. Dalam proses menyiapkan skripsi, aku merasa semua orang tampak lebih cepat dan lebih rapi dibanding aku. Setiap kali melihat teman mengirim progress ke dosen, aku langsung merasa tertinggal. Akhirnya aku mulai membandingkan diri, mengukur nilai diriku dari seberapa cepat aku menyelesaikan bab, dan itu membuat pikiranku semakin kacau.

Aku juga mengalami kebiasaan menunda karena takut salah. Aku membuka dokumen skripsi, lalu menutupnya lagi karena merasa kalimatku belum bagus, referensiku kurang, atau strukturnya tidak sesuai. Ketakutan itu lama-lama berubah jadi rasa bersalah. Aku merasa tidak disiplin, tidak layak, dan seolah-olah Tuhan pasti kecewa melihat aku tidak produktif. Namun di sisi lain, aku tetap memaksa diri untuk kuat, sehingga aku jarang cerita ke siapa pun. Aku menyimpan semuanya sendiri, bahkan ketika teman bertanya kabar, aku jawab baik-baik saja.

Di saat yang sama, jadwal tidurku juga berantakan. Ada malam yang aku tidur sangat larut karena panik, ada juga malam yang aku tidak bisa tidur karena pikiranku terus memutar skenario terburuk: kalau sidang gagal, kalau dosen marah, kalau orang tua kecewa. Setiap kali mau berdoa, aku merasa doaku hanya kalimat-kalimat kosong. Aku percaya Tuhan itu baik, tapi hatiku tidak tenang. Aku rindu damai, tapi aku tidak tahu harus mulai dari mana.
TEXT,
                        'perjumpaan' => <<<TEXT
Pada suatu malam, setelah seharian mencoba mengerjakan skripsi dan tidak ada yang terasa maju, aku akhirnya berhenti. Aku duduk di kamar dalam keadaan capek, dan untuk pertama kalinya aku mengakui dengan jujur bahwa aku tidak sanggup. Aku berdoa tanpa kalimat indah, hanya bilang, "Tuhan, aku lelah. Aku takut. Aku nggak tahu harus gimana." Saat itu aku juga teringat bahwa selama ini aku lebih sibuk membuktikan diri daripada bersandar pada Tuhan.

Aku kemudian membuka firman dan membaca perlahan, bukan untuk mencari ayat yang pas, tapi untuk menenangkan diri. Aneh rasanya, karena semakin aku membaca, semakin terasa bahwa Tuhan tidak sedang menuntut aku untuk sempurna, tetapi mengundang aku untuk percaya. Aku merasa seperti diingatkan bahwa proses adalah bagian dari pembentukan karakter, bukan sekadar target akademik. Di situ aku mulai menuliskan hal-hal yang paling membuatku takut: takut gagal, takut mengecewakan orang, takut dinilai bodoh, takut tidak punya masa depan. Lalu satu per satu aku serahkan itu dalam doa.

Beberapa hari setelahnya, ada momen sederhana yang menurutku adalah cara Tuhan menuntun. Dosen pembimbing yang biasanya terasa menakutkan ternyata memberikan arahan yang sangat jelas. Aku juga mendapat ide untuk memecah tugas besar menjadi langkah kecil. Aku mulai menulis outline harian: hari ini cukup cari 3 jurnal, besok cukup rapikan subbab, lusa cukup revisi paragraf. Hal yang sebelumnya terasa mustahil menjadi lebih mungkin dikerjakan. Yang paling terasa bukan tiba-tiba semuanya mudah, tapi hatiku berubah: aku tidak lagi dikuasai panik. Aku bisa bernapas, bisa fokus, dan bisa percaya bahwa Tuhan menyertai proses ini.
TEXT,
                        'kehidupan_sesudah' => <<<TEXT
Setelah melewati proses itu, aku menyadari bahwa pertolongan Tuhan sering datang melalui perubahan cara pandang dan ketekunan kecil, bukan hanya lewat kejadian besar. Aku mulai membangun rutinitas yang lebih sehat. Setiap pagi, sebelum membuka laptop, aku berdoa sebentar dan menuliskan satu hal yang ingin aku syukuri. Aku juga belajar membuat target yang realistis. Dulu aku ingin menyelesaikan banyak hal sekaligus, sekarang aku belajar menghargai progres kecil: satu halaman selesai, satu referensi ketemu, satu revisi beres. Dari situ aku melihat bahwa Tuhan memimpin langkah demi langkah.

Aku juga mulai terbuka kepada orang terdekat. Aku bercerita ke teman pelayanan dan minta didoakan. Ternyata, ketika aku jujur, aku tidak dihakimi. Aku justru dikuatkan. Hal ini mengajarkanku bahwa Tuhan juga bekerja melalui komunitas. Selain itu, aku lebih berani bertanya kepada dosen dan tidak lagi menunggu sampai semua sempurna. Aku belajar menerima koreksi sebagai bagian dari proses bertumbuh.

Secara emosional, aku jadi lebih stabil. Masih ada hari-hari capek dan bingung, tapi aku tidak lagi langsung tenggelam dalam rasa takut. Ketika pikiran negatif datang, aku belajar berhenti dan mengingat bahwa nilai diriku tidak ditentukan oleh skripsi. Aku tetap berusaha maksimal, namun dengan hati yang lebih tenang. Aku percaya Tuhan tidak meninggalkanku hanya karena aku lambat. Aku percaya Ia sedang membentuk ketekunanku, kerendahan hatiku, dan imanku.

Kesimpulannya, pertolongan Tuhan di masa studi bukan hanya membuat tugas selesai, tetapi membuat aku belajar percaya di tengah proses. Aku sekarang bisa berkata: Tuhan benar-benar hadir dalam hal yang sederhana, dan damai sejahtera-Nya itu nyata ketika aku memilih bersandar, bukan sekadar berjuang sendirian.
TEXT,
                    ],
                ],
                [
                    'key' => 'k2',
                    'email' => 'daniel.dummy@ukkp.test',
                    'kategori' => 3,
                    'judul' => 'Pemulihan relasi keluarga',
                    'anonim' => 'yes',
                    'tipe' => 'panduan',
                    'status' => 1,
                    'created' => $now->copy()->subDays(9),
                    'panduan' => [
                        'kondisi_sebelum' => <<<TEXT
Dalam beberapa tahun terakhir, hubungan keluargaku terasa seperti berjalan di atas kaca. Tidak ada pertengkaran besar yang meledak, tetapi ada jarak yang dingin dan sunyi. Kami tinggal satu rumah, namun rasanya seperti orang asing. Aku sering makan tanpa banyak bicara, dan kalaupun ada obrolan, hanya hal-hal praktis seperti jadwal atau kebutuhan rumah. Di dalam hati, aku menyimpan banyak kekecewaan: ada kata-kata yang pernah diucapkan orang tuaku yang membuatku terluka, dan aku juga sadar aku pernah menjawab dengan kasar karena emosi.

Lama-lama, aku terbiasa menahan semuanya. Aku tidak lagi berharap keluarga bisa mengerti aku. Aku memilih diam, tapi diam itu tidak menyembuhkan. Diam itu justru menumpuk rasa pahit. Aku mulai membangun tembok di hati: "ngapain cerita, toh mereka tidak akan paham." Setiap kali melihat keluarga lain terlihat hangat, aku iri. Namun aku juga takut kalau aku mencoba membuka percakapan, malah akan memicu konflik baru. Jadi aku memilih aman: menjaga jarak.

Dalam keadaan seperti itu, aku juga merasa sulit berdoa. Aku tahu Tuhan mengajarkan kasih, tetapi aku merasa hatiku kosong. Aku berusaha tetap ikut ibadah, tetapi dalam kehidupan sehari-hari, aku sering jatuh dalam sikap dingin dan sinis. Aku mulai merasionalisasi, "yang penting aku tidak ribut." Padahal Tuhan mau lebih dari sekadar tidak ribut; Tuhan mau ada pemulihan. Tapi pada fase itu, aku tidak melihat jalan keluar dan tidak punya harapan bahwa keadaan bisa berubah.
TEXT,
                        'perjumpaan' => <<<TEXT
Momen perubahan terjadi lewat hal yang sederhana, bukan lewat kejadian dramatis. Pada suatu kesempatan, aku mengikuti sebuah sesi sharing rohani yang membahas tentang pengampunan dan cara Tuhan memulihkan relasi. Yang mengena bagiku adalah kalimat bahwa pengampunan bukan berarti melupakan semua rasa sakit, tetapi memilih melepaskan hak untuk membalas dan menyerahkan penghakiman kepada Tuhan. Aku merasa tertusuk, karena selama ini aku memang menyimpan daftar kesalahan keluarga di kepalaku.

Setelah sesi itu, aku pulang dengan perasaan campur aduk. Aku berdoa di kamar, dan untuk pertama kalinya aku mengakui bahwa aku juga bersalah. Aku meminta Tuhan melembutkan hatiku, karena aku tidak mampu mengasihi dengan kekuatanku sendiri. Aku juga mulai mengambil langkah kecil: menyapa lebih dulu, menanyakan kabar, menawarkan bantuan kecil di rumah. Di awal, rasanya canggung. Aku merasa seperti orang yang sedang belajar berjalan.

Lalu ada satu hari ketika orang tuaku terlihat lelah. Aku memberanikan diri menanyakan apakah mereka baik-baik saja. Percakapan singkat itu ternyata membuka pintu. Mereka mulai bercerita tentang beban pekerjaan, kekhawatiran finansial, dan tekanan yang selama ini juga mereka simpan. Aku baru sadar bahwa mereka pun punya pergumulan yang tidak pernah aku lihat. Di situ aku merasa Tuhan menyingkapkan bahwa di balik sikap keras, sering ada ketakutan yang belum disembuhkan.

Prosesnya tidak instan. Ada saat kami kembali salah paham. Tetapi setiap kali terjadi, aku mencoba mengingat bahwa Tuhan sedang memulihkan, bukan menghancurkan. Aku belajar mengendalikan nada bicara, belajar mendengar lebih dulu, dan belajar minta maaf tanpa menunggu pihak lain sempurna.
TEXT,
                        'kehidupan_sesudah' => <<<TEXT
Hari ini, hubungan keluarga kami belum sempurna, tetapi jelas jauh lebih sehat dibanding sebelumnya. Ada hal-hal yang dulu terasa mustahil, sekarang mulai menjadi kebiasaan baru. Kami bisa makan bersama sambil cerita hal ringan, bisa tertawa tanpa rasa tegang, dan bisa saling bertanya kabar tanpa curiga. Pemulihan ini terjadi karena Tuhan mengubah hati, bukan karena kami tiba-tiba jadi orang yang lebih baik.

Aku juga belajar bahwa pemulihan relasi adalah perjalanan. Ada hari yang terasa mudah, ada juga hari yang kembali menantang. Namun bedanya sekarang, ketika konflik kecil muncul, aku tidak langsung menghindar. Aku mencoba membicarakan dengan tenang, dan kalau emosi mulai naik, aku belajar menunda percakapan untuk mendinginkan diri. Aku juga belajar menyampaikan perasaan tanpa menyalahkan. Hal ini sangat membantuku.

Selain itu, aku mulai membangun kebiasaan rohani bersama keluarga, meskipun sederhana. Kadang kami berdoa singkat sebelum tidur, atau saling mendoakan saat ada kebutuhan. Aku melihat bahwa doa menjadi jembatan yang mempersatukan, karena doa mengingatkan bahwa kami semua sama-sama membutuhkan Tuhan. Aku pun lebih mengerti bahwa keluargaku bukan musuh, tetapi orang-orang yang Tuhan percayakan untuk aku kasihi.

Kesaksian ini mengajarkanku satu hal: Tuhan sanggup memulihkan apa yang terasa dingin dan mati. Ketika aku mengambil langkah kecil dalam ketaatan, Tuhan menyertai dan membuka pintu. Aku bersyukur karena Tuhan tidak hanya memperbaiki relasi, tetapi juga membentuk karakternya di dalamku: lebih sabar, lebih lembut, dan lebih mau mengasihi.
TEXT,
                    ],
                ],
                [
                    'key' => 'k3',
                    'email' => 'sarah.dummy@ukkp.test',
                    'kategori' => 1,
                    'judul' => 'Dikuatkan saat pelayanan',
                    'anonim' => 'no',
                    'tipe' => 'bebas',
                    'status' => 1,
                    'created' => $now->copy()->subDays(8),
                    'panduan' => [
                        'kondisi_sebelum' => null,
                        'perjumpaan' => null,
                        'kehidupan_sesudah' => <<<TEXT
Aku pernah berada di fase pelayanan yang terasa berat. Bukan karena tugasnya terlalu banyak, tetapi karena hatiku mulai kering. Aku datang ke kegiatan, aku menyelesaikan tanggung jawab, namun aku merasa seperti mesin. Di dalam hati, ada pertanyaan: "Apa gunanya aku melakukan semua ini?" Aku juga mulai merasa lelah melihat banyak kebutuhan orang, sementara aku sendiri merasa tidak punya cukup kekuatan untuk menolong.

Salah satu momen yang mengubahku adalah ketika kami melayani orang-orang di lapangan. Aku bertemu seseorang yang hidupnya sangat sederhana, tetapi ia bisa mengucap syukur dengan tulus. Ia bercerita tentang kesulitan yang dihadapi, namun di setiap cerita itu ada keyakinan bahwa Tuhan tetap baik. Aku pulang dengan hati tersentuh, karena aku sadar selama ini aku terlalu fokus pada kekuranganku, sampai lupa melihat kesetiaan Tuhan.

Sejak saat itu, aku mulai mengubah cara pandang. Pelayanan bukan tentang aku yang hebat, tapi tentang Tuhan yang bekerja melalui keterbatasanku. Aku belajar kembali berdoa sebelum melayani, bukan sekadar rutinitas, tetapi benar-benar minta Tuhan mengisi dan memimpin. Aku juga belajar memberi ruang untuk istirahat, karena aku tidak harus menyelamatkan semua orang sendirian.

Sekarang aku masih melayani, tetapi dengan hati yang berbeda. Aku belajar menikmati proses, belajar mendengar, belajar hadir. Yang paling aku syukuri adalah: Tuhan menguatkanku lewat pengalaman sederhana dan perjumpaan dengan orang-orang yang justru mengajariku iman yang murni.
TEXT,
                    ],
                ],
                ['key' => 'k4', 'email' => 'jake.sully@mail.com',       'kategori' => 5, 'judul' => 'Promo alat kesehatan ajaib',       'anonim' => 'no',  'tipe' => 'bebas',   'status' => 2, 'created' => $now->copy()->subDays(7),  'panduan' => ['kondisi_sebelum' => null, 'perjumpaan' => null, 'kehidupan_sesudah' => 'Isinya justru promosi produk “alat kesehatan ajaib” dan kode voucher, tidak ada unsur rohani']],
                ['key' => 'k5', 'email' => 'jessica.jane@mail.com',     'kategori' => 6, 'judul' => 'Investasi rohani cepat untung',    'anonim' => 'yes', 'tipe' => 'bebas',   'status' => 2, 'created' => $now->copy()->subDays(6),  'panduan' => ['kondisi_sebelum' => null, 'perjumpaan' => null, 'kehidupan_sesudah' => 'Mengajak transfer dana ke “investasi rohani pasti untung”, terkesan memaksa dan tidak jelas']],
                ['key' => 'k6', 'email' => 'johnny.orlando@mail.com',   'kategori' => 8, 'judul' => 'Curhatan acak tidak relevan',      'anonim' => 'no',  'tipe' => 'bebas',   'status' => 3, 'created' => $now->copy()->subDays(5),  'panduan' => ['kondisi_sebelum' => null, 'perjumpaan' => null, 'kehidupan_sesudah' => 'Tulisan acak tentang hobi musik dan kuliner, tidak terkait kesaksian rohani']],
                [
                    'key' => 'k7',
                    'email' => 'isabella.christy@mail.com',
                    'kategori' => 4,
                    'judul' => 'Pemulihan kesehatan oleh doa',
                    'anonim' => 'no',
                    'tipe' => 'panduan',
                    'status' => 1,
                    'created' => $now->copy()->subDays(4),
                    'panduan' => [
                        'kondisi_sebelum' => <<<TEXT
Aku ingin bersaksi tentang masa ketika kondisi tubuhku tidak baik-baik saja. Awalnya hanya sakit kepala biasa, tetapi lama-kelamaan menjadi lebih sering dan lebih berat. Ada hari-hari di mana aku sulit fokus bekerja dan mudah emosi karena rasa sakit itu datang tiba-tiba. Aku mencoba mengatasinya dengan istirahat, minum obat sesuai kebutuhan, dan menjaga pola makan, tetapi tetap saja ada fase di mana tubuhku terasa lemah. Ketika sakit berulang, pikiranku juga ikut lelah, karena aku mulai takut: "Jangan-jangan ini penyakit serius." Ketakutan itu membuatku makin tegang, dan tegang justru membuat badan makin tidak nyaman.

Di saat yang sama, aku juga merasa bersalah karena beberapa aktivitas pelayanan jadi terganggu. Aku ingin tetap aktif, tapi tubuhku tidak selalu mendukung. Aku mulai merasa tidak berguna dan minder. Aku melihat orang lain bisa melakukan banyak hal, sementara aku harus sering berhenti dan beristirahat. Aku juga sempat bertanya dalam hati, "Tuhan, kenapa ini terjadi sekarang?" Namun pertanyaan itu tidak selalu berani aku ucapkan. Aku hanya memendamnya dan mencoba terlihat kuat.

Satu hal yang paling berat adalah rasa tidak pasti. Karena sakitnya datang dan pergi, aku tidak bisa memprediksi kapan akan kambuh. Aku jadi mudah cemas saat ada jadwal penting. Bahkan ketika kondisi sedang baik, aku tetap khawatir sakit itu akan kembali. Di titik itu aku sadar, yang sakit bukan hanya tubuhku, tetapi juga pikiranku. Aku butuh pemulihan yang lebih dalam: pemulihan rasa aman dan damai di dalam Tuhan.
TEXT,
                        'perjumpaan' => <<<TEXT
Pada satu kesempatan, aku memberanikan diri untuk meminta didoakan oleh komunitas sel. Awalnya aku malu, karena aku merasa masalah ini kecil dibanding pergumulan orang lain. Tapi saat mereka mendoakan, aku merasakan ketulusan yang membuat hatiku hangat. Doanya tidak panjang, tetapi penuh iman. Mereka mengingatkanku bahwa Tuhan peduli dengan setiap bagian hidupku, termasuk kesehatan. Momen itu membuatku menangis, karena aku merasa tidak sendirian.

Setelah doa itu, aku tidak langsung sembuh total dalam satu hari, tetapi aku merasakan perubahan pada hatiku. Aku lebih tenang. Aku tidak lagi menanggung ketakutan itu sendirian. Aku mulai belajar menyerahkan kekhawatiran yang selama ini berputar di kepalaku. Setiap kali sakit kepala datang, aku berhenti sejenak, menarik napas, dan berdoa singkat. Aku juga mulai mencatat kapan sakit itu muncul, apa pemicunya, dan bagaimana reaksiku. Dari situ aku belajar lebih mengenal tubuhku dan menjaga ritme hidup.

Aku juga mengimbangi doa dengan langkah praktis yang bijak: menjaga tidur, mengurangi aktivitas yang terlalu memforsir, dan memeriksa kondisi ketika diperlukan. Namun yang paling penting, aku merasakan Tuhan meneguhkan bahwa aku tidak harus takut. Aku percaya Tuhan sanggup memulihkan, dan di tengah proses itu Tuhan juga memberi hikmat untuk menjalani kebiasaan yang lebih sehat. Perjumpaan itu mengubah aku dari orang yang panik menjadi orang yang lebih bersandar.
TEXT,
                        'kehidupan_sesudah' => <<<TEXT
Hari ini, kondisiku jauh lebih baik. Aku masih sesekali merasakan sakit kepala, tetapi intensitasnya jauh menurun dan aku tidak lagi dikuasai ketakutan seperti dulu. Aku belajar bahwa pemulihan itu bisa berbentuk proses, dan Tuhan tetap hadir di setiap langkah. Aku lebih disiplin mengatur tidur, lebih peka ketika tubuh butuh istirahat, dan lebih berani berkata tidak pada hal-hal yang membuatku terlalu lelah. Dulu aku merasa bersalah kalau berhenti, sekarang aku mengerti bahwa menjaga kesehatan juga bagian dari tanggung jawab.

Dampak paling besar ada pada hatiku. Aku merasa lebih damai. Aku tidak lagi menginterpretasikan sakit sebagai hukuman atau tanda Tuhan jauh. Aku justru melihat bahwa Tuhan memakai situasi ini untuk mengajar aku memperlambat langkah, mendengar tubuhku, dan lebih mengandalkan-Nya. Aku juga semakin bersyukur untuk hal-hal yang dulu aku anggap biasa: bisa bangun dengan badan segar, bisa bekerja dengan fokus, bisa hadir dalam pelayanan dengan sukacita.

Aku juga belajar untuk tidak menutup diri. Ketika aku merasa tidak enak badan, aku bisa cerita kepada teman terdekat dan minta dukungan doa. Komunitas menjadi berkat besar. Kesaksian ini bukan untuk mengatakan bahwa semua masalah kesehatan akan selesai instan, tetapi untuk menunjukkan bahwa Tuhan memberi kekuatan dan damai yang nyata. Ketika aku memilih bersandar pada Tuhan, aku mendapatkan keberanian untuk menjalani proses, dan aku percaya Tuhan memelihara hidupku.
TEXT,
                    ],
                ],
            ];

            foreach ($kesaksianDefs as $def) {
                $payload = [
                    'id_user' => $u($def['email']),
                    'id_kategori_kesaksian' => $def['kategori'],
                    'judul' => $def['judul'],
                    'anonim' => $def['anonim'],
                    'tipe_penulisan' => $def['tipe'],
                    'id_status_kesaksian' => $def['status'],
                    'created_at' => $def['created'],
                ];

                // Hanya tambahkan updated_at jika kolom ada (beberapa schema lama tidak punya)
                if (DB::getSchemaBuilder()->hasColumn('kesaksians', 'updated_at')) {
                    $payload['updated_at'] = $def['created'];
                }

                $id = DB::table('kesaksians')->insertGetId($payload);

                $kesaksianIds[$def['key']] = $id;

                DB::table('kesaksian_panduans')->updateOrInsert(
                    ['id_kesaksian' => $id],
                    [
                        'kondisi_sebelum' => $def['panduan']['kondisi_sebelum'] ?? null,
                        'perjumpaan' => $def['panduan']['perjumpaan'] ?? null,
                        'kehidupan_sesudah' => $def['panduan']['kehidupan_sesudah'] ?? null,
                    ]
                );
            }

            $k = fn (string $key) => $kesaksianIds[$key];

            // Laporan & komentar
            DB::table('review_kesaksians')->insert([
                // Reports untuk spam (k4)
                ['id_kesaksian' => $k('k4'), 'id_user' => $u('cindy.laurencia@mail.com'),  'laporan' => 'Konten berisi promosi produk dan voucher', 'komentar' => null, 'created_at' => $now->copy()->subDays(6), 'updated_at' => $now->copy()->subDays(6)],
                ['id_kesaksian' => $k('k4'), 'id_user' => $u('chavel.aiko@mail.com'),      'laporan' => 'Bahasa marketing, tidak sesuai forum kesaksian', 'komentar' => null, 'created_at' => $now->copy()->subDays(6), 'updated_at' => $now->copy()->subDays(6)],
                ['id_kesaksian' => $k('k4'), 'id_user' => $u('grace.kezia@mail.com'),      'laporan' => 'Spam iklan alat kesehatan', 'komentar' => null, 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(5)],
                ['id_kesaksian' => $k('k4'), 'id_user' => $u('jessica.jane@mail.com'),     'laporan' => 'Tidak ada unsur kesaksian, hanya promosi', 'komentar' => null, 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(5)],
                ['id_kesaksian' => $k('k4'), 'id_user' => $u('isabella.christy@mail.com'), 'laporan' => null, 'komentar' => 'Minta difilter, takut makin banyak promo seperti ini', 'created_at' => $now->copy()->subDays(4), 'updated_at' => $now->copy()->subDays(4)],

                // Reports untuk scam/hoax (k5)
                ['id_kesaksian' => $k('k5'), 'id_user' => $u('cindy.laurencia@mail.com'),  'laporan' => 'Ajakan transfer uang ke investasi tidak jelas', 'komentar' => null, 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(5)],
                ['id_kesaksian' => $k('k5'), 'id_user' => $u('chavel.aiko@mail.com'),      'laporan' => 'Indikasi penipuan, nada memaksa', 'komentar' => null, 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(5)],
                ['id_kesaksian' => $k('k5'), 'id_user' => $u('grace.kezia@mail.com'),      'laporan' => 'Tidak relevan, seperti skema cepat kaya', 'komentar' => null, 'created_at' => $now->copy()->subDays(4), 'updated_at' => $now->copy()->subDays(4)],
                ['id_kesaksian' => $k('k5'), 'id_user' => $u('johnny.orlando@mail.com'),   'laporan' => 'Informasi tidak transparan, berpotensi hoax', 'komentar' => null, 'created_at' => $now->copy()->subDays(4), 'updated_at' => $now->copy()->subDays(4)],
                ['id_kesaksian' => $k('k5'), 'id_user' => $u('jake.sully@mail.com'),       'laporan' => null, 'komentar' => 'Isi membingungkan, sebaiknya ditinjau admin', 'created_at' => $now->copy()->subDays(3), 'updated_at' => $now->copy()->subDays(3)],

                // Komentar biasa di yang dipublikasi
                ['id_kesaksian' => $k('k1'), 'id_user' => $u('jake.sully@mail.com'),       'laporan' => null, 'komentar' => 'Keren, tips jadwalnya membantu banget buat skripsi!', 'created_at' => $now->copy()->subDays(8), 'updated_at' => $now->copy()->subDays(8)],
                ['id_kesaksian' => $k('k2'), 'id_user' => $u('isabella.christy@mail.com'), 'laporan' => null, 'komentar' => 'Senang dengarnya, doa untuk keluargamu terus bertumbuh.', 'created_at' => $now->copy()->subDays(7), 'updated_at' => $now->copy()->subDays(7)],
                ['id_kesaksian' => $k('k3'), 'id_user' => $u('jessica.jane@mail.com'),     'laporan' => null, 'komentar' => 'Pelayanan jalanan memang membuka mata, semangat!', 'created_at' => $now->copy()->subDays(6), 'updated_at' => $now->copy()->subDays(6)],
                ['id_kesaksian' => $k('k7'), 'id_user' => $u('chavel.aiko@mail.com'),      'laporan' => null, 'komentar' => 'Syukur kondisi membaik, terima kasih sudah berbagi.', 'created_at' => $now->copy()->subDays(3), 'updated_at' => $now->copy()->subDays(3)],
            ]);

            // Likes (>= 8)
            DB::table('suka_kesaksians')->insertOrIgnore([
                ['id_user' => $u('chavel.aiko@mail.com'),    'id_kesaksian' => $k('k1'), 'created_at' => $now->copy()->subDays(7)],
                ['id_user' => $u('grace.kezia@mail.com'),    'id_kesaksian' => $k('k1'), 'created_at' => $now->copy()->subDays(7)],
                ['id_user' => $u('jake.sully@mail.com'),     'id_kesaksian' => $k('k2'), 'created_at' => $now->copy()->subDays(6)],
                ['id_user' => $u('jessica.jane@mail.com'),   'id_kesaksian' => $k('k2'), 'created_at' => $now->copy()->subDays(6)],
                ['id_user' => $u('johnny.orlando@mail.com'), 'id_kesaksian' => $k('k3'), 'created_at' => $now->copy()->subDays(5)],
                ['id_user' => $u('isabella.christy@mail.com'),'id_kesaksian' => $k('k3'), 'created_at' => $now->copy()->subDays(5)],
                ['id_user' => $u('cindy.laurencia@mail.com'),'id_kesaksian' => $k('k7'), 'created_at' => $now->copy()->subDays(2)],
                ['id_user' => $u('chavel.aiko@mail.com'),    'id_kesaksian' => $k('k7'), 'created_at' => $now->copy()->subDays(2)],
            ]);

            // Shares (>= 5)
            DB::table('bagi_kesaksians')->insertOrIgnore([
                ['id_user' => $u('cindy.laurencia@mail.com'),  'id_kesaksian' => $k('k1'), 'url' => 'https://log.ukkp/kesaksian/'.$k('k1'), 'tanggal_bagi' => $now->copy()->subDays(7)],
                ['id_user' => $u('grace.kezia@mail.com'),      'id_kesaksian' => $k('k2'), 'url' => 'https://log.ukkp/kesaksian/'.$k('k2'), 'tanggal_bagi' => $now->copy()->subDays(6)],
                ['id_user' => $u('jessica.jane@mail.com'),     'id_kesaksian' => $k('k3'), 'url' => 'https://log.ukkp/kesaksian/'.$k('k3'), 'tanggal_bagi' => $now->copy()->subDays(5)],
                ['id_user' => $u('johnny.orlando@mail.com'),   'id_kesaksian' => $k('k4'), 'url' => 'https://log.ukkp/kesaksian/'.$k('k4'), 'tanggal_bagi' => $now->copy()->subDays(5)],
                ['id_user' => $u('isabella.christy@mail.com'), 'id_kesaksian' => $k('k7'), 'url' => 'https://log.ukkp/kesaksian/'.$k('k7'), 'tanggal_bagi' => $now->copy()->subDays(2)],
            ]);
        });
    }
}
