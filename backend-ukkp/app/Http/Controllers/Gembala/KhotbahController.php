<?php

namespace App\Http\Controllers\Gembala;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\AyatReferensi;
use App\Models\RiwayatValidasi;
use App\Models\StatusKhotbah;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Google\Cloud\Storage\StorageClient;

class KhotbahController extends Controller
{
    /**
     * Display khotbah detail for validation by gembala
     * Shows transkrip_awal/ringkasan_awal (read-only)
     * and transkrip_final/ringkasan_final (editable)
     */
    public function show(Khotbah $khotbah)
    {
        $khotbah->load(['ayatReferensis', 'statusKhotbah', 'topiks']);
        
        // Generate signed URL for audio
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
            \Log::warning('GCS signed URL (gembala show) error: ' . $e->getMessage());
            $audioUrl = null;
        }

        // Kitab mapping untuk display
        $kitabMapping = config('alkitab.mapping');

        // Get unique kitab list from ayat_referensis for dropdown
        // Order by canonical Bible book order (PL then PB)
        $kitabOrder = array_keys($kitabMapping);
        $kitabsRaw = AyatReferensi::select('kitab')
            ->distinct()
            ->get()
            ->pluck('kitab')
            ->toArray();
        
        // Sort by position in kitabMapping
        usort($kitabsRaw, function($a, $b) use ($kitabOrder) {
            $posA = array_search($a, $kitabOrder);
            $posB = array_search($b, $kitabOrder);
            // If not found in mapping, put at end
            if ($posA === false) $posA = 9999;
            if ($posB === false) $posB = 9999;
            return $posA - $posB;
        });

        // Build kitabOptions with code and full name
        $kitabOptions = collect($kitabsRaw)->map(function($kitabCode) use ($kitabMapping) {
            return [
                'nama' => $kitabCode,
                'nama_lengkap' => $kitabMapping[$kitabCode] ?? $kitabCode
            ];
        });

