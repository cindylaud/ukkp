<?php
/**
 * CONTOH IMPLEMENTASI LENGKAP: KhotbahController
 * 
 * File ini menunjukkan best practice untuk handle Like, Bookmark, Done dengan
 * proper error handling, JSON response, dan aktivitas yang clean.
 * 
 * Terapkan di: app/Http/Controllers/KhotbahController.php
 */

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\LikeKhotbah;
use App\Models\BookmarkKhotbah;
use App\Models\DoneKhotbah;
use App\Models\Refleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KhotbahController extends Controller
{
    /**
     * Show detail khotbah
     */
    public function show(Khotbah $khotbah)
    {
        // Ensure published
        if ($khotbah->id_status_khotbah !== 3) { // StatusKhotbah::DIPUBLIKASI
            abort(404);
        }

        $user = Auth::user();

        // Initialize button states (safe for @guest)
        $isLiked = false;
        $isBookmarked = false;
        $isDone = false;

        if ($user) {
            $isLiked = LikeKhotbah::where('id_user', $user->id_user)
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->exists();

            $isBookmarked = BookmarkKhotbah::where('id_user', $user->id_user)
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->exists();

            $isDone = DoneKhotbah::where('id_user', $user->id_user)
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->whereNotNull('selesai')
                ->exists();
        }

        return view('jemaat.khotbah.show', compact(
            'khotbah',
            'isLiked',
            'isBookmarked',
            'isDone'
        ));
    }

    /**
     * Toggle like khotbah
     * 
     * Route: POST /khotbah/{khotbah}/like
     * Auth: required
     */
    public function toggleLike(Khotbah $khotbah)
    {
        // KEAMANAN: Pastikan hanya auth user
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login untuk melakukan aksi ini'
            ], 401);
        }

        try {
            // Cek existing like
            $like = LikeKhotbah::where('id_user', $user->id_user)
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->first();

            $isLiked = false;
            $message = '';

            if ($like) {
                // Unlike: hapus record
                $like->delete();
                $message = 'Anda membatalkan suka';
                $isLiked = false;
            } else {
                // Like: create record
                LikeKhotbah::create([
                    'id_user' => $user->id_user,
                    'id_khotbah' => $khotbah->id_khotbah,
                    'created_at' => now(),
                ]);
                $message = 'Anda menyukai khotbah';
                $isLiked = true;
            }

            return response()->json([
                'success'  => true,
                'is_liked' => $isLiked,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            \Log::error('toggleLike error', [
                'user_id' => $user->id_user,
                'khotbah_id' => $khotbah->id_khotbah,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan. Coba lagi.'
            ], 500);
        }
    }

    /**
     * Toggle bookmark khotbah
     * 
     * Route: POST /khotbah/{khotbah}/bookmark
     * Auth: required
     */
    public function toggleBookmark(Khotbah $khotbah)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login untuk melakukan aksi ini'
            ], 401);
        }

        try {
            $bookmark = BookmarkKhotbah::where('id_user', $user->id_user)
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->first();

            $isBookmarked = false;
            $message = '';

            if ($bookmark) {
                // Unbookmark
                $bookmark->delete();
                $message = 'Dihapus dari simpanan';
                $isBookmarked = false;
            } else {
                // Bookmark
                BookmarkKhotbah::create([
                    'id_user' => $user->id_user,
                    'id_khotbah' => $khotbah->id_khotbah,
                    'created_at' => now(),
                ]);
                $message = 'Khotbah disimpan ke koleksi';
                $isBookmarked = true;
            }

            return response()->json([
                'success' => true,
                'is_bookmarked' => $isBookmarked,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            \Log::error('toggleBookmark error', [
                'user_id' => $user->id_user,
                'khotbah_id' => $khotbah->id_khotbah,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan. Coba lagi.'
            ], 500);
        }
    }

    /**
     * Mark khotbah as done / undo
     * 
     * Route: POST /khotbah/{khotbah}/done
     * Auth: required
     * 
     * Logic:
     * - First time: create DoneKhotbah with mulai & selesai
     * - Second time (toggle): if selesai is set → clear it (undo), else set selesai
     */
    public function markAsDone(Khotbah $khotbah)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login untuk melakukan aksi ini'
            ], 401);
        }

        try {
            $done = DoneKhotbah::where('id_user', $user->id_user)
                ->where('id_khotbah', $khotbah->id_khotbah)
                ->first();

            $isDone = false;
            $message = '';

            if (!$done) {
                // First time: create record with both mulai & selesai
                DoneKhotbah::create([
                    'id_user' => $user->id_user,
                    'id_khotbah' => $khotbah->id_khotbah,
                    'mulai' => now(),
                    'selesai' => now(),
                ]);
                $isDone = true;
                $message = 'Khotbah ditandai selesai';
            } else {
                // Existing record: toggle selesai
                if ($done->selesai) {
                    // Undo: clear selesai
                    $done->update(['selesai' => null]);
                    $isDone = false;
                    $message = 'Ditandai belum selesai';
                } else {
                    // Mark done: set selesai
                    $done->update(['selesai' => now()]);
                    $isDone = true;
                    $message = 'Khotbah ditandai selesai';
                }
            }

            return response()->json([
                'success' => true,
                'is_done' => $isDone,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            \Log::error('markAsDone error', [
                'user_id' => $user->id_user,
                'khotbah_id' => $khotbah->id_khotbah,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan. Coba lagi.'
            ], 500);
        }
    }

    /**
     * Store refleksi for khotbah
     * 
     * Route: POST /khotbah/{khotbah}/refleksi
     * Auth: required
     * Content-Type: application/x-www-form-urlencoded (dari form)
     */
    public function storeRefleksi(Request $request, Khotbah $khotbah)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login untuk menulis refleksi'
            ], 401);
        }

        // Validasi
        $validated = $request->validate([
            'isi_refleksi' => 'required|string|min:10|max:2000',
        ], [
            'isi_refleksi.required' => 'Refleksi tidak boleh kosong',
            'isi_refleksi.min' => 'Refleksi minimal 10 karakter',
            'isi_refleksi.max' => 'Refleksi maksimal 2000 karakter',
        ]);

        try {
            // Create refleksi
            Refleksi::create([
                'id_user' => $user->id_user,
                'id_khotbah' => $khotbah->id_khotbah,
                'isi_refleksi' => $validated['isi_refleksi'],
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Refleksi berhasil disimpan!',
                'redirect' => route('jemaat.refleksi.index'),
            ]);

        } catch (\Exception $e) {
            \Log::error('storeRefleksi error', [
                'user_id' => $user->id_user,
                'khotbah_id' => $khotbah->id_khotbah,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan refleksi. Coba lagi.',
            ], 500);
        }
    }
}

