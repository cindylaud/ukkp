<?php

namespace App\Http\Controllers;

use App\Models\Refleksi;
use App\Models\Khotbah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class RefleksiController extends Controller
{
    /**
     * Store a new reflection.
     */
    public function store(Request $request, Khotbah $khotbah)
    {
        $payload = [
            'isi_refleksi' => trim((string) $request->input('isi_refleksi')),
        ];

        $validator = Validator::make($payload, [
            'isi_refleksi' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        Log::info('Refleksi store attempt', [
            'id_user' => Auth::id(),
            'id_khotbah' => $khotbah->id_khotbah,
            'content_length' => strlen($payload['isi_refleksi']),
            'ip' => $request->ip(),
        ]);

        $refleksi = Refleksi::create([
            'id_khotbah' => $khotbah->id_khotbah,
            'id_user' => Auth::id(),
            'isi_refleksi' => $payload['isi_refleksi'],
        ]);

        Log::info('Refleksi stored', [
            'id_refleksi' => $refleksi->id_refleksi,
            'id_user' => $refleksi->id_user,
            'id_khotbah' => $refleksi->id_khotbah,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Refleksi berhasil disimpan',
                'data' => $refleksi
            ]);
        }

        return back()->with('success', 'Refleksi berhasil disimpan');
    }

    /**
     * Delete a reflection.
     */
    public function destroy(Khotbah $khotbah, Refleksi $refleksi)
    {
        if ($refleksi->id_user !== Auth::id()) {
            if (request()->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak memiliki akses untuk menghapus refleksi ini'
                ], 403);
            }
            return back()->with('error', 'Tidak memiliki akses untuk menghapus refleksi ini');
        }

        $refleksi->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Refleksi berhasil dihapus'
            ]);
        }

        return back()->with('success', 'Refleksi berhasil dihapus');
    }
}