<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\Kesaksian;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKhotbah = Khotbah::count();
        $totalKesaksian = Kesaksian::count();
        $totalJemaat = User::where('role', 'jemaat')->count();

        $recentKhotbah = Khotbah::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Eager load user untuk menampilkan identitas asli penulis di admin
        $latestKesaksian = Kesaksian::with(['user', 'doneKhotbah.khotbah', 'statusKesaksian'])
            ->withCount('reports')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKhotbah',
            'totalKesaksian',
            'totalJemaat',
            'recentKhotbah',
            'latestKesaksian'
        ));
    }
}