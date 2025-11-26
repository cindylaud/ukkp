<?php

namespace App\Http\Controllers\Gembala;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\RiwayatValidasi;
use App\Models\AyatReferensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidationController extends Controller
{
    /**
     * Tampilkan form validasi khotbah (sebagai JSON untuk modal)
     */
    public function show(Khotbah $khotbah)
    {
        $khotbah->load(['ayatReferensis', 'statusKhotbah']);
        
        return response()->json([
            'khotbah' => $khotbah,
            'ayat_referensi' => $khotbah->ayatReferensis
        ]);
    }

    /**
     * Simpan validasi gembala
     */
    public function store(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'transkrip_final' => 'nullable|string',
            'ringkasan_final' => 'nullable|string',
            'keputusan' => 'required|in:setuju,edit',
            'catatan' => 'nullable|string',
            'ayat_referensi' => 'nullable|array',
            'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi'
        ]);

        // Update transkrip dan ringkasan jika ada edit
        if ($validated['keputusan'] === 'edit') {
            $khotbah->update([
                'transkrip_final' => $validated['transkrip_final'] ?? $khotbah->transkrip_awal,
                'ringkasan_final' => $validated['ringkasan_final'] ?? $khotbah->ringkasan_awal,
            ]);
        }

        // Simpan ayat referensi jika ada
        if (!empty($validated['ayat_referensi'])) {
            $khotbah->ayatReferensis()->sync($validated['ayat_referensi']);
        }

        // Catat riwayat validasi
        RiwayatValidasi::create([
            'id_khotbah' => $khotbah->id_khotbah,
            'id_user' => Auth::id(),
            'catatan' => $validated['catatan'] ?? ($validated['keputusan'] === 'setuju' ? 'Disetujui' : 'Direvisi'),
        ]);

        // Update status khotbah
        if ($validated['keputusan'] === 'setuju') {
            // Cari status "Dipublikasikan"
            $statusPublish = \App\Models\StatusKhotbah::where('nama_status', 'Dipublikasikan')->first();
            if ($statusPublish) {
                $khotbah->update(['id_status_khotbah' => $statusPublish->id_status_khotbah]);
            }
        } else {
            // Status "Revisi" atau tetap "Menunggu Gembala"
            $statusRevisi = \App\Models\StatusKhotbah::where('nama_status', 'Revisi')->first();
            if ($statusRevisi) {
                $khotbah->update(['id_status_khotbah' => $statusRevisi->id_status_khotbah]);
            }
        }

        return redirect()->route('gembala.dashboard')->with('success', 'Validasi berhasil disimpan.');
    }

    /**
     * API: Ambil daftar pasal berdasarkan kitab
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
     * API: Ambil daftar ayat berdasarkan kitab dan pasal
     */
    public function getAyat($kitab, $pasal)
    {
        $ayatList = AyatReferensi::where('kitab', $kitab)
            ->where('pasal', $pasal)
            ->orderBy('ayat')
            ->get(['id_ayat_referensi', 'ayat', 'firman']);

        return response()->json($ayatList);
    }
}
