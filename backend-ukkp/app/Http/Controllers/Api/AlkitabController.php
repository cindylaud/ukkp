<?php

namespace App\Http\Controllers\Api;

use App\Models\AyatReferensi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AlkitabController extends Controller
{
    /**
     * GET /api/alkitab/kitab
     * Return daftar kitab unik dari ayat_referensis
     */
    public function getKitab()
    {
        $kitabs = AyatReferensi::select('kitab')
            ->distinct()
            ->orderBy('kitab')
            ->pluck('kitab')
            ->toArray();

        return response()->json($kitabs);
    }

    /**
     * GET /api/alkitab/pasal?kitab=Mat
     * Return daftar pasal untuk kitab tertentu
     */
    public function getPasal(Request $request)
    {
        $kitab = $request->query('kitab');

        if (!$kitab) {
            return response()->json([], 400);
        }

        $pasals = AyatReferensi::where('kitab', $kitab)
            ->select('pasal')
            ->distinct()
            ->orderByRaw('CAST(pasal AS UNSIGNED)')
            ->pluck('pasal')
            ->toArray();

        return response()->json($pasals);
    }

    /**
     * GET /api/alkitab/ayat?kitab=Mat&pasal=1
     * Return daftar ayat (HANYA ANGKA, TANPA firman) untuk kitab+pasal tertentu
     */
    public function getAyat(Request $request)
    {
        $kitab = $request->query('kitab');
        $pasal = $request->query('pasal');

        if (!$kitab || !$pasal) {
            return response()->json([], 400);
        }

        $ayats = AyatReferensi::where('kitab', $kitab)
            ->where('pasal', $pasal)
            ->select('ayat')
            ->distinct()
            ->orderByRaw('CAST(ayat AS UNSIGNED)')
            ->pluck('ayat')
            ->toArray();

        return response()->json($ayats);
    }

    /**
     * GET /api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=1&ayat_selesai=5
     * Return gabungan teks firman untuk preview
     * ayat_selesai optional → default = ayat_mulai
     */
    public function getFirman(Request $request)
    {
        $kitab = $request->query('kitab');
        $pasal = $request->query('pasal');
        $ayatMulai = $request->query('ayat_mulai');
        $ayatSelesai = $request->query('ayat_selesai', $ayatMulai);

        if (!$kitab || !$pasal || !$ayatMulai) {
            return response()->json([
                'firman' => '',
                'range' => '',
            ], 400);
        }

        // Validasi: selesai >= mulai
        if ($ayatSelesai < $ayatMulai) {
            $ayatSelesai = $ayatMulai;
        }

        // Query gabungan firman
        $ayats = AyatReferensi::where('kitab', $kitab)
            ->where('pasal', $pasal)
            ->whereRaw('CAST(ayat AS UNSIGNED) >= ?', [$ayatMulai])
            ->whereRaw('CAST(ayat AS UNSIGNED) <= ?', [$ayatSelesai])
            ->orderByRaw('CAST(ayat AS UNSIGNED)')
            ->get(['ayat', 'firman']);

        // Gabungkan firman dengan separator
        $firmanGabung = $ayats->map(function ($a) {
            return "[" . $a->ayat . "] " . trim($a->firman);
        })->implode("\n\n");

        // Format range untuk label
        $rangeLabel = $ayatMulai;
        if ($ayatSelesai > $ayatMulai) {
            $rangeLabel .= "–" . $ayatSelesai;
        }

        return response()->json([
            'firman' => $firmanGabung,
            'range' => $rangeLabel,
            'count' => $ayats->count(),
        ]);
    }
}
