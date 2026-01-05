<?php

namespace App\Http\Controllers\Jemaat;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ShareKesaksian;
use App\Models\Kesaksian;
use Illuminate\Database\Eloquent\Builder;

class KesaksianListController extends Controller
{
    /**
     * C) Kesaksian Dibagikan
     * 
     * Definisi: Semua share dari user login (bukan semua orang)
     * Tampilkan: judul kesaksian, url, tanggal_bagi (urut terbaru)
     */
    public function dibagikan(Request $request)
    {
        $userId = auth()->user()->id_user;

        // Query: semua share kesaksian milik user, dengan data kesaksian
        $shares = ShareKesaksian::with(['kesaksian', 'user'])
            ->where('id_user', $userId)
            ->orderByDesc('tanggal_bagi')
            ->paginate(10);

        return view('jemaat.kesaksian.dibagikan', compact('shares'));
    }

    /**
     * STATISTICS: Untuk Dashboard Card
     * Gunakan method ini di DashboardController
     */
    public static function getStats($userId = null)
    {
        $userId = $userId ?? auth()->user()->id_user;

        // Count: total kesaksian yang pernah ditulis pengguna
        $dibagikan = Kesaksian::where('id_user', $userId)->count();

        return [
            'dibagikan' => $dibagikan,
        ];
    }
}
