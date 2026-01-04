<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\Kesaksian;
use App\Models\StatusKhotbah;
use App\Services\ActivityService;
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

        // Kesaksian yang berstatus 'baru'
        $kesaksianBaru = Kesaksian::whereHas('statusKesaksian', function($q) {
            $q->where('nama_status', 'baru');
        })->count();

        // Daftar khotbah yang menunggu validasi (belum ada di review gembala)
        $pendingKhotbah = Khotbah::with('statusKhotbah')
            ->where('id_status_khotbah', StatusKhotbah::EDIT_ADMIN)
            ->orderByDesc('tanggal_khotbah')
            ->limit(10)
            ->get();

        // Riwayat validasi terbaru dari gembala
        $riwayatValidasi = \App\Models\RiwayatValidasi::with(['khotbah', 'user'])
            ->orderByDesc('tanggal_validasi')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('menungguGembala', 'perluRevisi', 'kesaksianBaru', 'pendingKhotbah', 'riwayatValidasi'));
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
        
        // Total khotbah yang bisa diakses (yang sudah dipublikasi)
        $totalKhotbah = Khotbah::where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI)->count();
        
        // Khotbah yang sudah selesai dibaca
        $khotbahSelesai = $user->doneKhotbahs()->count();
        
        // Kesaksian yang sudah ditulis
        $myKesaksian = $user->kesaksians()->count();

        // ============================================================
        // KONTEN UTAMA DASHBOARD JEMAAT
        // ============================================================

        // 1. KHOTBAH POPULER: Berdasarkan LIKE (interaksi jemaat)
        // Urutkan dari yang paling banyak di-like, hanya yang sudah dipublikasi
        $popularKhotbah = Khotbah::with(['topiks'])
            ->where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI)
            ->withCount(['likes']) // Count berdasarkan like saja
            ->orderByDesc('likes_count')
            ->limit(3)
            ->get();

        // 2. KESAKSIAN TERBARU: Berdasarkan waktu, hanya yang sudah dipublikasi
        $latestKesaksian = Kesaksian::with(['user'])
            ->whereHas('statusKesaksian', function($q) {
                $q->where('nama_status', 'Dipublikasikan');
            })
            ->withCount(['likes'])
            ->orderByDesc('created_at')
            ->limit(6)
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
            fn () => \App\Models\Refleksi::with('khotbah')
                ->where('id_user', $user->id_user)
                ->select('id_khotbah', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn ($r) => $r->khotbah && $r->created_at)
                ->map(fn ($r) => [
                    'type' => 'refleksi',
                    'title' => 'Menulis refleksi',
                    'khotbah' => $r->khotbah,
                    'created_at' => $r->created_at,
                ])
                ->all(),

            // Like khotbah (distinct per khotbah)
            fn () => \App\Models\LikeKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->select('id_khotbah', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn ($l) => $l->khotbah && $l->created_at)
                ->map(fn ($l) => [
                    'type' => 'like',
                    'title' => 'Menyukai khotbah',
                    'khotbah' => $l->khotbah,
                    'created_at' => $l->created_at,
                ])
                ->all(),

            // Bookmark khotbah (distinct per khotbah)
            fn () => \App\Models\BookmarkKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->select('id_khotbah', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn ($b) => $b->khotbah && $b->created_at)
                ->map(fn ($b) => [
                    'type' => 'bookmark',
                    'title' => 'Menyimpan khotbah',
                    'khotbah' => $b->khotbah,
                    'created_at' => $b->created_at,
                ])
                ->all(),

            // Selesai khotbah (distinct per khotbah, pakai kolom selesai)
            fn () => \App\Models\DoneKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->whereNotNull('selesai')
                ->select('id_khotbah', DB::raw('MAX(selesai) as selesai'))
                ->groupBy('id_khotbah')
                ->orderByDesc(DB::raw('MAX(selesai)'))
                ->limit(15)
                ->get()
                ->filter(fn ($d) => $d->khotbah && $d->selesai)
                ->map(fn ($d) => [
                    'type' => 'done',
                    'title' => 'Menyelesaikan khotbah',
                    'khotbah' => $d->khotbah,
                    'created_at' => $d->selesai,
                ])
                ->all(),

            // Laporan kesaksian (distinct per kesaksian)
            fn () => \App\Models\ReviewKesaksian::with('kesaksian')
                ->where('id_user', $user->id_user)
                ->whereNotNull('laporan')
                ->select('id_kesaksian', DB::raw('MAX(created_at) as created_at'))
                ->groupBy('id_kesaksian')
                ->orderByDesc(DB::raw('MAX(created_at)'))
                ->limit(15)
                ->get()
                ->filter(fn ($r) => $r->kesaksian && $r->created_at)
                ->map(fn ($r) => [
                    'type' => 'report_kesaksian',
                    'title' => 'Melaporkan kesaksian',
                    'kesaksian' => $r->kesaksian,
                    'created_at' => $r->created_at,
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
            'totalKhotbah',
            'khotbahSelesai',
            'myKesaksian',
            'popularKhotbah',
            'latestKesaksian',
            'recentActivities',
            'stats'
        ));
    }
}
