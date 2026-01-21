<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // Filter by verification status
        if ($request->boolean('unverified')) {
            $query->where(function($q){
                $q->whereNull('is_verified')->orWhere('is_verified', false);
            });
        }

        // Search by name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('nama')->paginate(15);
        $newUsersCount = User::where('role','jemaat')->where('is_verified', false)->count();
        
        // Append query params to pagination links
        $users->appends($request->all());
        
        return view('admin.users.index', compact('users','newUsersCount'));
    }

    /**
     * Show create user form
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a new user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:50|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'no_telp' => 'required|string|max:45',
            'role' => 'required|in:jemaat,gembala,admin'
        ]);

        $validated['password'] = Hash::make($validated['password']);
        
        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dibuat');
    }

    /**
     * Show user details
     */
    public function show(User $user)
    {
        // Hitung statistik aktivitas user
        $stats = [
            // Khotbah yang sudah selesai dibaca
            'khotbah_selesai' => $user->doneKhotbahs()->count(),
            
            // Khotbah yang disukai
            'khotbah_disukai' => $user->likeKhotbahs()->count(),
            
            // Khotbah yang disimpan/bookmark
            'khotbah_disimpan' => $user->bookmarkKhotbahs()->count(),
            
            // Jumlah kesaksian yang dibuat
            'kesaksian_dibuat' => $user->kesaksians()->count(),
            
            // Jumlah refleksi yang dibuat
            'refleksi_dibuat' => $user->refleksis()->count(),
        ];
        
        // Khotbah dilihat: estimasi dari union khotbah yang pernah di-like, bookmark, refleksi, atau selesai
        $khotbahDilihatIds = collect()
            ->merge($user->likeKhotbahs()->pluck('id_khotbah'))
            ->merge($user->bookmarkKhotbahs()->pluck('id_khotbah'))
            ->merge($user->refleksis()->pluck('id_khotbah'))
            ->merge($user->doneKhotbahs()->pluck('id_khotbah'))
            ->unique();
        
        $stats['khotbah_dilihat'] = $khotbahDilihatIds->count();
        
        // Aktivitas terakhir (opsional)
        $lastActivity = [
            'last_done_khotbah' => $user->doneKhotbahs()->latest('tanggal_selesai')->first()?->tanggal_selesai,
            'last_kesaksian' => $user->kesaksians()->latest('id_kesaksian')->first()?->created_at,
            'last_refleksi' => $user->refleksis()->latest('created_at')->first()?->created_at,
        ];
        
        return view('admin.users.show', compact('user', 'stats', 'lastActivity'));
    }

    /**
     * Show edit user form
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => "required|string|email|max:255|unique:users,email,{$user->id_user}",
            'username' => "required|string|max:50|unique:users,username,{$user->id_user}",
            'password' => 'nullable|string|min:8|confirmed',
            'no_telp' => 'required|string|max:45',
            'role' => 'required|in:jemaat,gembala,admin'
        ]);

        if (isset($validated['password']) && $validated['password']) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.show', $user->id_user)
            ->with('success', 'User berhasil diperbarui');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus');
    }

    /**
     * Mark user as verified
     */
    public function verify(User $user)
    {
        $user->is_verified = true;
        $user->verified_at = now();
        $user->save();

        return redirect()->route('admin.users.show', $user->id_user)
            ->with('success', 'Pengguna telah diverifikasi');
    }
}