/**
 * =====================================================================
 * INTEGRATION CHECKLIST
 * =====================================================================
 * 
 * 1. Routes (app/Http/Routes/web.php):
 *    Route::middleware(['auth:web'])->group(function() {
 *        Route::post('/khotbah/{khotbah}/like', [KhotbahController::class, 'toggleLike']);
 *        Route::post('/khotbah/{khotbah}/bookmark', [KhotbahController::class, 'toggleBookmark']);
 *        Route::post('/khotbah/{khotbah}/done', [KhotbahController::class, 'markAsDone']);
 *        Route::post('/khotbah/{khotbah}/refleksi', [KhotbahController::class, 'storeRefleksi']);
 *    });
 * 
 * 2. Blade (resources/views/jemaat/khotbah/show.blade.php):
 *    - Gunakan $isLiked, $isBookmarked, $isDone dari controller
 *    - Set data-active="true|false" dan icon fill/outline
 * 
 * 3. JavaScript (push scripts):
 *    - DOMContentLoaded listener
 *    - CSRF token dari meta
 *    - Fetch dengan headers yang benar
 *    - JSON response parsing
 *    - Toast + Modal system
 * 
 * 4. Database:
 *    - Ensure tables exist: like_khotbahs, bookmark_khotbahs, done_khotbahs, refleksis
 *    - Columns: id_user, id_khotbah, created_at, selesai (for done)
 *    - Indexes: (id_user, id_khotbah) composite unique untuk like/bookmark
 * 
 * 5. Testing:
 *    php artisan test  --filter=KhotbahControllerTest
 * 
 * =====================================================================
 */
