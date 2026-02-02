<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\Kesaksian;
use App\Models\StatusKhotbah;
use App\Models\ReviewKesaksian;
use App\Services\ActivityService;
use App\Http\Controllers\Jemaat\KhotbahListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        // KPI untuk admin dashboard
        $menungguGembala = Khotbah::where('id_status_khotbah', StatusKhotbah::EDIT_ADMIN)->count();

        $perluRevisi = Khotbah::where('id_status_khotbah', StatusKhotbah::VALIDASI_GEMBALA)->count();

        // Kesaksian yang dilaporkan (status 2) - perlu moderasi
        $kesaksianBaru = Kesaksian::where('id_status_kesaksian', 2)->count();

        // Daftar kesaksian yang dilaporkan untuk ditampilkan
        $reportedKesaksian = Kesaksian::with(['user', 'statusKesaksian'])
            ->where('id_status_kesaksian', 2)
            ->withCount('reports')
            ->orderByDesc('id_kesaksian')
            ->limit(10)
            ->get();

        // Daftar kesaksian terbaru (semua status) untuk moderasi - 5 hari terakhir
        $latestKesaksian = Kesaksian::with(['user', 'statusKesaksian'])
            ->withCount('reports')
            ->where('created_at', '>=', now()->subDays(5))
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Daftar khotbah yang menunggu validasi (belum ada di review gembala)
        $pendingKhotbah = Khotbah::with('statusKhotbah')
            ->where('id_status_khotbah', StatusKhotbah::EDIT_ADMIN)
            ->orderByDesc('tanggal_khotbah')
            ->limit(10)
            ->get();

        // Riwayat validasi terbaru dari gembala - 5 hari terakhir
        $riwayatValidasi = \App\Models\RiwayatValidasi::with(['khotbah', 'user'])
            ->where('tanggal_validasi', '>=', now()->subDays(5))
            ->orderByDesc('tanggal_validasi')
            ->limit(10)
            ->get();

        // === Widget Komentar Terbaru (HANYA dari kesaksian) ===
        // Ambil komentar terbaru dari kesaksian saja
        $latestComments = ReviewKesaksian::with(['kesaksian', 'user'])
            ->komentar()
            ->aktif()
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function ($review) {
                return [
                    'id_review' => $review->id_review,
                    'user_name' => $review->user?->nama ?? 'User',
                    'kesaksian_title' => $review->kesaksian?->judul ?? 'Kesaksian tidak tersedia',
                    'kesaksian_id' => $review->kesaksian?->id_kesaksian,
                    'comment' => $review->komentar ?? '',
                    'created_at' => $review->created_at,
                    'tanggal_formatted' => $review->created_at ? $review->created_at->format('d M Y, H:i') : '-',
                    'detail_route' => route('admin.review-kesaksian.show', $review->id_review),
                ];
            });

        return view('admin.dashboard', compact(
            'menungguGembala',
            'perluRevisi',
            'kesaksianBaru',
            'reportedKesaksian',
            'latestKesaksian',
            'pendingKhotbah',
            'riwayatValidasi',
            'latestComments'
        ));
    }

    public function gembala()
    {
        $user = Auth::user();

        // Total khotbah (gembala bisa lihat semua)
        $myKhotbah = Khotbah::count();

        // Khotbah menunggu validasi (status = EDIT_ADMIN)
        $menungguValidasi = Khotbah::where('id_status_khotbah', StatusKhotbah::EDIT_ADMIN)->count();

        // Khotbah sudah dipublikasi
        $published = Khotbah::where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI)->count();

        // Daftar khotbah yang menunggu validasi
        $pendingKhotbah = Khotbah::with('statusKhotbah')
            ->where('id_status_khotbah', StatusKhotbah::EDIT_ADMIN)
            ->orderByDesc('tanggal_khotbah')
            ->limit(10)
            ->get();

        // Riwayat validasi terbaru oleh semua gembala
        $riwayatValidasi = \App\Models\RiwayatValidasi::with(['khotbah', 'user'])
            ->whereHas('khotbah', function ($q) {
                $q->where('id_status_khotbah', StatusKhotbah::VALIDASI_GEMBALA);
            })
            ->orderByDesc('tanggal_validasi')
            ->limit(10)
            ->get();

        return view('gembala.dashboard', compact(
            'myKhotbah',
            'menungguValidasi',
            'published',
            'pendingKhotbah',
            'riwayatValidasi'
        ));
    }

    public function jemaat()
    {
        $user = Auth::user();

        // Get real statistics from list controllers
        $khotbahStats = KhotbahListController::getStats($user->id_user);

        $belumDibaca = $khotbahStats['belumDibaca'] ?? 0;
        $sudahDibaca = $khotbahStats['sudahDibaca'] ?? 0;
        $kesaksianSayaCount = Kesaksian::where('id_user', $user->id_user)->count();

        // ============================================================
        // KONTEN UTAMA DASHBOARD JEMAAT
        // ============================================================

        // 1. KHOTBAH POPULER: Berdasarkan LIKE (interaksi jemaat)
        // Urutkan dari yang paling banyak di-like, hanya yang sudah dipublikasi
        $popularKhotbah = Khotbah::with(['topiks'])
            ->where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI)
            ->withCount(['likes']) // Count berdasarkan like saja
            ->orderByDesc('likes_count')
            ->limit(2)
            ->get();

        // 2. KESAKSIAN TERBARU: Berdasarkan waktu, hanya yang sudah dipublikasi
        $latestKesaksian = Kesaksian::with(['user:id_user,username,nama'])
            ->whereHas('statusKesaksian', function ($q) {
                $q->where('nama_status', 'Dipublikasikan');
            })
            ->withCount(['likes'])
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        // ============================================================
        // STATISTIK PENGGUNA (untuk referensi, tidak ditampilkan di dashboard)
        // ============================================================
        $stats = [
            'total_khotbah_disukai' => \App\Models\LikeKhotbah::where('id_user', $user->id_user)->count(),
            'total_khotbah_bookmark' => \App\Models\BookmarkKhotbah::where('id_user', $user->id_user)->count(),
            'total_khotbah_selesai' => \App\Models\DoneKhotbah::where('id_user', $user->id_user)->count(),
            'total_refleksi' => \App\Models\Refleksi::where('id_user', $user->id_user)->count(),
            'total_kesaksian_ditulis' => \App\Models\Kesaksian::where('id_user', $user->id_user)->count(),
            'total_kesaksian_disukai' => \App\Models\LikeKesaksian::where('id_user', $user->id_user)->count(),
        ];

        // Aktivitas terbaru pengguna (refleksi, like, bookmark, selesai)
        $activityService = app(ActivityService::class);
        $recentActivities = $activityService->aggregate([
            // Refleksi per khotbah (ambil aktivitas terbaru per khotbah)
            fn() => \App\Models\Refleksi::with('khotbah')
                ->where('id_user', $user->id_user)
                ->select('id_khotbah', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn($r) => $r->khotbah && $r->created_at)
                ->map(fn($r) => [
                    'type' => 'refleksi',
                    'title' => 'Menulis refleksi',
                    'subject' => $r->khotbah->judul,
                    'text' => 'Menulis refleksi ' . $r->khotbah->judul,
                    'khotbah' => $r->khotbah,
                    'created_at' => $r->created_at,
                ])
                ->all(),

            // Like khotbah (distinct per khotbah)
            fn() => \App\Models\LikeKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->select('id_khotbah', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn($l) => $l->khotbah && $l->created_at)
                ->map(fn($l) => [
                    'type' => 'like',
                    'title' => 'Menyukai khotbah',
                    'subject' => $l->khotbah->judul,
                    'text' => 'Menyukai khotbah ' . $l->khotbah->judul,
                    'khotbah' => $l->khotbah,
                    'created_at' => $l->created_at,
                ])
                ->all(),

            // Bookmark khotbah (distinct per khotbah)
            fn() => \App\Models\BookmarkKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->select('id_khotbah', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn($b) => $b->khotbah && $b->created_at)
                ->map(fn($b) => [
                    'type' => 'bookmark',
                    'title' => 'Menyimpan khotbah',
                    'subject' => $b->khotbah->judul,
                    'text' => 'Menyimpan khotbah ' . $b->khotbah->judul,
                    'khotbah' => $b->khotbah,
                    'created_at' => $b->created_at,
                ])
                ->all(),

            // Selesai khotbah (distinct per khotbah, pakai kolom selesai)
            fn() => \App\Models\DoneKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->whereNotNull('selesai')
                ->select('id_khotbah', DB::raw('MAX(selesai) as selesai'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(selesai)'))
                ->limit(15)
                ->get()
                ->filter(fn($d) => $d->khotbah && $d->selesai)
                ->map(fn($d) => [
                    'type' => 'done',
                    'title' => 'Menyelesaikan khotbah',
                    'subject' => $d->khotbah->judul,
                    'text' => 'Menyelesaikan khotbah ' . $d->khotbah->judul,
                    'khotbah' => $d->khotbah,
                    'created_at' => $d->selesai,
                ])
                ->all(),

            // Share khotbah
            fn() => \App\Models\ShareKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->orderByDesc('tanggal_bagi')
                ->limit(15)
                ->get()
                ->filter(fn($s) => $s->khotbah && $s->tanggal_bagi)
                ->map(fn($s) => [
                    'type' => 'share_khotbah',
                    'title' => 'Membagikan khotbah',
                    'subject' => $s->khotbah->judul,
                    'text' => 'Membagikan khotbah ' . $s->khotbah->judul,
                    'khotbah' => $s->khotbah,
                    'created_at' => $s->tanggal_bagi,
                ])
                ->all(),

            // Menulis kesaksian (distinct per kesaksian)
            fn() => \App\Models\Kesaksian::query()
                ->where('id_user', $user->id_user)
                ->select('id_kesaksian', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_kesaksian')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn($k) => $k->id_kesaksian && $k->created_at)
                ->map(function ($k) {
                    // Ambil model lengkap untuk judul + dipakai blade (->judul)
                    $kesaksian = \App\Models\Kesaksian::find($k->id_kesaksian);

                    return [
                        'type' => 'kesaksian_create',
                        'title' => 'Menulis kesaksian',
                        'subject' => $kesaksian?->judul,
                        'text' => $kesaksian ? ('Menulis kesaksian ' . $kesaksian->judul) : null,
                        'kesaksian' => $kesaksian,
                        'created_at' => $k->created_at,
                    ];
                })
                ->filter(fn($a) => $a['kesaksian']) // pastikan ada modelnya
                ->all(),

            // Laporan kesaksian (distinct per kesaksian)
            fn() => \App\Models\ReviewKesaksian::with('kesaksian')
                ->where('id_user', $user->id_user)
                ->whereNotNull('laporan')
                ->select('id_kesaksian', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_kesaksian')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn($r) => $r->kesaksian && $r->created_at)
                ->map(fn($r) => [
                    'type' => 'report_kesaksian',
                    'title' => 'Melaporkan kesaksian',
                    'subject' => $r->kesaksian->judul,
                    'text' => 'Melaporkan kesaksian ' . $r->kesaksian->judul,
                    'kesaksian' => $r->kesaksian,
                    'created_at' => $r->created_at,
                ])
                ->all(),

            // Like kesaksian
            fn() => \App\Models\LikeKesaksian::with('kesaksian')
                ->where('id_user', $user->id_user)
                ->select('id_kesaksian', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_kesaksian')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn($l) => $l->kesaksian && $l->created_at)
                ->map(fn($l) => [
                    'type' => 'kesaksian_like',
                    'title' => 'Menyukai kesaksian',
                    'subject' => $l->kesaksian->judul,
                    'text' => 'Menyukai kesaksian ' . $l->kesaksian->judul,
                    'kesaksian' => $l->kesaksian,
                    'created_at' => $l->created_at,
                ])
                ->all(),

            // Share kesaksian
            fn() => \App\Models\ShareKesaksian::with('kesaksian')
                ->where('id_user', $user->id_user)
                ->orderByDesc('tanggal_bagi')
                ->limit(15)
                ->get()
                ->filter(fn($s) => $s->kesaksian && $s->tanggal_bagi)
                ->map(fn($s) => [
                    'type' => 'kesaksian_share',
                    'title' => 'Membagikan kesaksian',
                    'subject' => $s->kesaksian->judul,
                    'text' => 'Membagikan kesaksian ' . $s->kesaksian->judul,
                    'kesaksian' => $s->kesaksian,
                    'created_at' => $s->tanggal_bagi,
                ])
                ->all(),
        ], 10);

        // Statistik aktivitas
        $stats = [
            'total_khotbah_disukai' => \App\Models\LikeKhotbah::where('id_user', $user->id_user)->count(),
            'total_khotbah_bookmark' => \App\Models\BookmarkKhotbah::where('id_user', $user->id_user)->count(),
            'total_khotbah_selesai' => \App\Models\DoneKhotbah::where('id_user', $user->id_user)->count(),
            'total_refleksi' => \App\Models\Refleksi::where('id_user', $user->id_user)->count(),
            'total_kesaksian_ditulis' => \App\Models\Kesaksian::where('id_user', $user->id_user)->count(),
            'total_kesaksian_disukai' => \App\Models\LikeKesaksian::where('id_user', $user->id_user)->count(),
        ];

        return view('jemaat.dashboard', compact(
            'belumDibaca',
            'sudahDibaca',
            'kesaksianSayaCount',
            'popularKhotbah',
            'latestKesaksian',
            'recentActivities',
            'stats'
        ));
    }
}
