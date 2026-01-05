<?php

namespace App\Http\Controllers\Jemaat;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Show Jemaat Dashboard with Statistics
     */
    public function index()
    {
        $user = auth()->user();

        // Get stats dari controller khusus
        $khotbahStats = KhotbahListController::getStats();
        $kesaksianStats = KesaksianListController::getStats();

        // Merge semua stats
        $stats = array_merge($khotbahStats, $kesaksianStats);

        return view('jemaat.dashboard', [
            'user' => $user,
            'sudahDibaca' => $stats['sudah_dibaca'],
            'belumDibaca' => $stats['belum_dibaca'],
            'dibagikan' => $stats['dibagikan'],
        ]);
    }
}
