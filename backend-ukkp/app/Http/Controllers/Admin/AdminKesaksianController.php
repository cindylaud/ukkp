<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kesaksian;
use App\Models\ReviewKesaksian;
use App\Models\StatusKesaksian;
use App\Models\DirectMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminKesaksianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $status = trim((string) $request->input('status'));
        $sort = trim((string) $request->input('sort'));

        $query = Kesaksian::with(['user', 'statusKesaksian', 'kategoriKesaksian', 'panduan'])
            // Filter by status (via relation)
            ->when($status !== '', function ($q) use ($status) {
                $q->whereHas('statusKesaksian', function ($rel) use ($status) {
                    $rel->where('nama_status', $status);
                });
            })
            // Grouped search: judul OR isi (via panduan fields)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($group) use ($search) {
                    $group->where('judul', 'like', "%{$search}%")
                          // Isi kesaksian tersimpan di tabel panduan (3 kolom)
                          ->orWhereHas('panduan', function ($p) use ($search) {
                              $p->where('kondisi_sebelum', 'like', "%{$search}%")
                                ->orWhere('perjumpaan', 'like', "%{$search}%")
                                ->orWhere('kehidupan_sesudah', 'like', "%{$search}%");
                          })
                          // Nama & Email pengguna via relasi user
                          ->orWhereHas('user', function ($u) use ($search) {
                              $u->where('nama', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                          });
                });
            });

        // Sorting: terbaru (default) atau terlama
        if ($sort === 'terlama') {
            $query->orderBy('created_at');
        } else {
            $query->orderByDesc('created_at');
        }

        $kesaksians = $query->paginate(15)->appends($request->query());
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
            'action' => 'required|in:delete,pertahankan',
            'reason' => 'required_if:action,delete|string|min:5|max:255',
        ]);

        $author = $kesaksian->user;
        $cacheKey = "kesaksian:deleted_reason:{$kesaksian->id_kesaksian}";
        $moderatorName = auth()->user()->nama ?? auth()->user()->username ?? 'Admin';

        if ($validated['action'] === 'delete') {
            if (\Schema::hasColumn('kesaksians','id_status_kesaksian')) {
                $kesaksian->id_status_kesaksian = 3;
                $kesaksian->save();
            }

            Cache::put($cacheKey, [
                'reason' => $validated['reason'],
                'by' => $moderatorName,
                'at' => now()->toDateTimeString(),
            ], now()->addDays(30));

            $this->sendDecisionDM($author, $kesaksian, false, $validated['reason'] ?? null);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kesaksian dihapus',
                    'data' => ['status' => 3]
                ]);
            }

            return back()->with('success','Kesaksian dihapus');
        }

        if (\Schema::hasColumn('kesaksians','id_status_kesaksian')) {
            $kesaksian->id_status_kesaksian = 1;
            $kesaksian->save();
        }

        Cache::forget($cacheKey);

        $this->sendDecisionDM($author, $kesaksian, true, null);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kesaksian dipulihkan ke Dipublikasikan'
            ]);
        }

        return back()->with('success','Kesaksian dipulihkan ke Dipublikasikan');
    }

    /**
     * Show testimony details
     */
    public function show(Kesaksian $kesaksian)
    {
        $kesaksian->load(['user','reviews.user','statusKesaksian','kategoriKesaksian','panduan','kategoris']);
        $totalReports = $kesaksian->reviews()->whereNotNull('laporan')->count();
        return view('admin.kesaksian.show', compact('kesaksian','totalReports'));
    }

    /**
     * Delete a testimony
     */
    public function destroy(Kesaksian $kesaksian)
    {
        // Soft-moderation: Ubah status menjadi Ditolak/Dihapus tanpa menghapus record
        $targetStatus = StatusKesaksian::where('nama_status', 'Ditolak')->first()
            ?: StatusKesaksian::where('nama_status', 'Dihapus')->first()
            ?: StatusKesaksian::where('nama_status', 'rejected')->first();

        if ($targetStatus && \Schema::hasColumn('kesaksians','id_status_kesaksian')) {
            $kesaksian->id_status_kesaksian = $targetStatus->id_status_kesaksian;
            $kesaksian->save();
        }

        return redirect()->route('admin.kesaksian.index')
            ->with('success', 'Kesaksian ditandai sebagai tidak tampil untuk jemaat');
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