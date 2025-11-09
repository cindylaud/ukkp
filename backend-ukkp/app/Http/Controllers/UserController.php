<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Hanya admin dan gembala yang bisa lihat list user
        if (!$request->user()->isAdmin() && !$request->user()->isGembala()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $query = User::query();

        // Filter berdasarkan role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        // Filter berdasarkan search term
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nama', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        // Sorting
        $sortField = $request->input('sort_by', 'nama');
        $sortOrder = $request->input('sort_order', 'asc');
        $query->orderBy($sortField, $sortOrder);

        // Pagination
        $perPage = $request->input('per_page', 10);
        $users = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $users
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
     * Khusus admin untuk membuat user baru (admin/gembala)
     */
    public function store(Request $request)
    {
        // Hanya admin yang bisa membuat user baru
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:user,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:' . User::ROLE_ADMIN . ',' . User::ROLE_GEMBALA,
            'no_telp' => 'required|string|max:15',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_telp' => $request->no_telp,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil dibuat',
            'data' => $user
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ?string $id = null)
    {
        // User bisa lihat profile sendiri, admin dan gembala bisa lihat semua
        if ($id === null) {
            $id = $request->user()->id_user;
        }

        if (!$request->user()->isAdmin() && !$request->user()->isGembala() && $request->user()->id_user != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        try {
            $user = User::findOrFail($id);

            // Selalu render profile view untuk jemaat (bukan JSON) agar tidak kosong
            if ($user->isJemaat() && !$request->wantsJson()) {
                // Load relasi khotbah via like/bookmark/done (gunakan 'topiks')
                $user->load([
                    'likeKhotbahs.khotbah.topiks',
                    'bookmarkKhotbahs.khotbah.topiks',
                    'doneKhotbahs.khotbah.topiks',
                    'kesaksians.statusKesaksian',
                    'likeKesaksians.kesaksian.user',
                    'laporanKesaksians.kesaksian.user',
                    'refleksis.khotbah'
                ]);

                $stats = [
                    'total_khotbah_disukai' => $user->likeKhotbahs->count(),
                    'total_khotbah_bookmark' => $user->bookmarkKhotbahs->count(),
                    'total_khotbah_selesai' => $user->doneKhotbahs->count(),
                    'total_kesaksian_ditulis' => $user->kesaksians->count(),
                    'total_kesaksian_disukai' => $user->likeKesaksians->count(),
                    'total_kesaksian_dilaporkan' => $user->laporanKesaksians->count(),
                    'total_refleksi' => $user->refleksis->count(),
                ];

                return view('jemaat.profile.show', [
                    'user' => $user,
                    'stats' => $stats
                ]);
            }

            // Load relasi yang relevan untuk API
            $user->load([
                'khotbahs',
                'doneKhotbahs',
                'kesaksians'
            ]);

            return response()->json([
                'status' => 'success',
                'data' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan'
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
        $user = User::findOrFail($id);

        // Cek authorization
        if (!$request->user()->isAdmin() && $request->user()->id_user != $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        // Validasi berbeda untuk admin dan user biasa
        $rules = [
            'nama' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:user,email,' . $id . ',id_user',
            'no_telp' => 'sometimes|string|max:15',
        ];

        // Hanya admin yang bisa update role dan password user lain
        if ($request->user()->isAdmin() && $request->user()->id_user != $id) {
            $rules['role'] = 'sometimes|in:' . User::ROLE_ADMIN . ',' . User::ROLE_GEMBALA . ',' . User::ROLE_JEMAAT;
            if ($request->has('password')) {
                $rules['password'] = 'required|string|min:8';
            }
        } else if ($request->has('password')) {
            // User biasa harus menyertakan password lama untuk ganti password
            $rules['current_password'] = 'required|string';
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek password lama jika user biasa ganti password
        if (!$request->user()->isAdmin() && $request->has('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Password lama tidak sesuai'
                ], 422);
            }
        }

        // Update data user
        $updateData = $request->only(['nama', 'email', 'role', 'no_telp']);
        if ($request->has('password')) {
            $updateData['password'] = Hash::make($request->password);
        }
        
        $user->update($updateData);

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil diperbarui',
            'data' => $user
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        // Hanya admin yang bisa hapus user
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        try {
            $user = User::findOrFail($id);

            // Tidak bisa hapus diri sendiri
            if ($request->user()->id_user == $id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak dapat menghapus akun sendiri'
                ], 422);
            }

            $user->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'User berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Get statistik aktivitas user
     */
    public function getStats(Request $request, string $id)
    {
        try {
            $user = User::findOrFail($id);

            $stats = [
                'total_khotbah_didengar' => $user->doneKhotbahs()->count(),
                'total_kesaksian' => $user->kesaksians()->count(),
                'kesaksian_approved' => $user->kesaksians()
                    ->whereHas('statusKesaksian', function($q) {
                        $q->where('nama_status', 'approved');
                    })->count(),
                'last_activity' => $user->kesaksians()
                    ->latest()
                    ->first()?->created_at
            ];

            if ($user->isGembala()) {
                $stats['total_khotbah_dibuat'] = $user->khotbahs()->count();
            }

            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan'
            ], 404);
        }
    }
}
