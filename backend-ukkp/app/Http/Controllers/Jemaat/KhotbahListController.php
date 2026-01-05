<?php

namespace App\Http\Controllers\Jemaat;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\DoneKhotbah;
use App\Models\StatusKhotbah;
use Illuminate\Database\Eloquent\Builder;

class KhotbahListController extends Controller
{
    /**
     * Helper: Get ID status "Dipublikasikan"
     */
    protected function getDipublikasiStatusId()
    {
        static $statusId;
        if (!$statusId) {
            $statusId = StatusKhotbah::where('nama_status', 'Dipublikasikan')
                ->value('id_status_khotbah') ?? 5; // default fallback ke 5
        }
        return $statusId;
    }

    /**
     * A) Khotbah Belum Dibaca
     * 
     * Definisi: Khotbah dipublikasikan yang TIDAK memiliki record selesai_khotbahs
     * dengan selesai IS NOT NULL untuk user login
     */
    public function belumDibaca(Request $request)
    {
        $userId = auth()->user()->id_user;
        $dipublikasiId = $this->getDipublikasiStatusId();

        // Query: semua khotbah dipublikasikan yang belum dibaca user
        $khotbahs = Khotbah::with(['topiks'])
            ->where('id_status_khotbah', $dipublikasiId)
            ->whereNotExists(function ($subquery) use ($userId) {
                $subquery->from('selesai_khotbahs')
                    ->whereColumn('selesai_khotbahs.id_khotbah', 'khotbahs.id_khotbah')
                    ->where('selesai_khotbahs.id_user', $userId)
                    ->whereNotNull('selesai_khotbahs.selesai');
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('jemaat.khotbah.belum-dibaca', compact('khotbahs'));
    }

    /**
     * B) Khotbah Sudah Dibaca
     * 
     * Definisi: Khotbah yang memiliki record TERBARU di selesai_khotbahs
     * dengan selesai IS NOT NULL untuk user login.
     * Tampilkan durasi dari record terbaru.
     */
    public function sudahDibaca(Request $request)
    {
        $userId = auth()->user()->id_user;

        // Query: khotbah yang sudah dibaca user (berdasarkan record terbaru)
        // Join dengan subquery untuk ambil durasi terbaru (1 record per khotbah)
        $khotbahs = Khotbah::with(['topiks'])
            ->select('khotbahs.*', 'latest_done.durasi', 'latest_done.selesai')
            ->join(\DB::raw('(
                SELECT 
                    sk1.id_khotbah,
                    sk1.durasi,
                    sk1.mulai,
                    sk1.selesai
                FROM selesai_khotbahs sk1
                INNER JOIN (
                    SELECT id_khotbah, MAX(mulai) as max_mulai
                    FROM selesai_khotbahs
                    WHERE id_user = ' . $userId . '
                      AND selesai IS NOT NULL
                    GROUP BY id_khotbah
                ) sk2 ON sk1.id_khotbah = sk2.id_khotbah AND sk1.mulai = sk2.max_mulai
                WHERE sk1.id_user = ' . $userId . '
                  AND sk1.selesai IS NOT NULL
            ) as latest_done'), 'khotbahs.id_khotbah', '=', 'latest_done.id_khotbah')
            ->orderByDesc('latest_done.selesai')
            ->paginate(10);

        return view('jemaat.khotbah.sudah-dibaca', compact('khotbahs'));
    }

    /**
     * STATISTICS: Untuk Dashboard Card
     * Gunakan method ini di DashboardController
     */
    public static function getStats($userId = null)
    {
        $userId = $userId ?? auth()->user()->id_user;
        
        // Get status ID untuk "Dipublikasikan"
        $dipublikasiId = StatusKhotbah::where('nama_status', 'Dipublikasikan')
            ->value('id_status_khotbah') ?? 5;

        // Count: Khotbah Sudah Dibaca
        $sudahDibaca = Khotbah::whereExists(function ($q) use ($userId) {
            $q->from('selesai_khotbahs')
                ->whereColumn('selesai_khotbahs.id_khotbah', 'khotbahs.id_khotbah')
                ->where('selesai_khotbahs.id_user', $userId)
                ->whereNotNull('selesai_khotbahs.selesai');
        })->count();

        // Count: Khotbah Belum Dibaca
        $belumDibaca = Khotbah::where('id_status_khotbah', $dipublikasiId)
            ->whereNotExists(function ($q) use ($userId) {
                $q->from('selesai_khotbahs')
                    ->whereColumn('selesai_khotbahs.id_khotbah', 'khotbahs.id_khotbah')
                    ->where('selesai_khotbahs.id_user', $userId)
                    ->whereNotNull('selesai_khotbahs.selesai');
            })->count();

        return [
            'sudahDibaca' => $sudahDibaca,
            'belumDibaca' => $belumDibaca,
        ];
    }
}
