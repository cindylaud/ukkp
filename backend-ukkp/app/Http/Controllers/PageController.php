<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\Kesaksian;
use App\Models\User;

class PageController extends Controller
{
    public function landing()
    {
        // Hitung total khotbah
        $totalKhotbah = Khotbah::count();
        
        // Hitung total kesaksian
        $totalKesaksian = Kesaksian::count();
        
        // Hitung total jemaat (user dengan role 'jemaat')
        $totalJemaat = User::where('role', 'jemaat')->count();
        
        // Ambil 5 khotbah terbaru
        $latestKhotbah = Khotbah::orderBy('tanggal_khotbah', 'desc')
            ->limit(5)
            ->get();
        
        // Ambil 3 kesaksian populer (dengan jumlah likes terbanyak)
        $popularKesaksian = Kesaksian::withCount('likes')
            ->orderBy('likes_count', 'desc')
            ->limit(3)
            ->get();
        
        return view('landing', [
            'totalKhotbah' => $totalKhotbah,
            'totalKesaksian' => $totalKesaksian,
            'totalJemaat' => $totalJemaat,
            'latestKhotbah' => $latestKhotbah,
            'popularKesaksian' => $popularKesaksian,
        ]);
    }
}
