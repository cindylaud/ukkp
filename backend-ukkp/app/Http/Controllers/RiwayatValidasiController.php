<?php

namespace App\Http\Controllers;

use App\Models\RiwayatValidasi;
use App\Models\Kesaksian;
use App\Models\StatusKesaksian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RiwayatValidasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Hanya admin dan gembala yang bisa lihat riwayat validasi
        if (!$request->user()->isAdmin() && !$request->user()->isGembala()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $query = RiwayatValidasi::with(['kesaksian.user', 'validator']);

        // Filter berdasarkan validator
        if ($request->has('validator_id')) {
            $query->where('id_validator', $request->validator_id);
        }

        // Filter berdasarkan kesaksian
        if ($request->has('kesaksian_id')) {
            $query->where('id_kesaksian', $request->kesaksian_id);
        }

        // Filter berdasarkan status (approved/rejected)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Sorting
        $sortField = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        // Pagination
        $perPage = $request->input('per_page', 10);
        $riwayat = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $riwayat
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
        // Hanya admin dan gembala yang bisa membuat riwayat validasi
        if (!$request->user()->isAdmin() && !$request->user()->isGembala()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        // Validasi input
        $validator = Validator::make($request->all(), [
            'id_kesaksian' => 'required|exists:kesaksian,id_kesaksian',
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
            $kesaksian = Kesaksian::findOrFail($request->id_kesaksian);

            // Buat riwayat validasi
            $riwayat = new RiwayatValidasi([
                'id_kesaksian' => $request->id_kesaksian,
                'id_validator' => $request->user()->id_user,
                'status' => $request->status,
                'komentar' => $request->komentar
            ]);
            $riwayat->save();

            // Update status kesaksian
            $newStatus = StatusKesaksian::where('nama_status', $request->status)->first();
            $kesaksian->id_status_kesaksian = $newStatus->id_status_kesaksian;
            $kesaksian->komentar_moderator = $request->komentar;
            $kesaksian->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Riwayat validasi berhasil dibuat',
                'data' => $riwayat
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
    public function show(Request $request, string $id)
    {
        // Hanya admin dan gembala yang bisa lihat detail riwayat validasi
        if (!$request->user()->isAdmin() && !$request->user()->isGembala()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        try {
            $riwayat = RiwayatValidasi::with(['kesaksian.user', 'validator'])
                ->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'data' => $riwayat
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Riwayat validasi tidak ditemukan'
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
