<?php

namespace App\Http\Controllers\Gembala;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\AyatReferensi;
use App\Models\RiwayatValidasi;
use App\Models\StatusKhotbah;
use App\Helpers\KitabHelper;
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

        // Get kitab and pasal/ayat lists for cascading selects (ordered canonically)
        $kitabsFromDb = AyatReferensi::select('kitab')->distinct()->pluck('kitab');
        $kitabs = KitabHelper::getOrderedKitabs($kitabsFromDb);

        $pasalList = [];
        foreach ($kitabs as $kitab) {
            $pasalList[$kitab] = AyatReferensi::where('kitab', $kitab)
                ->distinct()
                ->orderByRaw('CAST(pasal AS UNSIGNED)')
                ->pluck('pasal');
        }

        $ayatList = [];
        foreach ($khotbah->ayatReferensis as $ayat) {
            if (!isset($ayatList[$ayat->kitab])) {
                $ayatList[$ayat->kitab] = [];
            }
            if (!isset($ayatList[$ayat->kitab][$ayat->pasal])) {
                $ayatList[$ayat->kitab][$ayat->pasal] = AyatReferensi::where('kitab', $ayat->kitab)
                    ->where('pasal', $ayat->pasal)
                    ->select('id_ayat_referensi', 'ayat', 'firman')
                    ->get()
                    ->map(fn($a) => ['id' => $a->id_ayat_referensi, 'ayat' => $a->ayat, 'firman' => $a->firman])
                    ->toArray();
            }
        }

        return view('gembala.khotbah.show', compact(
            'khotbah',
            'audioUrl',
            'kitabs',
            'pasalList',
            'ayatList'
        ));
    }

    /**
     * Simpan perubahan tanpa mengubah status (draft gembala).
     */
    public function saveDraft(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'transkrip_final' => 'nullable|string',
            'ringkasan_final' => 'nullable|string',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi'
        ]);

        $updateData = [];

        if (!empty($validated['transkrip_final'])) {
            $updateData['transkrip_final'] = $validated['transkrip_final'];
        }
        if (!empty($validated['ringkasan_final'])) {
            $updateData['ringkasan_final'] = $validated['ringkasan_final'];
        }

        if (!empty($updateData)) {
            $khotbah->update($updateData);
        }

        if (isset($validated['ayat_referensi'])) {
            $khotbah->ayatReferensis()->sync($validated['ayat_referensi']);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Perubahan berhasil disimpan.',
                'redirect' => route('gembala.dashboard')
            ]);
        }

        return redirect()->route('gembala.khotbah.show', $khotbah)
            ->with('success', 'Perubahan transkrip dan ringkasan berhasil disimpan.');
    }

    /**
     * API: Get pasal list by kitab (for cascading select)
     */
    public function getPasal($kitab)
    {
        $pasals = AyatReferensi::where('kitab', $kitab)
            ->distinct()
            ->pluck('pasal')
            ->sort()
            ->values();

        return response()->json($pasals);
    }

    /**
     * API: Get ayat list by kitab and pasal (for cascading select)
     */
    public function getAyat($kitab, $pasal)
    {
        $ayats = AyatReferensi::where('kitab', $kitab)
            ->where('pasal', $pasal)
            ->orderByRaw('CAST(ayat AS UNSIGNED)')
            ->get(['id_ayat_referensi', 'ayat', 'firman']);

        return response()->json($ayats);
    }

    /**
     * Validate & submit back to admin: save edits + move status to REVISI_GEMBALA.
     */
    public function validateAndSend(Request $request, Khotbah $khotbah)
    {
        if (!in_array($khotbah->id_status_khotbah, [StatusKhotbah::EDIT_ADMIN, StatusKhotbah::REVISI_GEMBALA])) {
            return redirect()->route('gembala.khotbah.show', $khotbah)
                ->with('error', 'Khotbah ini tidak berada pada status validasi gembala.');
        }

        $validated = $request->validate([
            'transkrip_final' => 'nullable|string',
            'ringkasan_final' => 'nullable|string',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi',
            'catatan' => 'nullable|string'
        ]);

        $updateData = [];

        if (!empty($validated['transkrip_final'])) {
            $updateData['transkrip_final'] = $validated['transkrip_final'];
        }
        if (!empty($validated['ringkasan_final'])) {
            $updateData['ringkasan_final'] = $validated['ringkasan_final'];
        }

        $updateData['id_status_khotbah'] = StatusKhotbah::REVISI_GEMBALA;

        $khotbah->update($updateData);

        if (isset($validated['ayat_referensi'])) {
            $khotbah->ayatReferensis()->sync($validated['ayat_referensi']);
        }

        RiwayatValidasi::create([
            'id_khotbah' => $khotbah->id_khotbah,
            'id_user' => Auth::id(),
            'catatan' => $validated['catatan'] ?? 'Validasi gembala',
            'tanggal_validasi' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Khotbah sudah diverifikasi dan dikirim ke admin.',
                'redirect' => route('gembala.dashboard')
            ]);
        }

        return redirect()->route('gembala.dashboard')
            ->with('success', 'Khotbah sudah dikirim ke admin (status Revisi Gembala).');
    }

    // Backward compatibility for existing references
    public function validateByGembala(Request $request, Khotbah $khotbah)
    {
        return $this->validateAndSend($request, $khotbah);
    }
}
