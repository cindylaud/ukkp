<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Khotbah;
use App\Models\Kesaksian;
use App\Models\UserKhotbah;

/**
 * CONTOH QUERY ELOQUENT untuk Dashboard Jemaat
 * 
 * File ini adalah REFERENSI untuk implementasi query data statistik
 * yang dibutuhkan di dashboard jemaat.
 */
class JemaatDashboardController_QUERY_EXAMPLE extends Controller
{
    /**
     * Contoh implementasi query untuk dashboard jemaat
     */
    public function index()
    {
        $user = Auth::user();
        
        // 1. QUERY KHOTBAH BELUM DIBACA
        // Ambil khotbah yang statusnya published dan belum ada di user_khotbah
        // atau ada di user_khotbah tapi status bukan 'done'
        $khotbahBelum = Khotbah::where('status', 'published')
            ->whereDoesntHave('userKhotbahs', function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->where('status', 'done');
            })
            ->count();
        
        // 2. QUERY KHOTBAH SUDAH DIBACA
        // Ambil khotbah yang sudah selesai dibaca (status = 'done')
        $khotbahSelesai = UserKhotbah::where('user_id', $user->id)
            ->where('status', 'done')
            ->count();
        
        // 3. QUERY KESAKSIAN USER
        // Ambil kesaksian yang ditulis oleh user yang sedang login
        $myKesaksian = Kesaksian::where('user_id', $user->id)->count();
        
        // 4. QUERY KHOTBAH TERBARU (untuk section "Khotbah Terbaru")
        $latestKhotbah = Khotbah::where('status', 'published')
            ->with(['topiks', 'pengkhotbah'])
            ->orderBy('tanggal_khotbah', 'desc')
            ->take(5)
            ->get();
        
        // 5. QUERY KESAKSIAN POPULER (berdasarkan likes)
        $popularKesaksian = Kesaksian::where('status', 'approved')
            ->withCount('likes')
            ->with('user')
            ->orderBy('likes_count', 'desc')
            ->take(5)
            ->get();
        
        // 6. QUERY AKTIVITAS TERBARU USER
        $recentActivities = $this->getRecentActivities($user->id);
        
        // Total khotbah yang tersedia
        $totalKhotbah = Khotbah::where('status', 'published')->count();
        
        return view('jemaat.dashboard', compact(
            'khotbahBelum',
            'khotbahSelesai',
            'myKesaksian',
            'totalKhotbah',
            'latestKhotbah',
            'popularKesaksian',
            'recentActivities'
        ));
    }
    
    /**
     * QUERY untuk aktivitas terbaru user
     * Menggabungkan berbagai aktivitas dari relasi user
     */
    private function getRecentActivities($userId)
    {
        $activities = [];
        
        // Aktivitas refleksi
        $refleksis = \DB::table('refleksis')
            ->where('user_id', $userId)
            ->select('created_at', \DB::raw("'refleksi' as type"), 'khotbah_id')
            ->latest('created_at')
            ->take(10);
        
        // Aktivitas like khotbah
        $likes = \DB::table('like_khotbahs')
            ->where('user_id', $userId)
            ->select('created_at', \DB::raw("'like' as type"), 'khotbah_id')
            ->latest('created_at')
            ->take(10);
        
        // Aktivitas bookmark
        $bookmarks = \DB::table('bookmark_khotbahs')
            ->where('user_id', $userId)
            ->select('created_at', \DB::raw("'bookmark' as type"), 'khotbah_id')
            ->latest('created_at')
            ->take(10);
        
        // Union all activities dan sort by created_at
        $allActivities = $refleksis
            ->union($likes)
            ->union($bookmarks)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Format aktivitas untuk view
        foreach ($allActivities as $activity) {
            $khotbah = Khotbah::find($activity->khotbah_id);
            $activities[] = [
                'type' => $activity->type,
                'title' => $this->getActivityTitle($activity->type),
                'khotbah' => $khotbah,
                'created_at' => \Carbon\Carbon::parse($activity->created_at)
            ];
        }
        
        return $activities;
    }
    
    /**
     * Helper untuk mendapatkan title aktivitas
     */
    private function getActivityTitle($type)
    {
        $titles = [
            'refleksi' => 'Menulis refleksi untuk',
            'like' => 'Menyukai',
            'bookmark' => 'Menyimpan',
            'done' => 'Menyelesaikan',
        ];
        
        return $titles[$type] ?? 'Aktivitas';
    }
    
    /**
     * QUERY untuk halaman Khotbah dengan filter status
     * Ini untuk handle button "Lihat" di stat card
     */
    public function khotbahByStatus(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status'); // 'read' atau 'unread'
        
        if ($status === 'read') {
            // Khotbah yang sudah dibaca
            $khotbahs = Khotbah::where('status', 'published')
                ->whereHas('userKhotbahs', function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->where('status', 'done');
                })
                ->with(['topiks', 'pengkhotbah'])
                ->orderBy('tanggal_khotbah', 'desc')
                ->paginate(12);
        } else {
            // Khotbah yang belum dibaca
            $khotbahs = Khotbah::where('status', 'published')
                ->whereDoesntHave('userKhotbahs', function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->where('status', 'done');
                })
                ->with(['topiks', 'pengkhotbah'])
                ->orderBy('tanggal_khotbah', 'desc')
                ->paginate(12);
        }
        
        return view('khotbah.index', compact('khotbahs', 'status'));
    }
    
    /**
     * QUERY untuk halaman Kesaksian user sendiri
     * Ini untuk handle button "Lihat" di stat card kesaksian
     */
    public function myKesaksian(Request $request)
    {
        $user = Auth::user();
        $author = $request->query('author'); // 'me'
        
        if ($author === 'me') {
            // Kesaksian yang ditulis oleh user
            $kesaksians = Kesaksian::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(12);
            
            return view('kesaksian.index', compact('kesaksians', 'author'));
        }
        
        // Default: semua kesaksian
        $kesaksians = Kesaksian::where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('kesaksian.index', compact('kesaksians'));
    }
}
