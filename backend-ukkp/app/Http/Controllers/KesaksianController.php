<?php

namespace App\Http\Controllers;

use App\Models\Kesaksian;
use App\Models\DoneKhotbah;
use App\Models\StatusKesaksian;
use App\Models\LikeKesaksian;
use App\Models\ReviewKesaksian;
use App\Models\ShareKesaksian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class KesaksianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Mode tampilan jemaat (list baca) berbeda dengan API JSON
        $isJson = $request->wantsJson();

        $query = Kesaksian::with(['user', 'statusKesaksian', 'panduan', 'likes', 'kategoris'])
            ->withCount('reports') // Add reports count
            // Jemaat HANYA melihat status id 1 (Dipublikasikan)
            ->where('id_status_kesaksian', 1)
            ->when($request->filled('kategori'), function ($q) use ($request) {
                $q->whereHas('kategoriKesaksian', function ($k) use ($request) {
                    $k->where('nama_kategori', $request->kategori);
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->whereHas('statusKesaksian', function ($s) use ($request) {
                    $s->where('nama_status', $request->status);
                });
            })
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->q;
                $q->where(function ($w) use ($term) {
                    $w->where('judul', 'like', "%{$term}%")
                        ->orWhereHas('panduan', function ($p) use ($term) {
                            $p->where('kehidupan_sesudah', 'like', "%{$term}%");
                        });
                });
            })
            ->orderByDesc('id_kesaksian');

        if ($isJson) {
            return response()->json([
                'status' => 'success',
                'data' => $query->paginate($request->integer('per_page', 10))
            ]);
        }

        $kesaksians = $query->paginate(12); // 12 items per page (4 cols x 3 rows)
        $kategoriList = \App\Models\KategoriKesaksian::orderBy('nama_kategori')->get();

        return view('jemaat.kesaksian.index', compact('kesaksians', 'kategoriList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoriList = \App\Models\KategoriKesaksian::orderBy('nama_kategori')->get();
        // Panduan disediakan via bagian form (kondisi_sebelum, perjumpaan, kehidupan_sesudah)
        return view('jemaat.kesaksian.create', compact('kategoriList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'judul' => 'required|string|max:100',
            'kategori' => 'required|array|min:1',
            'kategori.*' => 'exists:kategori_kesaksians,id_kategori_kesaksian',
            'tipe' => 'required|in:bebas,panduan',
            'is_anonim' => 'sometimes|boolean',
        ];

        if ($request->tipe === 'bebas') {
            $rules['isi_kesaksian'] = 'required|string|max:2500';
        } else {
            $rules['kondisi_sebelum'] = 'required|string|max:2500';
            $rules['perjumpaan'] = 'required|string|max:2500';
            $rules['kehidupan_sesudah'] = 'required|string|max:2500';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Kesaksian langsung published tanpa perlu approval
            // Status awal kesaksian: 'Dipublikasikan' (auto-published)
            $statusDipublikasikan = StatusKesaksian::where('nama_status', 'Dipublikasikan')->first();

            // Create kesaksian with new structure
            $payload = [
                'id_user' => Auth::id(),
                'anonim' => $request->is_anonim ? 'yes' : 'no',
                'id_kategori_kesaksian' => $request->kategori[0], // Keep first category for backward compatibility
                'judul' => $request->judul,
                'tipe_penulisan' => $request->tipe,
            ];
            if (\Schema::hasColumn('kesaksians', 'id_status_kesaksian') && $statusDipublikasikan) {
                $payload['id_status_kesaksian'] = $statusDipublikasikan->id_status_kesaksian;
            }
            $kesaksian = Kesaksian::create($payload);

            // Attach multiple categories to pivot table
            $kesaksian->kategoris()->attach($request->kategori);

            // Always create panduan record
            if ($request->tipe === 'panduan') {
                // Panduan mode: fill all three fields
                \App\Models\KesaksianPanduan::create([
                    'id_kesaksian' => $kesaksian->id_kesaksian,
                    'kondisi_sebelum' => $request->kondisi_sebelum,
                    'perjumpaan' => $request->perjumpaan,
                    'kehidupan_sesudah' => $request->kehidupan_sesudah,
                ]);
            } else {
                // Bebas mode: only fill kehidupan_sesudah
                \App\Models\KesaksianPanduan::create([
                    'id_kesaksian' => $kesaksian->id_kesaksian,
                    'kondisi_sebelum' => null,
                    'perjumpaan' => null,
                    'kehidupan_sesudah' => $request->isi_kesaksian,
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Kesaksian berhasil disimpan',
                'data' => $kesaksian->load(['panduan', 'kategoris'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all testimonies written by the logged-in jemaat.
     */
    public function mine(Request $request)
    {
        $activeKesaksians = Kesaksian::with(['panduan', 'kategoris', 'kategoriKesaksian', 'statusKesaksian'])
            ->where('id_user', Auth::id())
            ->where('id_status_kesaksian', '!=', 3)
            ->orderByDesc('id_kesaksian')
            ->paginate(12);

        $deletedKesaksians = Kesaksian::with(['panduan', 'kategoris', 'kategoriKesaksian', 'statusKesaksian'])
            ->where('id_user', Auth::id())
            ->where('id_status_kesaksian', 3)
            ->orderByDesc('id_kesaksian')
            ->get()
            ->map(function ($item) {
                $item->deleted_reason = Cache::get("kesaksian:deleted_reason:{$item->id_kesaksian}");
                return $item;
            });

        return view('jemaat.kesaksian.mine', [
            'activeKesaksians' => $activeKesaksians,
            'deletedKesaksians' => $deletedKesaksians,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $kesaksian = Kesaksian::with(['user', 'statusKesaksian', 'kategoriKesaksian', 'panduan'])
                ->withCount([
                    'likes as likes_count',
                    'reports as reports_count' => function ($q) {
                        $q->whereNotNull('laporan');
                    }
                ])
                ->findOrFail($id);

            // Jemaat hanya boleh membuka jika status id = 1 (Dipublikasikan)
            if ((int) ($kesaksian->id_status_kesaksian ?? 0) !== 1) {
                if (request()->wantsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Kesaksian tidak tersedia'
                    ], 404);
                }
                return abort(404);
            }

            // Load comments (bukan laporan) untuk ditampilkan
            $comments = ReviewKesaksian::with('user')
                ->where('id_kesaksian', $kesaksian->id_kesaksian)
                ->whereNotNull('komentar')
                ->latest('created_at')
                ->get();

            // Increment view count (simple approach; can be improved to avoid multiple counts per session)
            // view_count dihapus sesuai permintaan; tidak lagi diincrement

            if (request()->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'data' => $kesaksian
                ]);
            }

            return view('jemaat.kesaksian.show', compact('kesaksian', 'comments'));

        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kesaksian tidak ditemukan'
                ], 404);
            }
            abort(404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'isi_kesaksian' => 'required|string',
            'tanggal_kesaksian' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $kesaksian = Kesaksian::findOrFail($id);

            // Cek apakah user adalah pemilik kesaksian
            if ($kesaksian->id_user !== Auth::id()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki izin untuk mengubah kesaksian ini'
                ], 403);
            }

            // Cek status kesaksian
            if ($kesaksian->statusKesaksian->nama_status === 'approved') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kesaksian yang sudah disetujui tidak dapat diubah'
                ], 422);
            }

            // Update kesaksian
            $kesaksian->isi_kesaksian = $request->isi_kesaksian;
            $kesaksian->tanggal_kesaksian = $request->tanggal_kesaksian;
            // Reset status ke pending jika sebelumnya ditolak
            if ($kesaksian->statusKesaksian->nama_status === 'rejected') {
                $kesaksian->id_status_kesaksian = StatusKesaksian::where('nama_status', 'pending')
                    ->first()->id_status_kesaksian;
            }
            $kesaksian->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Kesaksian berhasil diperbarui',
                'data' => $kesaksian
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $kesaksian = Kesaksian::findOrFail($id);

            // Cek apakah user adalah pemilik kesaksian
            if ($kesaksian->id_user !== Auth::id()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki izin untuk menghapus kesaksian ini'
                ], 403);
            }

            // Cek status kesaksian
            if ($kesaksian->statusKesaksian->nama_status === 'approved') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kesaksian yang sudah disetujui tidak dapat dihapus'
                ], 422);
            }

            $kesaksian->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Kesaksian berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
        }
    }

    /**
     * Update status kesaksian (untuk admin/moderator).
     */
    public function updateStatus(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
            'komentar' => 'required_if:status,rejected|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $kesaksian = Kesaksian::findOrFail($id);
            $newStatus = StatusKesaksian::where('nama_status', $request->status)->first();

            if (!$newStatus) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Status tidak valid'
                ], 422);
            }

            $kesaksian->id_status_kesaksian = $newStatus->id_status_kesaksian;
            $kesaksian->komentar_moderator = $request->komentar;
            $kesaksian->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Status kesaksian berhasil diperbarui',
                'data' => $kesaksian
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ? 404 : 500);
        }
    }

    /**
     * Store a comment on a testimony (bukan laporan)
     */
    public function storeComment(Kesaksian $kesaksian, Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }

            // Validasi
            $validated = $request->validate([
                'komentar' => 'required|string|max:500'
            ]);

            // Jemaat hanya bisa komentar pada kesaksian status = 1 (Dipublikasikan)
            if ((int) ($kesaksian->id_status_kesaksian ?? 0) !== 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menambahkan komentar pada kesaksian ini'
                ], 403);
            }

            // Simpan komentar
            $comment = ReviewKesaksian::create([
                'id_kesaksian' => $kesaksian->id_kesaksian,
                'id_user' => $user->id_user,
                'komentar' => $validated['komentar'],
                'laporan' => null,
            ]);

            // Load user relation untuk response
            $comment->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil ditambahkan',
                'data' => [
                    'id_review' => $comment->id_review,
                    'user' => [
                        'nama' => $comment->user->nama,
                        'username' => $comment->user->username,
                    ],
                    'komentar' => $comment->komentar,
                    'created_at' => $comment->created_at->diffForHumans(),
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan komentar: ' . $e->getMessage()
            ], 500);
        }
    }

    // ===== Jemaat interaction endpoints =====
    public function toggleLike(Kesaksian $kesaksian)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }

            // Cek status saat ini
            $existingLike = $user->likeKesaksians()->where('id_kesaksian', $kesaksian->id_kesaksian)->first();

            if ($existingLike) {
                // AKSI: UNLIKE (Hapus dari suka)
                $existingLike->delete();
                $isLiked = false;
                $message = 'Kamu membatalkan suka pada kesaksian ini';
            } else {
                // AKSI: LIKE (Tambah ke suka)
                $user->likeKesaksians()->create([
                    'id_kesaksian' => $kesaksian->id_kesaksian,
                ]);
                $isLiked = true;
                $message = 'Kesaksian ditambahkan ke suka';
            }

            // Get updated counts
            $likesCount = LikeKesaksian::where('id_kesaksian', $kesaksian->id_kesaksian)->count();

            // Get updated state
            $state = [
                'liked' => $isLiked,
                'likes_count' => $likesCount
            ];

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'state' => $state,
                    'message' => $message
                ], 200);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses aksi suka: ' . $e->getMessage()
                ], 500);
            }
            return back()->withErrors(['error' => 'Gagal memproses aksi suka']);
        }
    }

    public function report(Kesaksian $kesaksian, Request $request)
    {
        try {
            $request->validate(['laporan' => 'required|string|max:255']);

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }

            // Prevent duplicate report by same user
            $already = ReviewKesaksian::where('id_kesaksian', $kesaksian->id_kesaksian)
                ->where('id_user', $user->id_user)
                ->whereNotNull('laporan')
                ->first();

            if ($already) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kamu sudah melaporkan kesaksian ini sebelumnya'
                ], 409);
            }

            ReviewKesaksian::create([
                'id_kesaksian' => $kesaksian->id_kesaksian,
                'id_user' => $user->id_user,
                'laporan' => $request->laporan,
                'komentar' => null,
            ]);

            $totalReports = ReviewKesaksian::where('id_kesaksian', $kesaksian->id_kesaksian)
                ->whereNotNull('laporan')
                ->count();

            // Threshold terpenuhi: segera takedown dari Jemaat (status id = 2)
            // Minimal 4 laporan baru di-takedown (> 3)
            if ($totalReports > 3 && \Schema::hasColumn('kesaksians', 'id_status_kesaksian')) {
                $kesaksian->id_status_kesaksian = 2; // Dilaporkan
                $kesaksian->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Laporan kamu sudah diterima. Terima kasih atas kepedulianmu.',
                'reports_count' => $totalReports
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses laporan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function share(Kesaksian $kesaksian)
    {
        try {
            $shareUrl = url('/kesaksian/' . $kesaksian->id_kesaksian);

            if (Auth::check()) {
                ShareKesaksian::updateOrCreate(
                    [
                        'id_kesaksian' => $kesaksian->id_kesaksian,
                        'id_user' => Auth::id(),
                    ],
                    [
                        'url' => $shareUrl,
                        'tanggal_bagi' => now(),
                    ]
                );
            }

            $whatsappUrl = 'https://wa.me/?text=' . urlencode("Baca kesaksian: {$kesaksian->judul}\n{$shareUrl}");
            $telegramUrl = 'https://t.me/share/url?url=' . urlencode($shareUrl) . '&text=' . urlencode($kesaksian->judul);

            return response()->json([
                'success' => true,
                'data' => [
                    'share_url' => $shareUrl,
                    'whatsapp_url' => $whatsappUrl,
                    'telegram_url' => $telegramUrl,
                    'title' => $kesaksian->judul,
                ],
                'message' => 'Link berhasil dibuat'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat link: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Generate alias anonim dengan masking username.
     * Format: 2 huruf pertama + bintang(jumlah dinamis) + 1 huruf terakhir
     * Contoh: cindycantik → ci********k, daniel → da****l, joe → j**
     */
    private function generateAnonimAlias(): string
    {
        $user = Auth::user();
        $username = $user->username ?? $user->name ?? 'user';

        $len = mb_strlen($username);

        if ($len <= 2) {
            // Username terlalu pendek, tampilkan dengan bintang saja
            return str_repeat('*', $len);
        } else {
            // Username 3+ huruf: 2 huruf pertama + bintang(dinamis) + 1 huruf terakhir
            $stars = str_repeat('*', $len - 2);
            return mb_substr($username, 0, 2) . $stars . mb_substr($username, -1);
        }
    }
}
