<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\TopikKhotbah;
use Illuminate\Http\Request;

class KhotbahWebController extends Controller
{
    public function index(Request $request)
    {
        // Hanya tampilkan khotbah yang sudah dipublikasi (status = 5)
        $query = Khotbah::with(['topiks', 'ayatReferensis', 'statusKhotbah'])
            ->whereHas('statusKhotbah', function($q) {
                $q->where('nama_status', 'Dipublikasi');
            });

        if ($request->filled('topik')) {
            $query->whereHas('topiks', function($q) use ($request) {
                $q->where('topik_khotbahs.id_topik_khotbah', $request->topik);
            });
        }
        if ($request->filled('pengkhotbah')) {
            $query->where('nama_pengkhotbah', 'like', '%' . $request->pengkhotbah . '%');
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_khotbah', $request->tanggal);
        }

        $khotbahs = $query->orderBy('tanggal_khotbah', 'desc')->paginate(9)->withQueryString();
        $topiks = TopikKhotbah::orderBy('nama_topik')->get();

        return view('jemaat.khotbah.index', compact('khotbahs', 'topiks'));
    }

    public function show(Khotbah $khotbah)
    {
        $khotbah->load(['topiks', 'ayatReferensis', 'refleksis.user']);

        // Catat waktu mulai membaca untuk user yang sedang login
        $user = auth()->user();
        if ($user) {
            // Cek apakah ada sesi membaca yang belum selesai
            $openSession = $user->doneKhotbahs()
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->whereNull('selesai')
                ->latest('mulai')
                ->first();

            // Jika belum ada, buat sesi baru
            if (!$openSession) {
                $user->doneKhotbahs()->create([
                    'id_khotbah' => $khotbah->id_khotbah,
                    'mulai' => now(),
                ]);
            }
        }

        // Get refleksi untuk ditampilkan
        $refleksis = $khotbah->refleksis()->with('user')->latest()->get();

        return view('jemaat.khotbah.show', compact('khotbah', 'refleksis'));
    }
}
