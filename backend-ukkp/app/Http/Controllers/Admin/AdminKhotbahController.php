<?php

namespace App\Http\Controllers\Admin;
use App\Jobs\ProcessKhotbahJob;
use Illuminate\Support\Facades\Http;
use Google\Cloud\Storage\StorageClient;
use App\Services\GoogleSTTService;
use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\RiwayatValidasi;
use App\Models\StatusKhotbah;
use App\Models\TopikKhotbah;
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
            'audio_file' => 'required|file|mimes:mp3,wav,m4a|max:51200',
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

            // === 4. UPLOAD FILE ===
            $gcsObjectName = 'audio/' . time() . '-' . basename($localPath);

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
                'processing_status' => 'queued',
                'processing_percent' => 0,
                'processing_message' => 'Menunggu worker memproses STT',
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

            // === 6. DISPATCH JOB ===
            ProcessKhotbahJob::dispatch($khotbah->id_khotbah);

            return redirect()
                ->route('admin.khotbah.show', $khotbah->id_khotbah)
                ->with('success', 'Audio berhasil diunggah. Sistem sedang memproses transkrip & ringkasan.');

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
    public function resummarize(Request $request, Khotbah $khotbah)
    {
        $text = $khotbah->transkrip_awal ?? '';
        if (empty($text)) {
            return back()->with('error', 'Transkrip masih kosong. Jalankan STT terlebih dahulu.');
        }

        try {
            $client = new Client(['timeout' => 600]);
            $resp = $client->post(env('FASTAPI_SUMMARIZE_URL'), [
                'json' => ['text' => $text]
            ]);
            $json = json_decode($resp->getBody(), true);
            $summary = $json['summary'] ?? '';
            $warning = $json['warning'] ?? null;

            if (!$summary) {
                return back()->with('error', 'Ringkasan kosong atau gagal diproses.');
            }

            $khotbah->update([
                'ringkasan_awal' => $summary,
                'processing_message' => $warning ? ('Ringkasan fallback: ' . $warning) : $khotbah->processing_message,
            ]);

            return back()->with('success', 'Ringkasan berhasil diperbarui.' . ($warning ? ' (fallback digunakan)' : ''));
        } catch (\Throwable $e) {
            \Log::error('RESUMMARIZE ERROR: ' . $e->getMessage());
            return back()->with('error', 'Gagal merangkum ulang: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint untuk polling progress STT & ringkasan
     */
    public function progress($id)
    {
        $khotbah = Khotbah::select('id_khotbah', 'processing_status', 'processing_percent', 'processing_message', 'transkrip_awal', 'ringkasan_awal')
            ->findOrFail($id);

        $isError = in_array($khotbah->processing_status, ['error', 'summary-error']);

        return response()->json([
            'status' => $khotbah->processing_status,
            'percent' => (int) ($khotbah->processing_percent ?? 0),
            'message' => $khotbah->processing_message,
            'has_text' => !empty($khotbah->transkrip_awal),
            'has_sum' => !empty($khotbah->ringkasan_awal),
            'is_error' => $isError,
            'error_details' => $isError ? $khotbah->processing_message : null,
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
            'transkrip_awal' => 'required|string',
            'ringkasan_awal' => 'required|string',
            'topik' => 'nullable|array',
            'topik.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi'
        ]);

        // Update transkrip & ringkasan awal (hasil edit admin)
        $khotbah->update([
            'transkrip_awal' => $validated['transkrip_awal'],
            'ringkasan_awal' => $validated['ringkasan_awal'],
        ]);

        // Update topiks
        if (isset($validated['topik'])) {
            $khotbah->topiks()->sync($validated['topik']);
        }

        // Update ayat referensi
        if (isset($validated['ayat_referensi'])) {
            $khotbah->ayatReferensis()->sync($validated['ayat_referensi']);
        }

        // Change status to "Menunggu Gembala"
        $statusMenungguGembala = StatusKhotbah::firstOrCreate(
            ['nama_status' => 'Menunggu Gembala'],
            ['deskripsi' => 'Menunggu validasi dari gembala']
        );
        $khotbah->update(['id_status_khotbah' => $statusMenungguGembala->id_status_khotbah]);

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

        // Simpan estimasi ke database
        $khotbah->update(['estimasi' => $estimasiMenit]);

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', "Revisi diterima. Estimasi durasi: {$estimasiMenit} menit (berdasarkan {$wordCount} kata).");
    }

    /**
     * Publish the sermon (final step)
     */
    public function publish(Request $request, Khotbah $khotbah)
    {
        // Check if khotbah sudah divalidasi gembala (status "Revisi" atau "Dipublikasikan")
        $statusName = $khotbah->statusKhotbah->nama_status ?? '';

        if (!in_array($statusName, ['Revisi', 'Disetujui'])) {
            return back()->with('error', 'Khotbah harus divalidasi gembala terlebih dahulu.');
        }

        // Change status to "Dipublikasikan"
        $statusPublish = StatusKhotbah::firstOrCreate(
            ['nama_status' => 'Dipublikasikan'],
            ['deskripsi' => 'Khotbah sudah dipublikasikan']
        );

        $khotbah->update(['id_status_khotbah' => $statusPublish->id_status_khotbah]);

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil dipublikasikan dan dapat dibaca oleh jemaat.');
    }

    /**
     * Show edit form
     */
    public function edit(Khotbah $khotbah)
    {
        return view('admin.khotbah.edit', compact('khotbah'));
    }

    /**
     * Update the sermon
     */
    public function update(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'nama_pengkhotbah' => 'required|string|max:100',
            'audio_file' => 'nullable|file|mimes:mp3,wav|max:10240',
            'durasi' => 'required|integer',
            'tanggal' => 'required|date'
        ]);

        if ($request->hasFile('audio_file')) {
            Storage::delete($khotbah->audio_file);
            $validated['audio_file'] = $request->file('audio_file')->store('khotbah/audio');
        }

        $khotbah->update($validated);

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
    public function runSTT(Khotbah $khotbah)
    {
        // audio_file berisi gcs_path (gs://bucket/audio/file.mp3)
        $gcsPath = $khotbah->audio_file;

        if (empty($gcsPath)) {
            return back()->with('error', 'GCS path audio tidak tersedia.');
        }

        try {
            $client = new \GuzzleHttp\Client([
                'timeout' => 900,           // 15 menit untuk audio panjang
                'connect_timeout' => 30
            ]);

            // 1. Kirim gcs_path ke FastAPI STT v2 (JSON payload)
            Log::info("runSTT: Sending to STT API", ['gcs_path' => $gcsPath]);

            $response = $client->post(env('FASTAPI_STT_URL', 'http://127.0.0.1:8001/transcribe'), [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'gcs_path' => $gcsPath
                ]
            ]);

            $json = json_decode($response->getBody(), true);

            // Check for error in response
            if (isset($json['error']) && $json['error']) {
                $errorMsg = $json['message'] ?? 'Unknown STT error';
                Log::error("runSTT: STT failed", ['error' => $errorMsg]);
                return back()->with('error', 'STT gagal: ' . $errorMsg);
            }

            $transcript = $json['transcript'] ?? '';

            if (empty($transcript)) {
                Log::warning("runSTT: Empty transcript returned");
                return back()->with('error', 'STT tidak menghasilkan transkrip. Periksa audio.');
            }

            Log::info("runSTT: STT success", ['transcript_length' => strlen($transcript)]);

            // 2. Kirim teks ke Summarizer (jika ada endpoint)
            $summary = '';
            if (!empty($transcript)) {
                try {
                    $response2 = $client->post(env('FASTAPI_SUMMARIZE_URL', 'http://127.0.0.1:8001/summarize'), [
                        'json' => ['text' => $transcript],
                        'timeout' => 600
                    ]);
                    $json2 = json_decode($response2->getBody(), true);
                    $summary = $json2['summary'] ?? '';

                    if (empty($summary)) {
                        Log::warning('runSTT: Summarizer returned empty');
                        $summary = '[Ringkasan tidak tersedia]';
                    }
                } catch (\Exception $e) {
                    Log::warning('runSTT: Summarizer error', ['error' => $e->getMessage()]);
                    $summary = '[Ringkasan gagal dibuat]';
                }
            }

            // 3. Simpan ke database
            $khotbah->update([
                'transkrip_awal' => $transcript,
                'ringkasan_awal' => $summary
            ]);

            return back()->with("success", "STT v2 + Ringkasan berhasil diproses! Transkrip: " . strlen($transcript) . " karakter.");

        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            Log::error('runSTT: Connection failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Tidak dapat terhubung ke FastAPI. Pastikan service berjalan di port 8001.');

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            Log::error('runSTT: Request failed', ['error' => $e->getMessage()]);
            $statusCode = $e->hasResponse() ? $e->getResponse()->getStatusCode() : 'N/A';
            return back()->with('error', 'STT request failed (HTTP ' . $statusCode . '): ' . $e->getMessage());

        } catch (\Exception $e) {
            Log::error('runSTT: Unexpected error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memproses STT: ' . $e->getMessage());
        }
    }

}