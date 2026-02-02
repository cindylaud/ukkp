<?php

namespace App\Http\Controllers\Admin;

use App\Models\ReviewKesaksian;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReviewKesaksianController extends Controller
{
    /**
     * Daftar semua komentar kesaksian untuk moderasi (KOMENTAR SAJA, bukan laporan)
     */
    public function index()
    {
        $reviews = ReviewKesaksian::with(['kesaksian', 'user'])
            ->whereNotNull('komentar')
            ->where('komentar', '!=', '')
            ->latest('created_at')
            ->paginate(15);

        return view('admin.review-kesaksian.index', compact('reviews'));
    }

    /**
     * Tampilkan detail komentar/laporan kesaksian untuk moderasi
     */
    public function show($id_review)
    {
        $review = ReviewKesaksian::withTrashed()
            ->with(['kesaksian', 'user'])
            ->findOrFail($id_review);

        return view('admin.review-kesaksian.show', compact('review'));
    }

    /**
     * Soft delete (hapus) komentar/laporan
     */
    public function destroy($id_review)
    {
        $review = ReviewKesaksian::findOrFail($id_review);
        $review->delete();

        return redirect()->back()
            ->with('success', 'Review berhasil dihapus.');
    }

    /**
     * Restore komentar/laporan yang sudah dihapus
     */
    public function restore($id_review)
    {
        $review = ReviewKesaksian::onlyTrashed()->findOrFail($id_review);
        $review->restore();

        return redirect()->route('admin.review-kesaksian.show', $id_review)
            ->with('success', 'Review berhasil dipulihkan.');
    }
}
