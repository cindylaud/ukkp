<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kesaksian;
use App\Models\ReviewKesaksian;
use App\Models\StatusKesaksian;
use App\Models\DirectMessage;
use App\Models\User;
use Illuminate\Http\Request;

class AdminKesaksianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kesaksian::with(['user', 'statusKesaksian']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->whereHas('statusKesaksian', function($q) use ($request) {
                $q->where('nama_status', $request->status);
            });
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi_kesaksian', 'like', "%{$search}%");
            });
        }

        $kesaksians = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.kesaksian.index', compact('kesaksians'));
    }

    /**
     * Show reported testimonies
     */
    public function reports()
    {
        // Ambil kesaksian yang punya laporan (laporan string tidak null)
        $kesaksians = Kesaksian::whereHas('reviews', function($query) {
            $query->whereNotNull('laporan');
        })->with(['user', 'reviews' => function($query) {
            $query->whereNotNull('laporan')->with('user');
        }, 'statusKesaksian'])->orderBy('created_at','desc')->paginate(10);
        return view('admin.kesaksian.reports', compact('kesaksians'));
    }

    /**
     * Moderate a testimony
     */
    public function moderate(Request $request, Kesaksian $kesaksian)
    {
        $validated = $request->validate([
            'action' => 'required|in:pertahankan,hapus',
            'alasan_admin' => 'nullable|string|max:500'
        ]);

        $author = $kesaksian->user; // jemaat pemilik kesaksian
        $statusDipublikasikan = StatusKesaksian::where('nama_status','Dipublikasikan')->first();
        $statusDilaporkan = StatusKesaksian::where('nama_status','Dilaporkan')->first();
        $statusDihapus = StatusKesaksian::where('nama_status','Dihapus')->first();

        // Pastikan status 'Dihapus' ada; jika belum buat cepat (fallback) - idealnya via seeder/migration
        if(!$statusDihapus){
            $statusDihapus = StatusKesaksian::create(['nama_status' => 'Dihapus']);
        }

        if($validated['action'] === 'hapus'){
            // Tandai status sebagai Dihapus (soft-moderation) bukan hard delete agar masih bisa audit
            if(\Schema::hasColumn('kesaksians','id_status_kesaksian')){
                $kesaksian->id_status_kesaksian = $statusDihapus->id_status_kesaksian;
                $kesaksian->save();
            }
            // Kirim DM ke author
            $this->sendDecisionDM($author, $kesaksian, false, $validated['alasan_admin'] ?? null);
            return redirect()->route('admin.kesaksian.reports')->with('success','Kesaksian ditandai sebagai DIHAPUS');
        }

        // Pertahankan: kembalikan ke Dipublikasikan dan bersihkan laporan (hapus record laporan atau biarkan untuk arsip)
        if(\Schema::hasColumn('kesaksians','id_status_kesaksian') && $statusDipublikasikan){
            $kesaksian->id_status_kesaksian = $statusDipublikasikan->id_status_kesaksian;
            $kesaksian->save();
        }

        // Opsional: catat riwayat moderasi dengan menambahkan komentar admin ke ReviewKesaksian baru
        if(!empty($validated['alasan_admin'])){
            ReviewKesaksian::create([
                'id_kesaksian' => $kesaksian->id_kesaksian,
                'id_user' => auth()->id(),
                'laporan' => null,
                'komentar' => '[MODERASI ADMIN] ' . $validated['alasan_admin']
            ]);
        }
        // Hapus hanya field laporan (bukan record) agar histori komentar tetap? Untuk kesederhanaan: delete semua laporan.
        ReviewKesaksian::where('id_kesaksian',$kesaksian->id_kesaksian)->whereNotNull('laporan')->delete();

        $this->sendDecisionDM($author, $kesaksian, true, $validated['alasan_admin'] ?? null);
        return redirect()->route('admin.kesaksian.reports')->with('success','Kesaksian dipertahankan & laporan dibersihkan');
    }

    /**
     * Show testimony details
     */
    public function show(Kesaksian $kesaksian)
    {
        $kesaksian->load(['user','reviews.user','statusKesaksian']);
        $totalReports = $kesaksian->reviews()->whereNotNull('laporan')->count();
        return view('admin.kesaksian.show', compact('kesaksian','totalReports'));
    }

    /**
     * Delete a testimony
     */
    public function destroy(Kesaksian $kesaksian)
    {
        $kesaksian->delete();
        return redirect()->route('admin.kesaksian.index')
            ->with('success', 'Kesaksian berhasil dihapus');
    }

    private function sendDecisionDM(?User $author, Kesaksian $kesaksian, bool $kept, ?string $alasan = null): void
    {
        if(!$author){ return; }
        $template = $kept
            ? "Kesaksian Anda '#{$kesaksian->judul}' dipertahankan ✅"
            : "Kesaksian Anda '#{$kesaksian->judul}' ditandai DIHAPUS ❌";
        if($alasan){
            $template .= "\nCatatan Admin: " . $alasan;
        }
        DirectMessage::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $author->id_user,
            'body' => $template,
            'type' => 'moderasi',
        ]);
    }
}