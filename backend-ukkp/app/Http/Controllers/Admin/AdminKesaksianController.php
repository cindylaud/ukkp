<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kesaksian;
use App\Models\ReviewKesaksian;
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
        $kesaksians = Kesaksian::whereHas('reviews', function($query) {
            $query->where('report', true);
        })->with(['user', 'reviews' => function($query) {
            $query->where('report', true);
        }])->paginate(10);

        return view('admin.kesaksian.reports', compact('kesaksians'));
    }

    /**
     * Moderate a testimony
     */
    public function moderate(Request $request, Kesaksian $kesaksian)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,delete',
            'komentar' => 'nullable|string'
        ]);

        if ($validated['action'] === 'delete') {
            // Delete the testimony
            $kesaksian->delete();
            return redirect()->route('admin.kesaksian.reports')
                ->with('success', 'Kesaksian telah dihapus');
        }

        // Clear reports
        ReviewKesaksian::where('kesaksian_id', $kesaksian->id)
            ->where('report', true)
            ->update(['report' => false]);

        return redirect()->route('admin.kesaksian.reports')
            ->with('success', 'Kesaksian telah disetujui dan laporan dibersihkan');
    }

    /**
     * Show testimony details
     */
    public function show(Kesaksian $kesaksian)
    {
        $kesaksian->load(['user', 'reviews']);
        return view('admin.kesaksian.show', compact('kesaksian'));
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
}