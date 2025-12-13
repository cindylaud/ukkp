<?php

namespace App\Http\Controllers\Gembala;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\AyatReferensi;
use App\Models\RiwayatValidasi;
use App\Models\StatusKhotbah;
use App\Models\Kitab;
use App\Models\Pasal;
use App\Models\Ayat;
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

        // Kitab list from database (no hardcode) dengan urutan kanonik
        $kitabs = Kitab::orderedCanonically();

        // Map existing ayat referensi selections to new IDs (kitab/pasal/ayat)
        $existingAyatRows = [];
        foreach ($khotbah->ayatReferensis as $ref) {
            $kitab = Kitab::where('nama', $ref->kitab)->first();
            if (!$kitab) {
                continue;
            }

            $pasal = Pasal::where('kitab_id', $kitab->id)
                ->where('nomor', is_numeric($ref->pasal) ? (int) $ref->pasal : (int) preg_replace('/\D+/', '', $ref->pasal))
                ->first();

            if (!$pasal) {
                continue;
            }

            $ayat = Ayat::where('pasal_id', $pasal->id)
                ->where('ayat', $ref->ayat)
                ->first();

            $existingAyatRows[] = [
                'row_id' => $ref->id_ayat_referensi,
                'kitab_id' => $kitab->id,
                'kitab_nama' => $kitab->nama,
                'pasal_id' => $pasal->id,
                'pasal_nomor' => $pasal->nomor,
                'ayat_id' => $ayat?->id,
                'ayat_text' => $ref->ayat,
            ];
        }

        $kitabMapping = config('alkitab.mapping');

        return view('gembala.khotbah.show', compact(
            'khotbah',
            'audioUrl',
            'kitabs',
            'existingAyatRows',
            'kitabMapping'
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
            'ayat_referensi.*' => 'exists:ayats,id'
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
            $ayatRefIds = $this->mapAyatIdsToLegacy($validated['ayat_referensi']);
            $khotbah->ayatReferensis()->sync($ayatRefIds);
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
    public function getPasal($kitabId)
    {
        $pasals = Pasal::where('kitab_id', $kitabId)
            ->orderBy('nomor')
            ->get(['id', 'nomor']);

        return response()->json($pasals);
    }

    /**
     * API: Get ayat list by pasal (for cascading select)
     */
    public function getAyat($kitabId, $pasalId)
    {
        // Optional: ensure pasal belongs to kitab
        $pasal = Pasal::where('id', $pasalId)->where('kitab_id', $kitabId)->first();
        if (!$pasal) {
            return response()->json([]);
        }

        $ayats = Ayat::where('pasal_id', $pasalId)
            ->orderByRaw('CAST(ayat AS UNSIGNED)')
            ->get(['id', 'ayat', 'firman']);

        return response()->json($ayats);
    }

    /**
     * Map selected ayat IDs (new table) back to legacy ayat_referensis IDs
     */
    private function mapAyatIdsToLegacy(array $ayatIds): array
    {
        $legacyIds = [];

        foreach ($ayatIds as $ayatId) {
            $ayat = Ayat::with('pasal.kitab')->find($ayatId);
            if (!$ayat || !$ayat->pasal || !$ayat->pasal->kitab) {
                continue;
            }

            if ($ayat->ayat_referensi_id) {
                $legacyIds[] = $ayat->ayat_referensi_id;
                continue;
            }

            // Create legacy row if missing, then map
            $legacyId = AyatReferensi::create([
                'kitab' => $ayat->pasal->kitab->nama,
                'pasal' => $ayat->pasal->nomor,
                'ayat' => $ayat->ayat,
                'firman' => $ayat->firman,
            ])->id_ayat_referensi;

            // persist mapping
            $ayat->update(['ayat_referensi_id' => $legacyId]);
            $legacyIds[] = $legacyId;
        }

        return $legacyIds;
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
            'ayat_referensi.*' => 'exists:ayats,id',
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
            $ayatRefIds = $this->mapAyatIdsToLegacy($validated['ayat_referensi']);
            $khotbah->ayatReferensis()->sync($ayatRefIds);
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

    /**
     * API: Add ayat range to khotbah (via AJAX from form)
     */
    public function addAyatRange(Request $request, Khotbah $khotbah)
    {
        try {
            $validated = $request->validate([
                'kitab' => 'required|string',
                'pasal' => 'required|integer|min:1',
                'ayat_mulai' => 'required|integer|min:1',
                'ayat_selesai' => 'nullable|integer|min:1',
            ]);

            \Log::info("GembalaKhotbah::addAyatRange - Khotbah {$khotbah->id_khotbah}, Kitab: {$validated['kitab']}, Pasal: {$validated['pasal']}, Ayat: {$validated['ayat_mulai']}-{$validated['ayat_selesai']}");

            $result = \App\Services\AyatReferensiService::addRange(
                $khotbah,
                $validated['kitab'],
                $validated['pasal'],
                $validated['ayat_mulai'],
                $validated['ayat_selesai'] ?? $validated['ayat_mulai']
            );

            \Log::info("GembalaKhotbah::addAyatRange Result: " . json_encode($result));

            return response()->json($result, $result['success'] ? 200 : 400);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error("GembalaKhotbah::addAyatRange Validation Error: " . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . json_encode($e->errors()),
            ], 422);
        } catch (\Exception $e) {
            \Log::error("GembalaKhotbah::addAyatRange Exception: {$e->getMessage()}", ['exception' => $e]);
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
                'ayat' => 'required|integer',
            ]);

            \Log::info("GembalaKhotbah::removeAyat - Khotbah {$khotbah->id_khotbah}, {$validated['kitab']} {$validated['pasal']}:{$validated['ayat']}");

            $success = \App\Services\AyatReferensiService::remove(
                $khotbah,
                $validated['kitab'],
                $validated['pasal'],
                $validated['ayat']
            );

            return response()->json([
                'success' => $success,
                'message' => $success ? 'Ayat berhasil dihapus.' : 'Ayat tidak ditemukan.',
            ]);
        } catch (\Exception $e) {
            \Log::error("GembalaKhotbah::removeAyat Exception: {$e->getMessage()}", ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: Get current ayat referensi for khotbah
     */
    public function getAyatList(Khotbah $khotbah)
    {
        $grouped = \App\Services\AyatReferensiService::getForKhotbah($khotbah);

        return response()->json([
            'success' => true,
            'data' => $grouped,
        ]);
    }
}
