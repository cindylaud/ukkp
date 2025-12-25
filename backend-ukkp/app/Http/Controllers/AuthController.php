<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DirectMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'no_telp' => 'required|string|max:15',
        ]);

        // Generate username from email (part before @)
        $username = explode('@', $request->email)[0];
        
        // Ensure username is unique by appending numbers if needed
        $baseUsername = $username;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $user = User::create([
            'nama' => $request->nama,
            'username' => $username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_JEMAAT,  // Default role for registration
            'no_telp' => $request->no_telp,
            'is_verified' => false,
        ]);

        // Notify all admins about the new registration (DM inbox)
        try {
            $admins = User::where('role', User::ROLE_ADMIN)->get();
            foreach ($admins as $admin) {
                DirectMessage::create([
                    'sender_id' => $user->id_user, // from the new user
                    'receiver_id' => $admin->id_user,
                    'type' => 'notif',
                    'body' => "Pengguna baru mendaftar: {$user->nama} ({$user->email})\nUsername: {$user->username}\nSilakan verifikasi di Kelola Pengguna.",
                ]);
            }
        } catch (\Throwable $e) {
            // Silent fail: registration must succeed even if DM fails
        }

        return redirect()->route('login')->with('status', 'Registrasi berhasil! Silakan login untuk melanjutkan.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectAfterLogin(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    private function redirectAfterLogin(?\App\Models\User $user)
    {
        if (!$user) {
            return redirect()->route('home');
        }

        switch ($user->role) {
            case User::ROLE_ADMIN:
                return redirect()->route('admin.dashboard');
            case User::ROLE_GEMBALA:
                return redirect()->route('gembala.dashboard');
            case User::ROLE_JEMAAT:
            default:
                return redirect()->route('jemaat.dashboard');
        }
    }

    public function logout(Request $request)
    {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function me(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data' => $request->user()
        ]);
    }

    // Khusus Admin untuk membuat akun Gembala
    public function createGembala(Request $request)
    {
        // Pastikan yang request adalah admin
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'no_telp' => 'required|string|max:15',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $gembala = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_GEMBALA,
            'no_telp' => $request->no_telp,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Akun gembala berhasil dibuat',
            'data' => $gembala
        ], 201);
    }
}