        return view('gembala.khotbah.show', compact(
            'khotbah',
            'audioUrl',
            'kitabMapping',
            'kitabOptions'
        ));
    }

    /**
     * Simpan perubahan tanpa mengubah status (draft gembala).
     */
    public function saveDraft(Request $request, Khotbah $khotbah)
    {
        // HANYA untuk update konten (transkrip, ringkasan, ayat)
        // TIDAK untuk catatan atau status
        $validated = $request->validate([
            'transkrip_final' => 'nullable|string',
            'ringkasan_final' => 'nullable|string',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayats,id'
        ]);

        $updateData = [];

        if (!empty($validated['transkrip_final'])) {
            $updateData['transkrip_final'] = $validated['transkrip_final'];
        }
        if (!empty($validated['ringkasan_final'])) {
            $updateData['ringkasan_final'] = $validated['ringkasan_final'];
        }

        // UPDATE: Jangan ubah status di saveDraft
        // Status hanya berubah saat validateAndSend

        if (!empty($updateData)) {
            $khotbah->update($updateData);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Perubahan berhasil disimpan.',
                'redirect' => route('gembala.khotbah.show', $khotbah)
            ]);
        }

        return redirect()->route('gembala.khotbah.show', $khotbah)
            ->with('success', 'Perubahan transkrip dan ringkasan berhasil disimpan.');
    }

    /**
     * API: Get pasal list by kitab (for cascading select)
     */
    /**
     * Handle adding ayat referensi range via AJAX
     * Data dari form ayat referensi (kitab, pasal, ayat_mulai, ayat_selesai)
     */
    public function addAyatRange(Request $request, Khotbah $khotbah)
    {
        try {
            $validated = $request->validate([
                'kitab' => 'required|string',
                'pasal' => 'required|integer',
                'ayat_mulai' => 'required|integer',
                'ayat_selesai' => 'required|integer',
                // Allow but don't require firman and range from frontend
                'firman' => 'nullable|string',
                'range' => 'nullable|string',
            ]);

            $inserted = 0;
            $notFound = 0;

            // Loop dari ayat_mulai hingga ayat_selesai
            for ($ayat = $validated['ayat_mulai']; $ayat <= $validated['ayat_selesai']; $ayat++) {
                // Cari id_ayat_referensi dari database
                $ayatReferensi = AyatReferensi::where('kitab', $validated['kitab'])
                    ->where('pasal', $validated['pasal'])
                    ->where('ayat', $ayat)
                    ->first();

                if (!$ayatReferensi) {
                    $notFound++;
                    \Log::warning("Ayat not found: {$validated['kitab']} {$validated['pasal']}:{$ayat}");
                    continue;
                }

                // Cek duplikasi dengan query eksplisit (fix ambiguous column)
                $exists = DB::table('ayat_referensi_khotbahs')
                    ->where('ayat_referensi_khotbahs.id_khotbah', $khotbah->id_khotbah)
                    ->where('ayat_referensi_khotbahs.id_ayat_referensi', $ayatReferensi->id_ayat_referensi)
                    ->exists();

                if ($exists) {
                    \Log::info("Ayat already exists (skipped): {$validated['kitab']} {$validated['pasal']}:{$ayat}");
                    continue;
                }

                // Insert ke pivot table
                DB::table('ayat_referensi_khotbahs')->insert([
                    'id_khotbah' => $khotbah->id_khotbah,
                    'id_ayat_referensi' => $ayatReferensi->id_ayat_referensi,
                ]);
                $inserted++;
            }

            \Log::info("Add ayat range success: inserted={$inserted}, notFound={$notFound}");

            return response()->json([
                'success' => true,
                'inserted' => $inserted,
                'notFound' => $notFound,
                'message' => "Berhasil menambah {$inserted} ayat"
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Add ayat range validation error: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', array_map(fn($err) => implode(', ', $err), $e->errors()))
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Add ayat range error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle removing ayat referensi via AJAX
     */
    public function removeAyat(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'kitab' => 'required|string',
            'pasal' => 'required|integer',
            'ayat' => 'required|integer',
        ]);

        try {
            // Cari ayat referensi dari master table
            $ayatReferensi = AyatReferensi::where('kitab', $validated['kitab'])
                ->where('pasal', $validated['pasal'])
                ->where('ayat', $validated['ayat'])
                ->first();

            if (!$ayatReferensi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ayat tidak ditemukan'
                ], 404);
            }

            // Hapus dari pivot table dengan query eksplisit (fix ambiguous column)
            $deleted = DB::table('ayat_referensi_khotbahs')
                ->where('ayat_referensi_khotbahs.id_khotbah', $khotbah->id_khotbah)
                ->where('ayat_referensi_khotbahs.id_ayat_referensi', $ayatReferensi->id_ayat_referensi)
                ->delete();

            return response()->json([
                'success' => $deleted > 0,
                'deleted' => $deleted,
                'message' => $deleted > 0 ? 'Ayat berhasil dihapus' : 'Ayat tidak ditemukan di khotbah ini'
            ]);
        } catch (\Exception $e) {
            \Log::error('Remove ayat error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate & submit back to admin: save edits + move status to VALIDASI_GEMBALA.
     */
    public function validateAndSend(Request $request, Khotbah $khotbah)
    {
        // HANYA untuk proses VALIDASI dengan catatan
        if (!in_array($khotbah->id_status_khotbah, [StatusKhotbah::EDIT_ADMIN, StatusKhotbah::VALIDASI_GEMBALA])) {
            return redirect()->route('gembala.khotbah.show', $khotbah)
                ->with('error', 'Khotbah ini tidak berada pada status validasi gembala.');
        }

        // Catatan WAJIB diisi untuk validasi
        $validated = $request->validate([
            'catatan' => 'required|string|min:5' // REQUIRED!
        ]);

        // UPDATE: Ubah status ke VALIDASI_GEMBALA
        $khotbah->update([
            'id_status_khotbah' => StatusKhotbah::VALIDASI_GEMBALA
        ]);

        // SIMPAN catatan ke riwayat_validasis (SATU-SATUNYA tempat catatan disimpan)
        RiwayatValidasi::create([
            'id_khotbah' => $khotbah->id_khotbah,
            'id_user' => Auth::id(),
            'catatan' => $validated['catatan'], // DARI FORM VALIDASI
            'tanggal_validasi' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Khotbah sudah divalidasi dan dikirim ke admin.',
                'redirect' => route('gembala.dashboard')
            ]);
        }

        return redirect()->route('gembala.dashboard')
            ->with('success', 'Khotbah sudah divalidasi dan dikirim ke admin.');
    }

    /**
     * Approve without further edits: copy initial texts to final where missing
     * and mark as VALIDASI_GEMBALA (approved by gembala).
     * If only one final field is edited, keep it and copy the other from initial.
     */
    public function approve(Request $request, Khotbah $khotbah)
    {
        // Only allow approving when in admin edit or gembala revisi states
        if (!in_array($khotbah->id_status_khotbah, [StatusKhotbah::EDIT_ADMIN, StatusKhotbah::VALIDASI_GEMBALA])) {
            return redirect()->route('gembala.khotbah.show', $khotbah)
                ->with('error', 'Khotbah ini tidak berada pada status validasi gembala.');
        }

        // Determine final values: keep existing final if present; otherwise copy from initial
        $finalTranskrip = !empty($khotbah->transkrip_final) ? $khotbah->transkrip_final : ($khotbah->transkrip_awal ?? '');
        $finalRingkasan = !empty($khotbah->ringkasan_final) ? $khotbah->ringkasan_final : ($khotbah->ringkasan_awal ?? '');

        $khotbah->update([
            'transkrip_final' => $finalTranskrip,
            'ringkasan_final' => $finalRingkasan,
            'id_status_khotbah' => StatusKhotbah::VALIDASI_GEMBALA,
        ]);

        // Log a validation history entry with default note
        RiwayatValidasi::create([
            'id_khotbah' => $khotbah->id_khotbah,
            'id_user' => Auth::id(),
            'catatan' => $request->input('catatan', 'Disetujui oleh gembala tanpa perubahan tambahan.'),
            'tanggal_validasi' => now(),
        ]);

        return redirect()->route('gembala.khotbah.show', $khotbah)
            ->with('success', 'Khotbah disetujui. Versi final diisi dari versi awal.');
    }

    // Backward compatibility for existing references
    public function validateByGembala(Request $request, Khotbah $khotbah)
    {
        return $this->validateAndSend($request, $khotbah);
    }

    /**
     * API: Get pasal list by kitab (for cascading dropdown)
     */
    public function getPasal($kitab)
    {
        $pasalList = AyatReferensi::where('kitab', $kitab)
            ->distinct()
            ->pluck('pasal')
            ->sort()
            ->values();

        return response()->json($pasalList);
    }

    /**
     * API: Get ayat list by kitab and pasal (for cascading dropdown)
     */
    public function getAyat($kitab, $pasal)
    {
        $ayatList = AyatReferensi::where('kitab', $kitab)
            ->where('pasal', $pasal)
            ->orderBy('ayat')
            ->get(['id_ayat_referensi', 'ayat', 'firman']);

        return response()->json($ayatList);
    }

    /**
     * API: Get current ayat referensi for khotbah as grouped ranges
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
                    'pasal' => (int)$row->pasal,
                    'ayats' => [],
                    'ids' => [],
                ];
            }
            $grouped[$key]['ayats'][] = (int)$row->ayat;
            $grouped[$key]['ids'][] = (int)$row->id_ayat_referensi_khotbah;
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
                    'ids' => $group['ids'],
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }
}
