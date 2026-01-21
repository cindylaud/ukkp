<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\Kesaksian;
use App\Models\StatusKhotbah;
use App\Models\User;
use App\Models\ReviewKesaksian;

class PageController extends Controller
{
    public function landing()
    {
        $publishedKhotbah = Khotbah::where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI);

        $totalKhotbah = $publishedKhotbah->count();
        $totalKesaksian = Kesaksian::where('id_status_kesaksian', 1)->count();
        $totalJemaat = User::where('role', 'jemaat')->count();

        $latestKhotbah = Khotbah::where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI)
            ->orderByDesc('tanggal_khotbah')
            ->orderByDesc('id_khotbah')
            ->select([
                'id_khotbah',
                'judul',
                'nama_pengkhotbah',
                'tanggal_khotbah',
                'ringkasan_final',
                'ringkasan_awal',
            ])
            ->limit(6)
            ->get();

        $latestKesaksian = Kesaksian::with([
                'user:id_user,username,nama',
                'panduan:id_kesaksian,kondisi_sebelum,perjumpaan,kehidupan_sesudah',
            ])
            ->select([
                'id_kesaksian',
                'judul',
                'id_user',
                'anonim',
                'tipe_penulisan',
                'id_status_kesaksian',
            ])
            ->where('id_status_kesaksian', 1)
            ->orderByDesc('id_kesaksian')
            ->limit(6)
            ->get()
            ->map(function ($kesaksian) {
                // Use helper to generate clean excerpt
                $kesaksian->excerpt = \App\Helpers\AuthorDisplayHelper::kesaksianExcerpt($kesaksian, 140);
                return $kesaksian;
            });

        return view('landing', [
            'totalKhotbah' => $totalKhotbah,
            'totalKesaksian' => $totalKesaksian,
            'totalJemaat' => $totalJemaat,
            'latestKhotbah' => $latestKhotbah,
            'latestKesaksian' => $latestKesaksian,
        ]);
    }

    public function showKhotbahGuest(Khotbah $khotbah)
    {
        // Only show published khotbah
        if ($khotbah->id_status_khotbah != StatusKhotbah::DIPUBLIKASI) {
            abort(404);
        }

        $khotbah->load(['topiks', 'ayatReferensis']);

        return view('landing.khotbah_show', compact('khotbah'));
    }

    public function showKesaksianGuest(Kesaksian $kesaksian)
    {
        // Only show published kesaksian
        if ($kesaksian->id_status_kesaksian != 1) {
            abort(404);
        }

        $kesaksian->load(['user', 'panduan', 'kategoris']);
        
        // Load comments (non-null komentar entries from reviews)
        $comments = ReviewKesaksian::with('user')
            ->where('id_kesaksian', $kesaksian->id_kesaksian)
            ->whereNotNull('komentar')
            ->latest('created_at')
            ->get();

        return view('landing.kesaksian_show', compact('kesaksian', 'comments'));
    }
}
