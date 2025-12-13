<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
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
        // Query dasar - HANYA tampilkan khotbah yang sudah dipublish (status = 5)
        $query = Khotbah::with(['user', 'status', 'topiks', 'ayatReferensis'])
            ->whereHas('statusKhotbah', function($q) {
                $q->where('nama_status', 'Dipublish');
            });

        // Filter berdasarkan topik
        if ($request->has('topik')) {
            $query->whereHas('topiks', function($q) use ($request) {
                $q->where('id_topik_khotbah', $request->topik);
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
            'nama_pengkhotbah' => 'required|string|max:100',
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

            // Buat record khotbah
            $khotbah = new Khotbah();
            $khotbah->judul = $request->judul;
            $khotbah->nama_pengkhotbah = $request->nama_pengkhotbah;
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
    public function show(string $id)
    {
        //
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

    /**
     * Toggle like on khotbah
     */
    public function toggleLike(Khotbah $khotbah)
    {
        $user = Auth::user();
        $like = $user->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->first();

        if ($like) {
            $like->delete();
            $isLiked = false;
            $message = 'Khotbah dihapus dari suka';
        } else {
            $user->likeKhotbahs()->create([
                'id_khotbah' => $khotbah->id_khotbah,
            ]);
            $isLiked = true;
            $message = 'Khotbah ditambahkan ke suka';
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_liked' => $isLiked,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Toggle bookmark on khotbah
     */
    public function toggleBookmark(Khotbah $khotbah)
    {
        $user = Auth::user();
        $bookmark = $user->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->first();

        if ($bookmark) {
            $bookmark->delete();
            $isBookmarked = false;
            $message = 'Khotbah dihapus dari simpanan';
        } else {
            $user->bookmarkKhotbahs()->create([
                'id_khotbah' => $khotbah->id_khotbah,
            ]);
            $isBookmarked = true;
            $message = 'Khotbah disimpan';
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_bookmarked' => $isBookmarked,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Mark khotbah as done
     */
    public function markAsDone(Khotbah $khotbah)
    {
        $user = Auth::user();
        // Ambil sesi membaca terbaru yang belum selesai
        $openSession = $user->doneKhotbahs()
            ->where('id_khotbah', $khotbah->id_khotbah)
            ->whereNull('selesai')
            ->latest('mulai')
            ->first();

        if ($openSession) {
            // Tutup sesi dengan waktu selesai & durasi
            $openSession->selesai = now();
            if ($openSession->mulai) {
                $openSession->durasi = max(1, $openSession->mulai->diffInMinutes($openSession->selesai));
            }
            $openSession->save();
            $isDone = true;
            
            // Format pesan dengan 3 kondisi: lebih cepat, pas, lebih lama
            if (!empty($khotbah->estimasi)) {
                $durasi = $openSession->durasi;
                $estimasi = $khotbah->estimasi;
                
                if ($durasi < $estimasi) {
                    // Lebih cepat
                    $selisih = $estimasi - $durasi;
                    $message = "Kamu menyelesaikan bacaan ini dalam {$durasi} menit ✨ Itu {$selisih} menit lebih cepat dari estimasi. Ambil waktu sejenak untuk merenungkan pesannya ya 💭";
                } elseif ($durasi == $estimasi) {
                    // Pas
                    $message = "Kamu menyelesaikan bacaan ini dalam {$durasi} menit 🙌 Pas banget sama estimasi. Kiranya pesannya menguatkanmu 💛";
                } else {
                    // Lebih lama
                    $selisih = $durasi - $estimasi;
                    $message = "Kamu menyelesaikan bacaan ini dalam {$durasi} menit 🌿 Lebih lama {$selisih} menit dari estimasi. Terima kasih sudah meluangkan waktu untuk menyelami firman 💭";
                }
            } else {
                $message = "Khotbah ditandai selesai. Durasi membaca: {$openSession->durasi} menit.";
            }
        } else {
            // Jika sudah pernah selesai, toggle untuk menghapus session terakhir selesai
            $lastFinished = $user->doneKhotbahs()
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->whereNotNull('selesai')
                ->latest('selesai')
                ->first();

            if ($lastFinished) {
                $lastFinished->delete();
                $isDone = false;
                $message = 'Status selesai dibatalkan';
            } else {
                // Tidak ada sesi terbuka maupun selesai -> buat sesi baru & langsung tutup (quick mark)
                $new = $user->doneKhotbahs()->create([
                    'id_khotbah' => $khotbah->id_khotbah,
                    'mulai' => now(),
                    'selesai' => now(),
                    'durasi' => 1,
                ]);
                $isDone = true;
                $message = 'Khotbah ditandai selesai.';
            }
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_done' => $isDone,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Stage 1: Start STT + Cleaning (no summary yet)
     */
    public function startProcessing($id)
    {
        $khotbah = Khotbah::findOrFail($id);

        // Check if already processing
        if (in_array($khotbah->processing_status, ['running-stt', 'running-clean', 'running-summary'])) {
            return response()->json([
                'success' => false,
                'message' => 'Khotbah sedang diproses'
            ], 409);
        }

        // Dispatch job for STT + Cleaning only
        \App\Jobs\ProcessKhotbahJob::dispatch($khotbah->id_khotbah);

        return response()->json([
            'success' => true,
            'message' => 'Proses STT + Cleaning dimulai. Tunggu hingga status "cleaned".'
        ]);
    }

    /**
     * Stage 2: Start Summarization (after cleaning is done)
     */
    public function startSummarization($id)
    {
        $khotbah = Khotbah::findOrFail($id);

        // Check if cleaning is done
        if ($khotbah->processing_status !== 'cleaned') {
            return response()->json([
                'success' => false,
                'message' => 'Transkrip belum dibersihkan. Lakukan proses cleaning terlebih dahulu.'
            ], 400);
        }

        // Dispatch summarization job
        \App\Jobs\SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);

        return response()->json([
            'success' => true,
            'message' => 'Proses ringkasan dimulai.'
        ]);
    }
}
