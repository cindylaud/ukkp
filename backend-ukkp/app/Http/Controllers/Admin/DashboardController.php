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
        $kesaksianPending = Kesaksian::where('status', 'pending')->count();

        $recentKhotbah = Khotbah::with('statusKhotbah')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $pendingKesaksian = Kesaksian::with(['user', 'doneKhotbah.khotbah'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKhotbah',
            'totalKesaksian',
            'totalJemaat',
            'kesaksianPending',
            'recentKhotbah',
            'pendingKesaksian'
        ));
    }
}