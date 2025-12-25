<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\Kesaksian;
use App\Models\StatusKhotbah;
use App\Services\ActivityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        
        // Total khotbah yang bisa diakses
        $totalKhotbah = Khotbah::where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI)->count();
        
        // Khotbah yang sudah selesai dibaca
        $khotbahSelesai = $user->doneKhotbahs()->count();
        
    // Kesaksian yang sudah ditulis
    $myKesaksian = $user->kesaksians()->count();

        // Khotbah terbaru (dipublikasikan)
        $latestKhotbah = Khotbah::with(['topiks'])
            ->where('id_status_khotbah', StatusKhotbah::DIPUBLIKASI)
            ->orderByDesc('tanggal_khotbah')
            ->limit(5)
            ->get();

        // Kesaksian populer: urut berdasarkan jumlah like terbanyak, sembunyikan yang like = 0
        // Include kesaksian dengan status "Dipublikasikan" atau NULL (belum punya status)
        $popularKesaksian = Kesaksian::with(['user'])
            ->where(function($q) {
                $q->whereHas('statusKesaksian', function($sq) {
                    $sq->where('nama_status', 'Dipublikasikan');
                })->orWhereNull('id_status_kesaksian');
            })
            ->withCount(['likes'])
            // Filter harus pakai having karena likes_count adalah alias agregat
            ->having('likes_count', '>', 0)
            ->orderByDesc('likes_count')
            ->limit(5)
            ->get();

        // Aktivitas terbaru pengguna (refleksi, like, bookmark, selesai)
        $activityService = app(ActivityService::class);
        $recentActivities = $activityService->aggregate([
            // Provider 1: Refleksi khotbah
            fn () => \App\Models\Refleksi::with('khotbah')
                ->where('id_user', $user->id_user)
                ->orderByDesc('created_at')
                ->limit(50)
                ->get()
                ->map(function ($r) {
                    return [
                        'type' => 'refleksi',
                        'title' => 'Menulis refleksi',
                        'khotbah' => $r->khotbah,
                        'created_at' => $r->created_at,
                    ];
                })
                ->all(),

            // Provider 2: Like khotbah
            fn () => \App\Models\LikeKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->orderByDesc('created_at')
                ->limit(50)
                ->get()
                ->filter(fn ($l) => $l->khotbah)
                ->map(function ($l) {
                    return [
                        'type' => 'like',
                        'title' => 'Menyukai khotbah',
                        'khotbah' => $l->khotbah,
                        'created_at' => $l->created_at ?? now(),
                    ];
                })
                ->all(),

            // Provider 3: Like kesaksian
            fn () => \App\Models\LikeKesaksian::with('kesaksian')
                ->where('id_user', $user->id_user)
                ->orderByDesc('created_at')
                ->limit(50)
                ->get()
                ->filter(fn ($l) => $l->kesaksian)
                ->map(function ($l) {
                    return [
                        'type' => 'like_kesaksian',
                        'title' => 'Menyukai kesaksian',
                        'kesaksian' => $l->kesaksian,
                        'created_at' => $l->created_at ?? now(),
                    ];
                })
                ->all(),

            // Provider 4: Bookmark khotbah
            fn () => \App\Models\BookmarkKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->orderByDesc('created_at')
                ->limit(50)
                ->get()
                ->filter(fn ($b) => $b->khotbah)
                ->map(function ($b) {
                    return [
                        'type' => 'bookmark',
                        'title' => 'Menyimpan khotbah',
                        'khotbah' => $b->khotbah,
                        'created_at' => $b->created_at ?? now(),
                    ];
                })
                ->all(),

            // Provider 5: Selesai membaca khotbah
            fn () => \App\Models\DoneKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->whereNotNull('selesai')
                ->orderByDesc('selesai')
                ->limit(50)
                ->get()
                ->filter(fn ($d) => $d->khotbah)
                ->map(function ($d) {
                    return [
                        'type' => 'done',
                        'title' => 'Menyelesaikan khotbah',
                        'khotbah' => $d->khotbah,
                        'created_at' => $d->selesai,
                    ];
                })
                ->all(),

            // Provider 6: Mulai membaca khotbah (yang belum selesai)
            fn () => \App\Models\DoneKhotbah::with('khotbah')
                ->where('id_user', $user->id_user)
                ->whereNull('selesai')
                ->orderByDesc('mulai')
                ->limit(50)
                ->get()
                ->filter(fn ($d) => $d->khotbah)
                ->map(function ($d) {
                    return [
                        'type' => 'start',
                        'title' => 'Mulai membaca khotbah',
                        'khotbah' => $d->khotbah,
                        'created_at' => $d->mulai,
                    ];
                })
                ->all(),

            // Provider 7: Report kesaksian
            fn () => \App\Models\ReviewKesaksian::with('kesaksian')
                ->where('id_user', $user->id_user)
                ->whereNotNull('laporan')
                ->orderByDesc('created_at')
                ->limit(50)
                ->get()
                ->filter(fn ($r) => $r->kesaksian)
                ->map(function ($r) {
                    return [
                        'type' => 'report_kesaksian',
                        'title' => 'Melaporkan kesaksian',
                        'kesaksian' => $r->kesaksian,
                        'created_at' => $r->created_at ?? now(),
                    ];
                })
                ->all(),

            // Provider 8: Buat kesaksian
            fn () => \App\Models\Kesaksian::where('id_user', $user->id_user)
                ->orderByDesc('created_at')
                ->limit(50)
                ->get()
                ->map(function ($k) {
                    return [
                        'type' => 'save_kesaksian',
                        'title' => 'Menyimpan kesaksian',
                        'kesaksian' => $k,
                        'created_at' => $k->created_at,
                    ];
                })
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
            'latestKhotbah',
            'popularKesaksian',
            'recentActivities',
            'stats'
        ));
    }
}
