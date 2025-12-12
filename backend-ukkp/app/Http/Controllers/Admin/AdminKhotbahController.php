<?php

namespace App\Http\Controllers\Admin;
use App\Jobs\ProcessKhotbahJob;
use Illuminate\Support\Facades\Http;
use Google\Cloud\Storage\StorageClient;
use App\Services\GoogleSTTService;
use App\Jobs\SummarizeKhotbahJob;
use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\RiwayatValidasi;
use App\Models\StatusKhotbah;
use App\Models\TopikKhotbah;
use App\Models\AyatReferensi;
use App\Helpers\KitabHelper;
use App\Helpers\GCSHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;


class AdminKhotbahController extends Controller
{
    /**
     * Display a listing of the resource.
     * With filters: keyword, status, topik, date range
     */
    public function index(Request $request)
    {
        // Eager load relationships + count to prevent N+1 queries
        $query = Khotbah::with(['topiks', 'statusKhotbah'])
            ->withCount('topiks');

        // Filter by keyword (judul, pengkhotbah, ayat)
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('nama_pengkhotbah', 'like', "%{$keyword}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->whereHas('statusKhotbah', function ($q) use ($request) {
                $q->where('nama_status', $request->status);
            });
        }

        // Filter by topik
        if ($request->filled('topik')) {
            $query->whereHas('topiks', function ($q) use ($request) {
                $q->where('nama_topik', $request->topik);
            });
        }

        // Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('tanggal_khotbah', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('tanggal_khotbah', '<=', $request->to);
        }

        $khotbahs = $query->orderByDesc('created_at')->paginate(15);
        $statuses = StatusKhotbah::all();
        $topiks = TopikKhotbah::orderBy('nama_topik')->get();

        return view('admin.khotbah.index', compact('khotbahs', 'statuses', 'topiks'));
    }

    /**
     * Step 1: Show form to upload audio + metadata
     */
    public function create()
    {
        // Ambil semua topik khotbah
        $topiks = TopikKhotbah::orderBy('nama_topik')->get();

        // Ambil daftar kitab yang pernah digunakan
        $kitabsFromDb = \App\Models\AyatReferensi::select('kitab')
            ->distinct()
            ->pluck('kitab');

        // Urutkan kitab berdasarkan urutan resmi Alkitab
        $kitabs = KitabHelper::getOrderedKitabs($kitabsFromDb);

        return view('admin.khotbah.create', compact('topiks', 'kitabs'));
    }


    /**
     * API: Get pasal list by kitab
     */
    public function getPasal($kitab)
    {
        $pasals = \App\Models\AyatReferensi::where('kitab', $kitab)
            ->select('pasal')
            ->distinct()
            ->orderByRaw('CAST(pasal AS UNSIGNED)')
            ->pluck('pasal');

        return response()->json($pasals);
    }

    /**
     * API: Get ayat list by kitab and pasal
     */
    public function getAyat($kitab, $pasal)
    {
        $ayats = \App\Models\AyatReferensi::where('kitab', $kitab)
            ->where('pasal', $pasal)
            ->select('ayat', 'id_ayat_referensi', 'firman')
            ->get()
            ->sortBy(function ($item) {
                // Extract first number from ayat (handles "16", "16-17", "16a", etc)
                preg_match('/^(\d+)/', $item->ayat, $matches);
                return isset($matches[1]) ? (int) $matches[1] : 0;
            })
            ->values(); // Reset array keys after sorting

        return response()->json($ayats);
    }

    /**
     * Step 2: Process uploaded audio + metadata
     * Store khotbah, trigger STT & TextRank processing
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'nama_pengkhotbah' => 'required|string|max:100',
            'tanggal_khotbah' => 'required|date',
            'audio_file' => [
                'required',
                'file',
                'max:51200',  // 50 MB
                new \App\Rules\AudioFileRule(),  // FIXED: Custom validator untuk fleksibilitas MIME type
            ],
            'topik' => 'nullable|array',
            'topik.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*.id_ayat' => 'nullable|exists:ayat_referensis,id_ayat_referensi',
        ]);

        try {

            // === 1. SIMPAN AUDIO LOKAL ===
            $localPath = $request->file('audio_file')->store('khotbah', 'public');
            $localFullPath = storage_path('app/public/' . $localPath);

            // === 2. SET PATH CREDENTIALS ===
            $keyFilePath = base_path('storage/app/google/ukkp-gcs.json');

            putenv("GOOGLE_APPLICATION_CREDENTIALS={$keyFilePath}");

            if (!file_exists($keyFilePath)) {
                throw new \Exception("GCS credentials not found at: {$keyFilePath}");
            }

            $projectId = env('GOOGLE_PROJECT_ID', 'peaceful-bruin-479114-h0');
            $bucketName = env('GOOGLE_BUCKET', 'ukkp-audio');

            // === 3. INISIALISASI GCS CLIENT ===
            $gcs = new StorageClient([
                'keyFilePath' => $keyFilePath,
                'projectId' => $projectId,
            ]);

            $bucket = $gcs->bucket($bucketName);

            // === 4. UPLOAD FILE WITH ORIGINAL NAME ===
            $originalName = $request->file('audio_file')->getClientOriginalName();
            $gcsObjectName = 'audio/' . $originalName;

            $bucket->upload(
                fopen($localFullPath, 'r'),
                [
                    'name' => $gcsObjectName,
                    'metadata' => [
                        'contentType' => $request->file('audio_file')->getMimeType(),
                    ]
                ]
            );

            // === 5. SIMPAN DB ===
            $statusDiproses = StatusKhotbah::firstOrCreate(
                ['nama_status' => 'Diproses'],
                ['deskripsi' => 'Sedang diproses (STT & Ringkasan)']
            );

            $fullGcsUri = "gs://{$bucketName}/{$gcsObjectName}";

            $khotbah = Khotbah::create([
                'judul' => $validated['judul'],
                'nama_pengkhotbah' => $validated['nama_pengkhotbah'],
                'tanggal_khotbah' => $validated['tanggal_khotbah'],
                'audio_file' => $fullGcsUri,
                'transkrip_awal' => null,
                'ringkasan_awal' => null,
                'id_status_khotbah' => $statusDiproses->id_status_khotbah,
            ]);

            if (!empty($validated['topik'])) {
                $khotbah->topiks()->sync($validated['topik']);
            }

            if (!empty($validated['ayat_referensi'])) {
                $khotbah->ayatReferensis()->sync(
                    collect($validated['ayat_referensi'])
                        ->pluck('id_ayat')
                        ->filter()
                        ->toArray()
                );
            }

            // === 6. DISPATCH JOB OTOMATIS ===
            ProcessKhotbahJob::dispatch($khotbah->id_khotbah)->onQueue('default');

            // Redirect ke halaman process untuk monitoring progress
            return redirect()
                ->route('admin.khotbah.process', $khotbah->id_khotbah)
                ->with('success', 'Audio berhasil diunggah. Sistem sedang memulai proses transkripsi.');

        } catch (\Throwable $e) {
            \Log::error('STORE KHOTBAH ERROR: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat upload/proses audio: ' . $e->getMessage());
        }
    }


    public function process(Khotbah $khotbah)
    {
        $topiks = TopikKhotbah::orderBy('nama_topik')->get();

        $kitabsFromDb = \App\Models\AyatReferensi::select('kitab')->distinct()->pluck('kitab');
        $kitabs = KitabHelper::getOrderedKitabs($kitabsFromDb);

        // Generate signed URL for audio (same approach as show)
        $audioUrl = null;
        try {
            if (!empty($khotbah->audio_file)) {
                if (str_starts_with($khotbah->audio_file, 'gs://')) {
                    $keyFilePath = base_path('storage/app/google/ukkp-gcs.json');
                    putenv("GOOGLE_APPLICATION_CREDENTIALS={$keyFilePath}");

                    $gcs = new StorageClient([
                        'keyFilePath' => $keyFilePath,
                        'projectId' => env('GOOGLE_PROJECT_ID'),
                    ]);

                    $gs = substr($khotbah->audio_file, 5);
                    [$bucketName, $objectName] = explode('/', $gs, 2);
                    $bucket = $gcs->bucket($bucketName);
                    $object = $bucket->object($objectName);
                    $audioUrl = $object->signedUrl(now()->addHour(), ['version' => 'v4']);
                } else {
                    $audioUrl = asset('storage/' . ltrim($khotbah->audio_file, '/'));
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('GCS signed URL (process) error: ' . $e->getMessage());
            $audioUrl = null;
        }

        return view('admin.khotbah.process', compact('khotbah', 'topiks', 'kitabs', 'audioUrl'));
    }

    /**
     * Manual re-summarize using current transkrip_awal + Vertex AI summarization service.
     */
   
    /**
     * Endpoint untuk polling progress STT & ringkasan
     * Simplified: hanya cek apakah transkrip/ringkasan sudah ada
     */
    public function progress($id)
    {
        $khotbah = Khotbah::select('id_khotbah', 'transkrip_awal', 'ringkasan_awal')
            ->findOrFail($id);

        return response()->json([
            'has_text' => !empty($khotbah->transkrip_awal),
            'has_sum' => !empty($khotbah->ringkasan_awal),
            'transkrip_awal' => $khotbah->transkrip_awal,
            'ringkasan_awal' => $khotbah->ringkasan_awal,
        ]);
    }
    /**
     * Step 4: Save admin edits & send to gembala for validation
     */
    public function sendToGembala(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'transkrip_awal' => 'nullable|string',
            'ringkasan_awal' => 'nullable|string',
            'topik' => 'nullable|array',
            'topik.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi'
        ]);

        // Prepare update array
        $updateData = [];

        // Update transkrip & ringkasan awal hanya jika dikirim dan tidak kosong
        if (!empty($validated['transkrip_awal'])) {
            $updateData['transkrip_awal'] = $validated['transkrip_awal'];
        }
        if (!empty($validated['ringkasan_awal'])) {
            $updateData['ringkasan_awal'] = $validated['ringkasan_awal'];
        }

        // Update status -> Edit Admin (siap divalidasi gembala)
        $updateData['id_status_khotbah'] = StatusKhotbah::EDIT_ADMIN;

        $khotbah->update($updateData);

        // Update topiks
        if (isset($validated['topik'])) {
            $khotbah->topiks()->sync($validated['topik']);
        }

        // Update ayat referensi
        if (isset($validated['ayat_referensi'])) {
            $khotbah->ayatReferensis()->sync($validated['ayat_referensi']);
        }

        // Return JSON response for AJAX requests, redirect for regular requests
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Khotbah berhasil dikirim ke gembala untuk validasi.',
                'redirect' => route('admin.khotbah.index')
            ]);
        }

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil dikirim ke gembala untuk validasi.');
    }

    /**
     * Show khotbah detail with revisi from gembala (if any)
     */
    public function show(Khotbah $khotbah)
    {
        $khotbah->load(['topiks', 'statusKhotbah', 'ayatReferensis']);

        // Get latest riwayat validasi from gembala
        $latestValidasi = RiwayatValidasi::where('id_khotbah', $khotbah->id_khotbah)
            ->with('user')
            ->orderByDesc('tanggal_validasi')
            ->first();

        // Generate playable audio URL (signed URL for GCS)
        $audioUrl = null;
        try {
            if (!empty($khotbah->audio_file)) {
                if (str_starts_with($khotbah->audio_file, 'gs://')) {
                    $keyFilePath = base_path('storage/app/google/ukkp-gcs.json');
                    putenv("GOOGLE_APPLICATION_CREDENTIALS={$keyFilePath}");

                    $gcs = new StorageClient([
                        'keyFilePath' => $keyFilePath,
                        'projectId' => env('GOOGLE_PROJECT_ID'),
                    ]);


                    // Parse gs://bucket/object
                    $gs = substr($khotbah->audio_file, 5); // remove 'gs://'
                    [$bucketName, $objectName] = explode('/', $gs, 2);
                    $bucket = $gcs->bucket($bucketName);
                    $object = $bucket->object($objectName);
                    // Signed URL for 1 hour
                    $audioUrl = $object->signedUrl(now()->addHour(), [
                        'version' => 'v4',
                    ]);
                } else {
                    // Fallback: local storage path
                    $audioUrl = asset('storage/' . ltrim($khotbah->audio_file, '/'));
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('GCS signed URL error: ' . $e->getMessage());
            $audioUrl = null;
        }
        return view('admin.khotbah.show', compact('khotbah', 'latestValidasi', 'audioUrl'));
    }

    /**
     * Accept gembala revision and calculate estimasi durasi
     * 
     * Menghitung estimasi waktu baca otomatis berdasarkan:
     * - Jumlah kata dari transkrip + ringkasan
     * - Rata-rata kecepatan baca: 175 kata/menit (standar reading speed)
     * 
     * Formula: estimasi (menit) = ceil(total_kata / 175)
     * Contoh: 2000 kata → ceil(2000/175) = 12 menit
     */
    public function acceptRevision(Request $request, Khotbah $khotbah)
    {
        if ($khotbah->id_status_khotbah !== StatusKhotbah::REVISI_GEMBALA) {
            return back()->with('error', 'Khotbah belum divalidasi gembala.');
        }

        // Gunakan transkrip_final & ringkasan_final dari gembala (jika ada)
        // Fallback ke versi awal jika final belum tersedia
        $transkrip = $khotbah->transkrip_final ?: $khotbah->transkrip_awal;
        $ringkasan = $khotbah->ringkasan_final ?: $khotbah->ringkasan_awal;

        // Hitung total jumlah kata (gabungan transkrip + ringkasan)
        // strip_tags() untuk membersihkan HTML jika ada
        $wordCount = str_word_count(strip_tags($transkrip . ' ' . $ringkasan));

        // Rata-rata kecepatan baca orang dewasa: 175 kata per menit
        // Sumber: National Center for Education Statistics (NCES)
        $averageReadingSpeed = 175;
        $estimasiMenit = ceil($wordCount / $averageReadingSpeed);

        // Simpan estimasi dan tandai siap publish
        $khotbah->update([
            'estimasi' => $estimasiMenit,
            'id_status_khotbah' => StatusKhotbah::SIAP_PUBLISH,
        ]);

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', "Revisi diterima. Estimasi durasi: {$estimasiMenit} menit (berdasarkan {$wordCount} kata).");
    }

    /**
     * Publish the sermon (final step)
     */
    public function publish(Request $request, Khotbah $khotbah)
    {
        // Hanya publikasi jika sudah siap publish
        if ($khotbah->id_status_khotbah !== StatusKhotbah::SIAP_PUBLISH) {
            return back()->with('error', 'Khotbah harus disetujui/diterima admin terlebih dahulu.');
        }

        // Change status to "Dipublish"
        $khotbah->update(['id_status_khotbah' => StatusKhotbah::DIPUBLISH]);

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil dipublikasikan dan dapat dibaca oleh jemaat.');
    }

    public function edit(Khotbah $khotbah)
    {
        $khotbah->load(['statusKhotbah', 'ayatReferensis', 'topiks']);
        $topiks = TopikKhotbah::orderBy('nama_topik')->get();
        $kitabsFromDb = \App\Models\AyatReferensi::select('kitab')->distinct()->pluck('kitab');
        $kitabs = KitabHelper::getOrderedKitabs($kitabsFromDb);

        // Generate playable audio URL (reuse logic from show)
        $audioUrl = null;
        try {
            if (!empty($khotbah->audio_file)) {
                if (str_starts_with($khotbah->audio_file, 'gs://')) {
                    $keyFilePath = base_path('storage/app/google/ukkp-gcs.json');
                    putenv("GOOGLE_APPLICATION_CREDENTIALS={$keyFilePath}");

                    $gcs = new StorageClient([
                        'keyFilePath' => $keyFilePath,
                        'projectId' => env('GOOGLE_PROJECT_ID'),
                    ]);

                    $gs = substr($khotbah->audio_file, 5);
                    [$bucketName, $objectName] = explode('/', $gs, 2);
                    $bucket = $gcs->bucket($bucketName);
                    $object = $bucket->object($objectName);
                    $audioUrl = $object->signedUrl(now()->addHour(), ['version' => 'v4']);
                } else {
                    $audioUrl = asset('storage/' . ltrim($khotbah->audio_file, '/'));
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('GCS signed URL error (edit): ' . $e->getMessage());
            $audioUrl = null;
        }

        return view('admin.khotbah.edit', compact('khotbah', 'topiks', 'kitabs', 'audioUrl'));
    }

    /**
     * Update the sermon metadata (judul, pengkhotbah, tanggal, topik, ayat_referensi)
     */
    public function update(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'nama_pengkhotbah' => 'required|string|max:100',
            'tanggal_khotbah' => 'required|date',
            'durasi_manual' => 'nullable|string|max:50',
            'transkrip_awal' => 'nullable|string',
            'ringkasan_awal' => 'nullable|string',
            'topik' => 'nullable|array',
            'topik.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi'
        ]);

        // Update metadata + admin edits
        $khotbah->update([
            'judul' => $validated['judul'],
            'nama_pengkhotbah' => $validated['nama_pengkhotbah'],
            'tanggal_khotbah' => $validated['tanggal_khotbah'],
            'durasi_manual' => $validated['durasi_manual'] ?? $khotbah->durasi_manual,
            'transkrip_awal' => $validated['transkrip_awal'] ?? $khotbah->transkrip_awal,
            'ringkasan_awal' => $validated['ringkasan_awal'] ?? $khotbah->ringkasan_awal,
        ]);

        // Update topiks
        if (isset($validated['topik'])) {
            $khotbah->topiks()->sync($validated['topik']);
        }

        // Update ayat referensi
        if (isset($validated['ayat_referensi'])) {
            $khotbah->ayatReferensis()->sync($validated['ayat_referensi']);
        }

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', 'Khotbah berhasil diperbarui');
    }

    /**
     * Delete the sermon
     */
    public function destroy(Khotbah $khotbah)
    {
        Storage::delete($khotbah->audio_file);
        $khotbah->delete();

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil dihapus');
    }

    /**
     * Manual STT processing (Speech-to-Text v2 API via FastAPI)
     * Endpoint: /transcribe
     */
    /**
 * Manual trigger STT + cleaning ulang (via queue job, non-blocking).
 */
public function runSTT(Khotbah $khotbah)
{
    // audio_file sudah berisi gs://bucket/path/file
    if (empty($khotbah->audio_file)) {
        return back()->with('error', 'GCS path audio tidak tersedia.');
    }

    // Dispatch job untuk re-run STT
    ProcessKhotbahJob::dispatch($khotbah->id_khotbah);

    return back()->with(
        'success',
        'STT + cleaning sedang diproses di background. Silakan cek progres beberapa menit lagi.'
    );
}

     


   /**
 * Manual trigger ringkasan (via queue job, non-blocking).
 */
public function summarize(Request $request, Khotbah $khotbah)
{
    if (empty($khotbah->transkrip_awal)) {
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transkrip awal belum ada. Jalankan STT terlebih dahulu.'
            ], 400);
        }
        return back()->with('error', 'Transkrip awal belum ada. Jalankan STT terlebih dahulu.');
    }

    // Dispatch job untuk membuat ringkasan
    SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);

    if ($request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Ringkasan sedang diproses di background.'
        ], 200);
    }

    return back()->with(
        'success',
        'Ringkasan sedang diproses di background. Silakan cek beberapa saat lagi.'
    );
}

    /**
     * Polling status ringkasan untuk admin (tanpa Sanctum)
     */
    public function summaryStatus($id)
    {
        $khotbah = Khotbah::find($id);

        if (!$khotbah) {
            return response()->json([
                'status' => 'error',
                'message' => 'Khotbah tidak ditemukan'
            ], 404);
        }

        $done = !empty($khotbah->ringkasan_awal);

        return response()->json([
            'status' => 'success',
            'data' => [
                'summary_status' => $done ? 'done' : 'processing',
                'summary' => $khotbah->ringkasan_awal,
            ]
        ]);
    }
public function resummarize(Request $request, Khotbah $khotbah)
{
    if (empty($khotbah->transkrip_awal)) {
        return back()->with('error', 'Transkrip masih kosong. Jalankan STT terlebih dahulu.');
    }

    // Reset ringkasan agar bisa di-regenerate
    $khotbah->update([
        'ringkasan_awal' => null,
        'pesan_utama' => null,
    ]);

    SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);

    return back()->with('success', 'Ringkasan ulang sedang diproses di background.');
}


}