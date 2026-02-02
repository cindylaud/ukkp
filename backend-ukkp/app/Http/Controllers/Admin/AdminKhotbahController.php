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
        // Kitab mapping untuk display nama lengkap
        $kitabMapping = config('alkitab.mapping');
        // Ambil daftar pengkhotbahs untuk dropdown
        $pengkhotbahs = \App\Models\Pengkhotbah::orderBy('nama_pengkhotbah')->get();

        return view('admin.khotbah.create', compact('topiks', 'kitabMapping', 'pengkhotbahs'));
    }




    /**
     * API: Add ayat range to khotbah (via AJAX from form)
     * Accepts: kitab, pasal, ayat_mulai, ayat_selesai
     * Returns: JSON with status, message, added count
     */
    public function addAyatRange(Request $request, Khotbah $khotbah)
    {
        try {
            $validated = $request->validate([
                'kitab' => 'required|string',  // singkatan (Mat, 1Yo, dll)
                'pasal' => 'required|integer|min:1',
                'ayat_mulai' => 'required|integer|min:1',
                'ayat_selesai' => 'nullable|integer|min:1',
            ]);

            \Log::info("AdminKhotbah::addAyatRange - Khotbah {$khotbah->id_khotbah}, Kitab: {$validated['kitab']}, Pasal: {$validated['pasal']}, Ayat: {$validated['ayat_mulai']}-{$validated['ayat_selesai']}");

            $result = \App\Services\AyatReferensiService::addRange(
                $khotbah,
                $validated['kitab'],
                $validated['pasal'],
                $validated['ayat_mulai'],
                $validated['ayat_selesai'] ?? $validated['ayat_mulai']
            );

            \Log::info("AdminKhotbah::addAyatRange Result: " . json_encode($result));

            return response()->json($result, $result['success'] ? 200 : 400);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error("AdminKhotbah::addAyatRange Validation Error: " . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . json_encode($e->errors()),
            ], 422);
        } catch (\Exception $e) {
            \Log::error("AdminKhotbah::addAyatRange Exception: {$e->getMessage()}", ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Remove single ayat from khotbah (via AJAX)
     */
    public function removeAyat(Request $request, Khotbah $khotbah)
    {
        try {
            $validated = $request->validate([
                'kitab' => 'required|string',
                'pasal' => 'required|integer',
                'ayat_mulai' => 'required|integer',
                'ayat_selesai' => 'required|integer',
            ]);

            $deleted = \DB::table('ayat_referensi_khotbahs')
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->where('kitab', $validated['kitab'])
                ->where('pasal', $validated['pasal'])
                ->where('ayat_mulai', $validated['ayat_mulai'])
                ->where('ayat_selesai', $validated['ayat_selesai'])
                ->delete();

            return response()->json([
                'success' => $deleted > 0,
                'message' => $deleted > 0 ? 'Range ayat dihapus.' : 'Range ayat tidak ditemukan.',
            ]);
        } catch (\Exception $e) {
            \Log::error("AdminKhotbah::removeAyat Exception: {$e->getMessage()}", ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Get current ayat referensi for khotbah, grouped by kitab/pasal
     */
    public function getAyatList(Khotbah $khotbah)
    {
        // JOIN pivot dengan master Alkitab, ambil semua ayat milik khotbah ini
        $ayatData = \DB::table('ayat_referensi_khotbahs as ark')
            ->join('ayat_referensis as ar', 'ar.id_ayat_referensi', '=', 'ark.id_ayat_referensi')
            ->where('ark.id_khotbah', $khotbah->id_khotbah)
            ->select('ark.id_ayat_referensi_khotbah', 'ar.kitab', 'ar.pasal', 'ar.ayat')
            ->orderBy('ar.kitab')
            ->orderBy('ar.pasal')
            ->orderBy('ar.ayat')
            ->get();

        // Kelompokkan berdasarkan kitab + pasal
        $grouped = [];
        foreach ($ayatData as $row) {
            $key = $row->kitab . '_' . $row->pasal;
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'kitab' => $row->kitab,
                    'pasal' => (int) $row->pasal,
                    'ayats' => [],
                    'ids' => [],  // Track pivot IDs for deletion
                ];
            }
            $grouped[$key]['ayats'][] = (int) $row->ayat;
            $grouped[$key]['ids'][] = (int) $row->id_ayat_referensi_khotbah;
        }

        // Bentuk range dari ayat-ayat yang berurutan
        $result = [];
        foreach ($grouped as $group) {
            $ayats = $group['ayats'];
            sort($ayats);

            $ranges = [];
            $start = $ayats[0];
            $end = $ayats[0];

            for ($i = 1; $i < count($ayats); $i++) {
                if ($ayats[$i] == $end + 1) {
                    $end = $ayats[$i];
                } else {
                    $ranges[] = ['mulai' => $start, 'selesai' => $end];
                    $start = $ayats[$i];
                    $end = $ayats[$i];
                }
            }
            $ranges[] = ['mulai' => $start, 'selesai' => $end];

            // Map nama lengkap kitab
            $mapping = config('alkitab.mapping');
            $kitabNama = $mapping[$group['kitab']] ?? $group['kitab'];

            foreach ($ranges as $range) {
                $result[] = [
                    'label' => $kitabNama . ' ' . $group['pasal'] . ':' .
                        ($range['mulai'] == $range['selesai'] ? $range['mulai'] : $range['mulai'] . '–' . $range['selesai']),
                    'kitab' => $group['kitab'],
                    'pasal' => $group['pasal'],
                    'ayat_mulai' => $range['mulai'],
                    'ayat_selesai' => $range['selesai'],
                    'ids' => $group['ids'],  // All pivot IDs for this kitab+pasal group
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * DELETE ayat referensi range (menghapus semua pivot rows untuk kitab+pasal+range tertentu)
     */
    public function deleteAyatReferensi(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'kitab' => 'required|string',
            'pasal' => 'required|integer',
            'ayat_mulai' => 'required|integer',
            'ayat_selesai' => 'required|integer',
        ]);

        // Ambil id_ayat_referensi untuk range ini
        $ayatIds = \DB::table('ayat_referensis')
            ->where('kitab', $validated['kitab'])
            ->where('pasal', $validated['pasal'])
            ->whereBetween('ayat', [$validated['ayat_mulai'], $validated['ayat_selesai']])
            ->pluck('id_ayat_referensi')
            ->toArray();

        if (empty($ayatIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Ayat referensi tidak ditemukan.'
            ], 404);
        }

        // Hapus dari pivot
        $deleted = \DB::table('ayat_referensi_khotbahs')
            ->where('id_khotbah', $khotbah->id_khotbah)
            ->whereIn('id_ayat_referensi', $ayatIds)
            ->delete();

        return response()->json([
            'success' => $deleted > 0,
            'message' => $deleted > 0 ? "Berhasil menghapus ayat referensi ({$deleted} ayat)" : 'Ayat referensi tidak ditemukan.'
        ], $deleted > 0 ? 200 : 404);
    }

    /**
     * Step 2: Process uploaded audio/manual transkrip + metadata
     * Support 2 modes:
     *   - audio: Upload audio file → STT + Summarization
     *   - manual: Type transkrip directly → Summarization only
     */
    public function store(Request $request)
    {
        // Use FormRequest untuk validasi yang lebih fleksibel
        $request = \App\Http\Requests\StoreKhotbahRequest::createFrom($request);
        $request->validate();
        $validated = $request->validated();

        try {
            $mode = $validated['input_mode'] ?? 'audio';

            if ($mode === 'audio') {
                return $this->storeAudioMode($validated, $request);
            } else if ($mode === 'manual') {
                return $this->storeManualMode($validated);
            }

            throw new \Exception('Invalid input mode: ' . $mode);

        } catch (\Throwable $e) {
            \Log::error('STORE KHOTBAH ERROR: ' . $e->getMessage(), ['exception' => $e]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan khotbah: ' . $e->getMessage());
        }
    }

    /**
     * Store khotbah dalam mode AUDIO:
     * 1. Simpan audio file lokal
     * 2. Buat khotbah record
     * 3. Dispatch async job untuk GCS upload + STT + Summarization
     */
    private function storeAudioMode(array $validated, \Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
        // === 1. SIMPAN AUDIO LOKAL ===
        $localPath = $request->file('audio_file')->store('khotbah', 'public');
        $originalName = $request->file('audio_file')->getClientOriginalName();

        // Get pengkhotbah untuk set fallback nama_pengkhotbah
        $pengkhotbah = \App\Models\Pengkhotbah::findOrFail($validated['id_pengkhotbah']);

        // === 2. CREATE KHOTBAH RECORD ===
        $khotbah = Khotbah::create([
            'judul' => $validated['judul'],
            'id_pengkhotbah' => $validated['id_pengkhotbah'],
            'nama_pengkhotbah' => $pengkhotbah->nama_pengkhotbah, // Fallback untuk backward compatibility
            'tanggal_khotbah' => $validated['tanggal_khotbah'],
            'audio_file' => $localPath, // Temporary: will be updated by UploadAudioToGCSJob
            'estimasi' => $validated['estimasi'] ?? null,
            'id_status_khotbah' => StatusKhotbah::VALIDASI_GEMBALA, // "Menunggu Validasi"
            'transkrip_awal' => null,
            'ringkasan_awal' => null,
            'transkrip_final' => null,
            'ringkasan_final' => null,
        ]);

        // === 3. SYNC TOPIKS ===
        if (!empty($validated['topik'])) {
            $khotbah->topiks()->sync($validated['topik']);
        }

        // === 4. DISPATCH ASYNC JOB ===
        // Ini akan handle GCS upload + STT + Summarization
        \App\Jobs\UploadAudioToGCSJob::dispatch(
            $khotbah->id_khotbah,
            $localPath,
            $originalName
        );

        \Log::info('Khotbah stored in AUDIO mode', [
            'id_khotbah' => $khotbah->id_khotbah,
            'judul' => $khotbah->judul,
            'mode' => 'audio'
        ]);

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', 'Khotbah audio diterima. Upload ke cloud dan pemrosesan STT + ringkasan dimulai di background.');
    }

    /**
     * Store khotbah dalam mode MANUAL:
     * 1. Simpan transkrip ke transkrip_awal
     * 2. Audio file = NULL
     * 3. Dispatch async job untuk Summarization saja
     */
    private function storeManualMode(array $validated): \Illuminate\Http\RedirectResponse
    {
        // Get pengkhotbah untuk set fallback nama_pengkhotbah
        $pengkhotbah = \App\Models\Pengkhotbah::findOrFail($validated['id_pengkhotbah']);

        // === 1. CREATE KHOTBAH RECORD ===
        // transkrip_awal filled dari textarea, audio_file NULL, status menunggu validasi
        $khotbah = Khotbah::create([
            'judul' => $validated['judul'],
            'id_pengkhotbah' => $validated['id_pengkhotbah'],
            'nama_pengkhotbah' => $pengkhotbah->nama_pengkhotbah, // Fallback untuk backward compatibility
            'tanggal_khotbah' => $validated['tanggal_khotbah'],
            'audio_file' => null, // Manual mode: tidak ada audio
            'transkrip_awal' => $validated['transkrip_manual'], // Simpan teks manual ke transkrip_awal
            'estimasi' => $validated['estimasi'] ?? null,
            'id_status_khotbah' => StatusKhotbah::VALIDASI_GEMBALA, // "Menunggu Validasi"
            'ringkasan_awal' => null, // Akan diisi oleh job
            'transkrip_final' => null,
            'ringkasan_final' => null,
        ]);

        // === 2. SYNC TOPIKS ===
        if (!empty($validated['topik'])) {
            $khotbah->topiks()->sync($validated['topik']);
        }

        // === 3. DISPATCH ASYNC JOB UNTUK SUMMARIZATION SAJA ===
        // Job ini akan langsung summarize transkrip_awal dan simpan ke ringkasan_awal
        \App\Jobs\SummarizeKhotbahJob::dispatch($khotbah->id_khotbah);

        \Log::info('Khotbah stored in MANUAL mode', [
            'id_khotbah' => $khotbah->id_khotbah,
            'judul' => $khotbah->judul,
            'mode' => 'manual',
            'transkrip_length' => strlen($validated['transkrip_manual'])
        ]);

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', 'Khotbah manual berhasil disimpan. Sistem sedang membuat ringkasan AI di background.');
    }



    public function process(Khotbah $khotbah)
    {
        $topiks = TopikKhotbah::orderBy('nama_topik')->get();
        $kitabMapping = config('alkitab.mapping');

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

        return view('admin.khotbah.process', compact('khotbah', 'topiks', 'kitabMapping', 'audioUrl'));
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
     * Support both legacy single ayat and new range format
     */
    public function sendToGembala(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'transkrip_awal' => 'nullable|string',
            'ringkasan_awal' => 'nullable|string',
            'topik' => 'nullable|array',
            'topik.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            // Legacy format: single ayat selection
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayats,id',
            // New range format: kitab/pasal/ayat_mulai/ayat_selesai
            'ayat_range' => 'nullable|array',
            'ayat_range.kitab' => 'nullable|string',
            'ayat_range.pasal' => 'nullable|integer|min:1',
            'ayat_range.ayat_mulai' => 'nullable|integer|min:1',
            'ayat_range.ayat_selesai' => 'nullable|integer|min:1',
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

        // Add ayat range (new format via AyatReferensiService)
        if (!empty($validated['ayat_range']['kitab'])) {
            $result = \App\Services\AyatReferensiService::addRange(
                $khotbah,
                $validated['ayat_range']['kitab'],
                $validated['ayat_range']['pasal'],
                $validated['ayat_range']['ayat_mulai'],
                $validated['ayat_range']['ayat_selesai'] ?? $validated['ayat_range']['ayat_mulai']
            );

            if (!$result['success']) {
                return back()
                    ->withInput()
                    ->with('warning', $result['message']);
            }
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

        $kitabMapping = config('alkitab.mapping');
        return view('admin.khotbah.show', compact('khotbah', 'latestValidasi', 'audioUrl', 'kitabMapping'));
    }

    /**
     * Accept gembala revision - ONLY change status
     * 
     * PENTING: Estimasi durasi TIDAK boleh berubah saat approve revisi.
     * Estimasi hanya berubah ketika admin mengedit khotbah secara manual.
     * 
     * Method ini hanya mengubah status ke SIAP_DIPUBLIKASI
     * tanpa menyentuh estimasi atau field lainnya.
     */
    public function acceptRevision(Request $request, Khotbah $khotbah)
    {
        if ($khotbah->id_status_khotbah !== StatusKhotbah::VALIDASI_GEMBALA) {
            return back()->with('error', 'Khotbah belum divalidasi gembala.');
        }

        // Hanya ubah status, estimasi tidak boleh berubah
        $khotbah->update([
            'id_status_khotbah' => StatusKhotbah::SIAP_DIPUBLIKASI,
        ]);

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', 'Revisi diterima. Khotbah siap untuk dipublikasikan.');
    }

    /**
     * Publish the sermon (final step)
     */
    public function publish(Request $request, Khotbah $khotbah)
    {
        // Hanya publikasi jika sudah siap dipublikasi
        if ($khotbah->id_status_khotbah !== StatusKhotbah::SIAP_DIPUBLIKASI) {
            return back()->with('error', 'Khotbah harus disetujui/diterima admin terlebih dahulu.');
        }

        // Change status to "Dipublikasi"
        $khotbah->update(['id_status_khotbah' => StatusKhotbah::DIPUBLIKASI]);

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil dipublikasikan dan dapat dibaca oleh jemaat.');
    }

    public function edit(Khotbah $khotbah)
    {
        $khotbah->load(['statusKhotbah', 'ayatReferensis', 'topiks']);
        $topiks = TopikKhotbah::orderBy('nama_topik')->get();
        // Ambil daftar pengkhotbahs untuk dropdown
        $pengkhotbahs = \App\Models\Pengkhotbah::orderBy('nama_pengkhotbah')->get();

        // Ambil daftar kitab (kode) dari ayat_referensis
        $kitabCodes = AyatReferensi::query()
            ->select('kitab')
            ->distinct()
            ->pluck('kitab')
            ->toArray();

        // Mapping kode → nama lengkap + urutkan secara kanonik PL→PB
        $mapping = config('alkitab.mapping');
        $order = array_keys($mapping);
        $orderIndex = array_flip($order);

        $daftarKitab = collect($kitabCodes)
            ->filter(fn($code) => isset($mapping[$code]))
            ->map(fn($code) => ['code' => $code, 'name' => $mapping[$code]])
            ->sortBy(fn($item) => $orderIndex[$item['code']] ?? PHP_INT_MAX)
            ->values()
            ->toArray();

        // Generate playable audio URL (signed URL for GCS if needed)
        $audioUrl = null;
        try {
            if (!empty($khotbah->audio_file)) {
                if (str_starts_with($khotbah->audio_file, 'gs://')) {
                    $keyFilePath = base_path('storage/app/google/ukkp-gcs.json');
                    putenv("GOOGLE_APPLICATION_CREDENTIALS={$keyFilePath}");

                    $gcs = new \Google\Cloud\Storage\StorageClient([
                        'keyFilePath' => $keyFilePath,
                        'projectId' => env('GOOGLE_PROJECT_ID'),
                    ]);

                    $gs = substr($khotbah->audio_file, 5); // remove 'gs://'
                    [$bucketName, $objectName] = explode('/', $gs, 2);
                    $bucket = $gcs->bucket($bucketName);
                    $object = $bucket->object($objectName);
                    $audioUrl = $object->signedUrl(now()->addHour(), ['version' => 'v4']);
                } else {
                    $audioUrl = asset('storage/' . ltrim($khotbah->audio_file, '/'));
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('GCS signed URL error (admin edit): ' . $e->getMessage());
            $audioUrl = null;
        }

        return view('admin.khotbah.edit', compact('khotbah', 'topiks', 'daftarKitab', 'audioUrl', 'pengkhotbahs'));
    }

    /**
     * Update the sermon metadata (judul, pengkhotbah, tanggal, topik, ayat_referensi)
     * Detect changes to transkrip_awal/ringkasan_awal and update status if needed
     */

    /**
     * Update the sermon metadata (judul, pengkhotbah, tanggal, topik, ayat_referensi)
     * Detect changes to transkrip_awal/ringkasan_awal and update status if needed
     */
    public function update(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'id_pengkhotbah' => 'required|exists:pengkhotbahs,id_pengkhotbah',
            'tanggal_khotbah' => 'required|date',
            'estimasi' => 'nullable|integer|min:1|max:1440',
            'transkrip_awal' => 'nullable|string',
            'ringkasan_awal' => 'nullable|string',
            'topik' => 'nullable|array',
            'topik.*' => 'exists:topik_khotbahs,id_topik_khotbah',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayats,id'
        ]);

        // Detect changes to transkrip_awal or ringkasan_awal
        $transkripChanged = $validated['transkrip_awal'] !== $khotbah->transkrip_awal;
        $ringkasanChanged = $validated['ringkasan_awal'] !== $khotbah->ringkasan_awal;
        $contentChanged = $transkripChanged || $ringkasanChanged;

        // Determine new status based on changes
        $newStatus = $khotbah->id_status_khotbah;
        if ($contentChanged) {
            // Set status to "Edit Admin" (2)
            $newStatus = StatusKhotbah::where('nama_status', 'Edit Admin')->first()?->id_status_khotbah ?? 2;
        }

        // Get pengkhotbah untuk set fallback nama_pengkhotbah
        $pengkhotbah = \App\Models\Pengkhotbah::findOrFail($validated['id_pengkhotbah']);

        // Update metadata + admin edits
        $khotbah->update([
            'judul' => $validated['judul'],
            'id_pengkhotbah' => $validated['id_pengkhotbah'],
            'nama_pengkhotbah' => $pengkhotbah->nama_pengkhotbah, // Fallback untuk backward compatibility
            'tanggal_khotbah' => $validated['tanggal_khotbah'],
            'estimasi' => $validated['estimasi'] ?? $khotbah->estimasi, // Use estimasi from form input
            'transkrip_awal' => $validated['transkrip_awal'] ?? $khotbah->transkrip_awal,
            'ringkasan_awal' => $validated['ringkasan_awal'] ?? $khotbah->ringkasan_awal,
            'id_status_khotbah' => $newStatus,
        ]);

        // Update topiks
        if (isset($validated['topik'])) {
            $khotbah->topiks()->sync($validated['topik']);
        }

        return redirect()->route('admin.khotbah.edit', $khotbah)
            ->with('success', 'Anda telah menyimpan perubahan.');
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

    /**
     * API: Get real-time processing status from Cache
     * 
     * Returns JSON with:
     * - progress: 0-100 (%)
     * - status: queued, processing, done, failed
     * - transcript: content or null
     * - summary: content or null
     * - duration: seconds or null
     */
    public function processingStatus(Khotbah $khotbah)
    {
        $khotbahId = $khotbah->id_khotbah;

        // Define cache keys (must match Job definitions)
        $progressKey = "khotbah_progress_{$khotbahId}";
        $statusKey = "khotbah_status_{$khotbahId}";
        $transcriptKey = "khotbah_transcript_{$khotbahId}";
        $summaryKey = "khotbah_summary_{$khotbahId}";

        // Get values from cache
        $progress = \Illuminate\Support\Facades\Cache::get($progressKey, 0);
        $status = \Illuminate\Support\Facades\Cache::get($statusKey, 'queued');
        $transcript = \Illuminate\Support\Facades\Cache::get($transcriptKey);
        $summary = \Illuminate\Support\Facades\Cache::get($summaryKey);

        // Also check database values as fallback
        if (!$transcript && $khotbah->transkrip_awal) {
            $transcript = $khotbah->transkrip_awal;
        }
        if (!$summary && $khotbah->ringkasan_awal) {
            $summary = $khotbah->ringkasan_awal;
        }

        // Get audio URL if available
        $audioUrl = null;
        if ($khotbah->audio_file && Storage::disk('public')->exists($khotbah->audio_file)) {
            $audioUrl = Storage::disk('public')->url($khotbah->audio_file);
        }

        return response()->json([
            'progress' => (int) $progress,
            'status' => $status,
            'transkrip_awal' => $transcript,
            'ringkasan_awal' => $summary,
            'audio_url' => $audioUrl,
            'done' => $status === 'done',
        ]);
    }
}
