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
            'kategori' => 'required|array|min:1', // Multiple categories
            'kategori.*' => 'exists:kategori_kesaksians,id_kategori_kesaksian',
            'tipe' => 'required|in:bebas,panduan',
            'is_anonim' => 'sometimes|boolean',
        ];

        if ($request->tipe === 'bebas') {
            $rules['isi_kesaksian'] = 'required|string'; // max:500 dihapus
        } else {
            $rules['kondisi_sebelum'] = 'required|string';
            $rules['perjumpaan'] = 'required|string';
            $rules['kehidupan_sesudah'] = 'required|string';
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
                'kategori_kesaksian_id_kategori' => $request->kategori[0], // Keep first category for backward compatibility
                'judul' => $request->judul,
                'tipe_penulisan' => $request->tipe,
                'created_at' => now(), // Set created_at explicitly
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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $kesaksian = Kesaksian::with(['user', 'statusKesaksian', 'kategoriKesaksian', 'panduan'])
                ->findOrFail($id);

            // Increment view count (simple approach; can be improved to avoid multiple counts per session)
            // view_count dihapus sesuai permintaan; tidak lagi diincrement

            if (request()->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'data' => $kesaksian
                ]);
            }

            return view('jemaat.kesaksian.show', compact('kesaksian'));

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

    // ===== Jemaat interaction endpoints =====
    public function toggleLike(Kesaksian $kesaksian)
    {
        $userId = Auth::id();
        $existing = LikeKesaksian::where('id_user',$userId)->where('id_kesaksian',$kesaksian->id_kesaksian)->first();
        if($existing){
            $existing->delete();
        } else {
            LikeKesaksian::create(['id_user'=>$userId,'id_kesaksian'=>$kesaksian->id_kesaksian]);
        }
        return response()->json([
            'status' => 'success',
            'data'=>[
                'kesaksian' => $kesaksian->fresh(['user']),
                'likes_count' => LikeKesaksian::where('id_kesaksian',$kesaksian->id_kesaksian)->count()
            ]
        ]);
    }

    public function report(Kesaksian $kesaksian, Request $request)
    {
        $request->validate(['laporan' => 'required|string|max:255']);
        // Prevent duplicate report by same user
        $userId = Auth::id();
        $already = ReviewKesaksian::where('id_kesaksian', $kesaksian->id_kesaksian)
            ->where('id_user', $userId)
            ->whereNotNull('laporan')
            ->first();
            if ($already) {
                return response()->json(['status' => 'error', 'message' => 'Anda sudah melaporkan kesaksian ini sebelumnya'], 409);
            }
            ReviewKesaksian::create([
                'id_kesaksian' => $kesaksian->id_kesaksian,
                'id_user' => $userId,
                'laporan' => $request->laporan,
                'komentar' => null,
            ]);
            $totalReports = ReviewKesaksian::where('id_kesaksian',$kesaksian->id_kesaksian)->whereNotNull('laporan')->count();
            if($totalReports >= 3){
                // Tandai status kesaksian sebagai Dilaporkan jika kolom status ada
                $statusDilaporkan = StatusKesaksian::where('nama_status','Dilaporkan')->first();
                if($statusDilaporkan && \Schema::hasColumn('kesaksians','id_status_kesaksian')){
                    $kesaksian->id_status_kesaksian = $statusDilaporkan->id_status_kesaksian;
                    $kesaksian->save();
                }
            }
            return response()->json(['status' => 'success', 'message' => 'Laporan diterima', 'data' => ['total_reports' => $totalReports]]);
    }

    public function share(Kesaksian $kesaksian)
    {
        ShareKesaksian::create([
            'id_kesaksian' => $kesaksian->id_kesaksian,
            'id_user' => Auth::id(),
            'platform' => 'internal'
        ]);
        $shares = ShareKesaksian::where('id_kesaksian',$kesaksian->id_kesaksian)->count();
        return response()->json(['status'=>'success','message'=>'Berhasil dibagikan','data'=>[
            'kesaksian'=>$kesaksian->fresh(),
            'shares_count'=>$shares
        ]]);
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
