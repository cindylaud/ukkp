<?php
/**
 * STRATEGI TOGGLE LOGIC UNTUK AKTIVITAS TERBARU
 * 
 * File ini menjelaskan best practice agar toggle (like/unlike, bookmark/unbookmark, done/undo)
 * tidak membuat duplikasi atau confusion di activity feed.
 * 
 * Terapkan di KhotbahController.php
 */

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\LikeKhotbah;
use App\Models\BookmarkKhotbah;
use App\Models\DoneKhotbah;

class KhotbahController extends Controller
{
    /**
     * Toggle Like - Only log "like" state ON, not OFF
     * 
     * Strategi:
     * - Jika user like → create record → ActivityService akan include ini
     * - Jika user unlike → delete record → ActivityService auto exclude (record tidak ada)
     * - Result: Hanya aktivitas "ON" yang tampil, tidak ada "Unlike" entry yang confusing
     */
    public function toggleLike(Khotbah $khotbah)
    {
        $user = auth()->user();
        
        // Cek apakah sudah like
        $like = LikeKhotbah::where('id_user', $user->id_user)
            ->where('id_khotbah', $khotbah->id_khotbah)
            ->first();
        
        if ($like) {
            // Unlike: hapus record
            // ActivityService akan otomatis tidak include ini karena record tidak ada
            $like->delete();
            $isLiked = false;
            $message = 'Anda membatalkan suka';
        } else {
            // Like: create record
            // ActivityService akan include ini dengan jelas
            LikeKhotbah::create([
                'id_user' => $user->id_user,
                'id_khotbah' => $khotbah->id_khotbah,
                'created_at' => now(), // ← Catat waktu yang akurat!
            ]);
            $isLiked = true;
            $message = 'Anda menyukai khotbah';
        }
        
        return response()->json([
            'success'  => true,
            'is_liked' => $isLiked,
            'message' => $message,
        ]);
    }

    /**
     * Toggle Bookmark - Sama dengan Like
     */
    public function toggleBookmark(Khotbah $khotbah)
    {
        $user = auth()->user();
        
        $bookmark = BookmarkKhotbah::where('id_user', $user->id_user)
            ->where('id_khotbah', $khotbah->id_khotbah)
            ->first();
        
        if ($bookmark) {
            // Unbookmark
            $bookmark->delete();
            $isBookmarked = false;
            $message = 'Dihapus dari simpanan';
        } else {
            // Bookmark
            BookmarkKhotbah::create([
                'id_user' => $user->id_user,
                'id_khotbah' => $khotbah->id_khotbah,
                'created_at' => now(),
            ]);
            $isBookmarked = true;
            $message = 'Khotbah disimpan';
        }
        
        return response()->json([
            'success'      => true,
            'is_bookmarked' => $isBookmarked,
            'message'      => $message,
        ]);
    }

    /**
     * Toggle Done - Slightly different: record tetap ada, tapi "selesai" diisi/dikosongkan
     * 
     * Strategi:
     * - Jika user mark done → set selesai = now() → ActivityService include ini (selesai NOT NULL)
     * - Jika user undo done → set selesai = NULL → ActivityService exclude ini (filter: whereNotNull selesai)
     * - Bonus: mulai record tetap ada untuk tracking reading session
     * 
     * Alternative: Hapus record saat undo (seperti like/bookmark)
     * Pilih salah satu konsisten di seluruh project.
     */
    public function markAsDone(Khotbah $khotbah)
    {
        $user = auth()->user();
        
        $done = DoneKhotbah::where('id_user', $user->id_user)
            ->where('id_khotbah', $khotbah->id_khotbah)
            ->first();
        
        if (!$done) {
            // Belum punya record DoneKhotbah → create dengan mulai
            $done = DoneKhotbah::create([
                'id_user' => $user->id_user,
                'id_khotbah' => $khotbah->id_khotbah,
                'mulai' => now(),
                'selesai' => now(),
            ]);
            $isDone = true;
            $message = 'Ditandai selesai';
        } elseif ($done->selesai) {
            // Sudah marked done → toggle OFF (undo)
            $done->update(['selesai' => null]);
            $isDone = false;
            $message = 'Ditandai belum selesai';
        } else {
            // Sudah mulai tapi belum selesai → mark done
            $done->update(['selesai' => now()]);
            $isDone = true;
            $message = 'Ditandai selesai';
        }
        
        return response()->json([
            'success'  => true,
            'is_done'  => (bool) $done->selesai,
            'message'  => $message,
            // Optional: duration info
            'duration' => $done->selesai && $done->mulai
                ? now()->diffInMinutes($done->mulai) . ' menit'
                : null,
        ]);
    }
}

/**
 * =====================================================================
 * RINGKASAN STRATEGI
 * =====================================================================
 * 
 * 1. LIKE / BOOKMARK (SOFT DELETE PATTERN)
 *    - Like ON   → Create record
 *    - Like OFF  → Delete record
 *    → Activity feed otomatis clean (tidak ada Unlike entry)
 * 
 * 2. DONE (NULL TOGGLE PATTERN)
 *    - Done ON   → Set selesai = now()
 *    - Done OFF  → Set selesai = NULL
 *    → Record tetap ada untuk audit, tapi visibility controlled by WHERE clause
 * 
 * 3. KAPAN PAKAI MANA?
 *    - Soft delete: Data tidak perlu audit detail, hanya "state ON" yang relevant
 *    - Null toggle: Data perlu audit (timestamp mulai/selesai), state changes tracked
 * 
 * 4. KEYS FOR SUCCESS
 *    ✓ Selalu set created_at/selesai ke now(), bukan default
 *    ✓ ActivityService filter dengan WHERE yg sesuai:
 *      - LikeKhotbah: tidak ada WHERE (record ada = like ON)
 *      - BookmarkKhotbah: tidak ada WHERE
 *      - DoneKhotbah: whereNotNull('selesai')
 *    ✓ Dedupe di service: type|target_id → ambil yg latest
 *    ✓ Blade: simple loop, no complex logic
 * 
 * 5. PREVENT DOUBLE ACTIVITY LOGGING
 *    ✗ JANGAN: Log seperti ini
 *        - Event::dispatch(new UserLikedKhotbah(...)) // on like
 *        - Event::dispatch(new UserUnlikedKhotbah(...)) // on unlike
 *        → ActivityService akan include BOTH
 * 
 *    ✓ DO THIS: Toggle state di database
 *        - Like ON: create record → service include
 *        - Like OFF: delete record → service auto exclude
 *        → Single source of truth = database state
 * 
 * =====================================================================
 */
