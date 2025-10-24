<?php

namespace App\Http\Controllers;

use App\Models\Kesaksian;
use App\Models\DoneKhotbah;
use App\Models\StatusKesaksian;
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
        $query = Kesaksian::with(['doneKhotbah.khotbah', 'user', 'statusKesaksian']);

        // Filter berdasarkan status
        if ($request->has('status')) {
            $query->whereHas('statusKesaksian', function($q) use ($request) {
                $q->where('nama_status', $request->status);
            });
        }

        // Filter berdasarkan user
        if ($request->has('user_id')) {
            $query->where('id_user', $request->user_id);
        }

        // Filter berdasarkan khotbah
        if ($request->has('khotbah_id')) {
            $query->whereHas('doneKhotbah', function($q) use ($request) {
                $q->where('id_khotbah', $request->khotbah_id);
            });
        }

        // Sorting
        $sortField = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        // Pagination
        $perPage = $request->input('per_page', 10);
        $kesaksians = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $kesaksians
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'id_done_khotbah' => 'required|exists:done_khotbah,id_done_khotbah',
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
            // Cek apakah user sudah pernah membuat kesaksian untuk khotbah ini
            $existingKesaksian = Kesaksian::where('id_done_khotbah', $request->id_done_khotbah)
                ->where('id_user', Auth::id())
                ->first();

            if ($existingKesaksian) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda sudah membuat kesaksian untuk khotbah ini'
                ], 422);
            }

            // Buat record kesaksian baru
            $kesaksian = new Kesaksian();
            $kesaksian->id_done_khotbah = $request->id_done_khotbah;
            $kesaksian->id_user = Auth::id();
            $kesaksian->isi_kesaksian = $request->isi_kesaksian;
            $kesaksian->tanggal_kesaksian = $request->tanggal_kesaksian;
            $kesaksian->id_status_kesaksian = StatusKesaksian::where('nama_status', 'pending')
                ->first()->id_status_kesaksian;
            $kesaksian->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Kesaksian berhasil disimpan',
                'data' => $kesaksian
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
            $kesaksian = Kesaksian::with(['doneKhotbah.khotbah', 'user', 'statusKesaksian'])
                ->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'data' => $kesaksian
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kesaksian tidak ditemukan'
            ], 404);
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
}
