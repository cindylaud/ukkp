<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\Pengkhotbah;
use App\Models\TopikKhotbah;
use App\Models\AyatReferensi;
use App\Models\StatusKhotbah;
use App\Models\DoneKhotbah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KhotbahController extends Controller
{
    /**
     * Get list of all topics
     */
    public function getTopics()
    {
        $topics = TopikKhotbah::all();
        return response()->json([
            'status' => 'success',
            'data' => $topics
        ]);
    }

    /**
     * Get list of all pengkhotbahs untuk dropdown form
     * Digunakan di form create/edit khotbah
     */
    public function getPengkhotbahs()
    {
        $pengkhotbahs = Pengkhotbah::orderBy('nama_pengkhotbah')->get();
        return response()->json([
            'status' => 'success',
            'data' => $pengkhotbahs
        ]);
    }

    /**
     * Create a new topic
     */
    public function createTopic(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_topik' => 'required|string|max:100|unique:topik_khotbahs,nama_topik'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $topic = TopikKhotbah::create([
            'nama_topik' => $request->nama_topik
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Topik berhasil dibuat',
            'data' => $topic
        ], 201);
    }

    /**
     * Update an existing topic
     */
    public function updateTopic(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_topik' => 'required|string|max:100|unique:topik_khotbahs,nama_topik,' . $id . ',id_topik_khotbah'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $topic = TopikKhotbah::findOrFail($id);
            $topic->update([
                'nama_topik' => $request->nama_topik
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Topik berhasil diperbarui',
                'data' => $topic
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Topik tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Delete a topic
     */
    public function deleteTopic(string $id)
    {
        try {
            $topic = TopikKhotbah::findOrFail($id);

            // Cek apakah topik masih digunakan
            if ($topic->khotbahs()->count() > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Topik masih digunakan di beberapa khotbah'
                ], 422);
            }

            $topic->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Topik berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Topik tidak ditemukan'
            ], 404);
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Query dasar - HANYA tampilkan khotbah yang sudah dipublikasi (status = 5)
        $query = Khotbah::with(['user', 'status', 'topiks', 'ayatReferensis'])
            ->whereHas('statusKhotbah', function ($q) {
                $q->where('nama_status', 'Dipublikasi');
            });

        // Filter berdasarkan topik
        if ($request->filled('topik')) {
            $query->whereHas('topiks', function ($q) use ($request) {
                $q->where('topik_khotbahs.id_topik_khotbah', $request->topik);
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter berdasarkan nama pengkhotbah
        if ($request->has('pengkhotbah')) {
            $query->where('nama_pengkhotbah', 'like', '%' . $request->pengkhotbah . '%');
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'tanggal_upload');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $khotbahs = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $khotbahs,
            'message' => 'Daftar khotbah berhasil diambil'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:200',
            'id_pengkhotbah' => 'required|exists:pengkhotbahs,id_pengkhotbah',
            'audio_file' => 'required|file|mimes:mp3,wav|max:51200', // max 50MB
            'tanggal' => 'required|date',
            'topik_khotbah' => 'required|array',
            'topik_khotbah.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'required|array',
            'ayat_referensi.*.kitab' => 'required|string',
            'ayat_referensi.*.pasal' => 'required|string',
            'ayat_referensi.*.ayat' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Upload audio file
            $audioPath = $request->file('audio_file')->store('khotbah/audio');

            // Get pengkhotbah untuk ambil nama_pengkhotbah (fallback)
            $pengkhotbah = Pengkhotbah::findOrFail($request->id_pengkhotbah);

            // Buat record khotbah
            $khotbah = new Khotbah();
            $khotbah->judul = $request->judul;
            $khotbah->id_pengkhotbah = $request->id_pengkhotbah;
            // Set nama_pengkhotbah untuk backward compatibility/fallback
            $khotbah->nama_pengkhotbah = $pengkhotbah->nama_pengkhotbah;
            $khotbah->audio_file = $audioPath;
            $khotbah->tanggal = $request->tanggal;
            $khotbah->id_user = Auth::id();
            $khotbah->id_status_khotbah = \App\Models\StatusKhotbah::DRAFT;
            $khotbah->save();

            // Simpan topik khotbah
            $khotbah->topiks()->attach($request->topik_khotbah);

            // Simpan ayat referensi
            foreach ($request->ayat_referensi as $ayat) {
                $ayatRef = AyatReferensi::firstOrCreate([
                    'kitab' => $ayat['kitab'],
                    'pasal' => $ayat['pasal'],
                    'ayat' => $ayat['ayat']
                ]);
                $khotbah->ayatReferensis()->attach($ayatRef->id_ayat_referensi);
            }

            // Proses Speech-to-Text (akan diimplementasikan)
            $this->prosesTranskrip($khotbah);

            return response()->json([
                'status' => 'success',
                'message' => 'Khotbah berhasil diunggah dan sedang diproses',
                'data' => $khotbah
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Method untuk memproses transkrip (akan diimplementasikan dengan service Speech-to-Text)
    private function prosesTranskrip(Khotbah $khotbah)
    {
        // TODO: Implementasi Speech-to-Text
        // Untuk sementara hanya update status
        $khotbah->transkrip_awal = "Transkrip akan diproses...";
        $khotbah->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(Khotbah $khotbah)
    {
        if (Auth::check()) {
            $userId = Auth::user()->id_user;

            // Kalau belum ada sesi baca yang masih terbuka untuk khotbah ini, buat "mulai"
            $open = DoneKhotbah::where('id_user', $userId)
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->whereNull('selesai')
                ->orderByDesc('mulai')
                ->first();

            if (!$open) {
                DoneKhotbah::create([
                    'id_user' => $userId,
                    'id_khotbah' => $khotbah->id_khotbah,
                    'mulai' => now(),
                    'selesai' => null,
                    'durasi' => null,
                ]);
            }
        }

        // Sistem komentar hanya untuk kesaksian, bukan khotbah
        $comments = [];

        return view('jemaat.khotbah.show', compact('khotbah', 'comments'));
    }

    /**
     * Get summary status and content for polling
     */
    public function getSummaryStatus(string $id)
    {
        try {
            $khotbah = Khotbah::findOrFail($id);

            $summary = $khotbah->ringkasan_awal ?? '';
            $hasSummary = !empty($summary);

            // Logika sederhana: jika ada ringkasan = done, jika tidak = processing
            $status = $hasSummary ? 'done' : 'processing';
            $message = $hasSummary ? 'Ringkasan selesai' : 'Sedang merangkum...';

            return response()->json([
                'status' => 'success',
                'data' => [
                    'summary_status' => $status,
                    'summary' => $summary,
                    'message' => $message,
                    'has_summary' => $hasSummary
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Khotbah tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // Removed legacy processing status endpoint (no progress tracking)

    /**
     * Get current interaction state for authenticated user
     */
    /**
     * Get interaction state untuk khotbah
     * 
     * PENTING: finished status berdasarkan record TERBARU dengan selesai NOT NULL
     */
    public function getInteractionState(Khotbah $khotbah)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }

            // Ambil record TERBARU untuk menentukan status finished
            $latestDoneRecord = $user->doneKhotbahs()
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->orderByDesc('mulai')
                ->first();

            $isFinished = $latestDoneRecord && $latestDoneRecord->selesai !== null;
            $duration = $isFinished ? $latestDoneRecord->durasi : null;

            $state = [
                'liked' => $user->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists(),
                'saved' => $user->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists(),
                'finished' => $isFinished,
                'duration' => $duration
            ];

            return response()->json([
                'success' => true,
                'state' => $state
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle like on khotbah
     */
    public function toggleLike(Khotbah $khotbah)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }

            // Cek status saat ini
            $existingLike = $user->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->first();

            if ($existingLike) {
                // AKSI: UNLIKE (Hapus dari suka)
                $existingLike->delete();
                $action = 'unliked';
                $isLiked = false;
                $message = "Khotbah dihapus dari Suka";
            } else {
                // AKSI: LIKE (Tambah ke suka)
                $user->likeKhotbahs()->create([
                    'id_khotbah' => $khotbah->id_khotbah,
                ]);
                $action = 'liked';
                $isLiked = true;
                $message = "Khotbah ditambahkan ke Suka ❤️";
            }

            // Get updated state
            $state = [
                'liked' => $isLiked,
                'saved' => $user->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists(),
                'finished' => $user->doneKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->whereNotNull('selesai')->exists()
            ];

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'state' => $state,
                    'message' => $message
                ], 200);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses aksi suka: ' . $e->getMessage()
                ], 500);
            }
            return back()->withErrors(['error' => 'Gagal memproses aksi suka']);
        }
    }

    /**
     * Toggle bookmark on khotbah
     */
    public function toggleBookmark(Khotbah $khotbah)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }

            // Cek status saat ini
            $existingBookmark = $user->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->first();

            if ($existingBookmark) {
                // AKSI: UNSAVE (Hapus dari simpanan)
                $existingBookmark->delete();
                $action = 'removed';
                $isBookmarked = false;
                $message = "Khotbah batal disimpan";
            } else {
                // AKSI: SAVE (Tambah ke simpanan)
                $user->bookmarkKhotbahs()->create([
                    'id_khotbah' => $khotbah->id_khotbah,
                ]);
                $action = 'added';
                $isBookmarked = true;
                $message = "Khotbah disimpan 📌";
            }

            // Get updated state
            $state = [
                'liked' => $user->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists(),
                'saved' => $isBookmarked,
                'finished' => $user->doneKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->whereNotNull('selesai')->exists()
            ];

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'state' => $state,
                    'message' => $message
                ], 200);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses aksi simpan: ' . $e->getMessage()
                ], 500);
            }
            return back()->withErrors(['error' => 'Gagal memproses aksi simpan']);
        }
    }

    /**
     * Mark khotbah as done (Toggle behavior)
     * 
     * DEFINISI STATUS SELESAI: Berdasarkan record TERBARU di selesai_khotbahs
     * dengan selesai NOT NULL. Jika dibatalkan, record terbaru dihapus.
     */
    public function markAsDone(Khotbah $khotbah)
    {
        try {
            // Initialize default values to prevent undefined variable errors
            $message = 'Berhasil memproses aksi selesai';
            $isDone = false;
            $durasi = null;
            $compareType = null;

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }

            $estimasi = $khotbah->estimasi;

            // Ambil record TERBARU untuk menentukan status finished saat ini
            $latestRecord = $user->doneKhotbahs()
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->orderByDesc('mulai')
                ->first();

            $isCurrentlyFinished = $latestRecord && $latestRecord->selesai !== null;

            if ($isCurrentlyFinished) {
                // AKSI: BATALKAN STATUS SELESAI
                // Hapus record terbaru agar tidak terhitung di daftar "Sudah Dibaca"
                $latestRecord->delete();

                $isDone = false;
                $durasi = null;
                $compareType = 'cancel';
                $message = "Tanda selesai dibatalkan";

            } else {
                /// AKSI: TANDAI SELESAI (update sesi open yang sudah dimulai saat klik "Baca Khotbah")
                $open = $user->doneKhotbahs()
                    ->where('id_khotbah', $khotbah->id_khotbah)
                    ->whereNull('selesai')
                    ->orderByDesc('mulai')
                    ->first();

                if (!$open) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak ada sesi membaca yang aktif. Silakan kunjungi halaman khotbah terlebih dahulu.'
                    ], 400);
                }

                $selesai = now();
                
                // Hitung durasi dalam detik, lalu konversi ke menit dan bulatkan
                $durasiDetik = \Carbon\Carbon::parse($open->mulai)->diffInSeconds($selesai);
                $durasi = max(1, round($durasiDetik / 60));

                $open->selesai = $selesai;
                $open->durasi = $durasi;
                $open->save();

                $isDone = true;

                // Hitung perbandingan dengan estimasi
                if ($estimasi && $estimasi > 0) {
                    $selisih = abs($durasi - $estimasi);
                    
                    if ($durasi < $estimasi) {
                        $compareType = 'under';
                        $message = "Kamu lebih cepat {$selisih} menit dari estimasi";
                    } elseif ($durasi == $estimasi) {
                        $compareType = 'on_time';
                        $message = "Kamu membaca tepat waktu ({$durasi} menit)";
                    } else {
                        $compareType = 'over';
                        $message = "Kamu lebih lama {$selisih} menit dari estimasi";
                    }
                } else {
                    $compareType = 'no_estimate';
                    $message = "Khotbah selesai dibaca dalam {$durasi} menit";
                }

            }

            // Get updated state (gunakan helper untuk konsistensi)
            $state = [
                'liked' => $user->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists(),
                'saved' => $user->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists(),
                'finished' => $isDone,
                'duration' => $durasi
            ];

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'state' => $state,
                    'meta' => [
                        'duration' => $durasi,
                        'estimasi' => $estimasi,
                        'compare' => $compareType
                    ]
                ], 200);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses aksi selesai: ' . $e->getMessage()
                ], 500);
            }
            return back()->withErrors(['error' => 'Gagal memproses aksi selesai']);
        }
    }

    // Removed staged processing starter; jobs are dispatched from upload flow

    // Removed staged summarization; summarization is chained in jobs

    /**
     * Generate shareable link for khotbah
     */
    public function generateShareLink(Khotbah $khotbah)
    {
        try {
            // Generate URL publik (sudah public accessible di route)
            $shareUrl = url('/khotbah/' . $khotbah->id_khotbah);

            // Track share (optional)
            if (Auth::check()) {
                Auth::user()->bagiKhotbahs()->firstOrCreate([
                    'id_khotbah' => $khotbah->id_khotbah,
                ], [
                    'tanggal_bagi' => now(),
                    'url' => $shareUrl,
                ]);
            }

            // Generate share links untuk platform
            $whatsappUrl = 'https://wa.me/?text=' . urlencode("Baca khotbah: {$khotbah->judul}\n{$shareUrl}");
            $telegramUrl = 'https://t.me/share/url?url=' . urlencode($shareUrl) . '&text=' . urlencode($khotbah->judul);

            return response()->json([
                'success' => true,
                'data' => [
                    'share_url' => $shareUrl,
                    'whatsapp_url' => $whatsappUrl,
                    'telegram_url' => $telegramUrl,
                    'title' => $khotbah->judul,
                ],
                'message' => 'Link berhasil dibuat'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat link: ' . $e->getMessage()
            ], 500);
        }
    }
}
