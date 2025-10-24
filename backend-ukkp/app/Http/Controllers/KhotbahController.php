<?php

namespace App\Http\Controllers;

use App\Models\Khotbah;
use App\Models\TopikKhotbah;
use App\Models\AyatReferensi;
use App\Models\StatusKhotbah;
use App\Models\DoneKhotbah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KhotbahController extends Controller
{
    /**
     * Get list of all topics
     */
    public function getTopics()
    {
        $topics = TopikKhotbah::all();
        return response()->json([
            'status' => 'success',
            'data' => $topics
        ]);
    }

    /**
     * Create a new topic
     */
    public function createTopic(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_topik' => 'required|string|max:100|unique:topik_khotbah,nama_topik'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $topic = TopikKhotbah::create([
            'nama_topik' => $request->nama_topik
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Topik berhasil dibuat',
            'data' => $topic
        ], 201);
    }

    /**
     * Update an existing topic
     */
    public function updateTopic(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_topik' => 'required|string|max:100|unique:topik_khotbah,nama_topik,' . $id . ',id_topik_khotbah'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $topic = TopikKhotbah::findOrFail($id);
            $topic->update([
                'nama_topik' => $request->nama_topik
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Topik berhasil diperbarui',
                'data' => $topic
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Topik tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Delete a topic
     */
    public function deleteTopic(string $id)
    {
        try {
            $topic = TopikKhotbah::findOrFail($id);
            
            // Cek apakah topik masih digunakan
            if ($topic->khotbahs()->count() > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Topik masih digunakan di beberapa khotbah'
                ], 422);
            }

            $topic->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Topik berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Topik tidak ditemukan'
            ], 404);
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Query dasar
        $query = Khotbah::with(['user', 'status', 'topiks', 'ayatReferensis']);

        // Filter berdasarkan topik
        if ($request->has('topik')) {
            $query->whereHas('topiks', function($q) use ($request) {
                $q->where('id_topik_khotbah', $request->topik);
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter berdasarkan nama pengkhotbah
        if ($request->has('pengkhotbah')) {
            $query->where('nama_pengkhotbah', 'like', '%' . $request->pengkhotbah . '%');
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'tanggal_upload');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $khotbahs = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $khotbahs,
            'message' => 'Daftar khotbah berhasil diambil'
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
            'judul' => 'required|string|max:200',
            'nama_pengkhotbah' => 'required|string|max:100',
            'audio_file' => 'required|file|mimes:mp3,wav|max:51200', // max 50MB
            'tanggal' => 'required|date',
            'topik_khotbah' => 'required|array',
            'topik_khotbah.*' => 'exists:topik_khotbah,id_topik_khotbah',
            'ayat_referensi' => 'required|array',
            'ayat_referensi.*.kitab' => 'required|string',
            'ayat_referensi.*.pasal' => 'required|string',
            'ayat_referensi.*.ayat' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Upload audio file
            $audioPath = $request->file('audio_file')->store('khotbah/audio');

            // Buat record khotbah
            $khotbah = new Khotbah();
            $khotbah->judul = $request->judul;
            $khotbah->nama_pengkhotbah = $request->nama_pengkhotbah;
            $khotbah->audio_file = $audioPath;
            $khotbah->tanggal = $request->tanggal;
            $khotbah->id_user = Auth::id();
            $khotbah->id_status_khotbah = StatusKhotbah::where('nama_status', 'draft')->first()->id_status_khotbah;
            $khotbah->save();

            // Simpan topik khotbah
            $khotbah->topiks()->attach($request->topik_khotbah);

            // Simpan ayat referensi
            foreach ($request->ayat_referensi as $ayat) {
                $ayatRef = AyatReferensi::firstOrCreate([
                    'kitab' => $ayat['kitab'],
                    'pasal' => $ayat['pasal'],
                    'ayat' => $ayat['ayat']
                ]);
                $khotbah->ayatReferensis()->attach($ayatRef->id_ayat_referensi);
            }

            // Proses Speech-to-Text (akan diimplementasikan)
            $this->prosesTranskrip($khotbah);

            return response()->json([
                'status' => 'success',
                'message' => 'Khotbah berhasil diunggah dan sedang diproses',
                'data' => $khotbah
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Method untuk memproses transkrip (akan diimplementasikan dengan service Speech-to-Text)
    private function prosesTranskrip(Khotbah $khotbah)
    {
        // TODO: Implementasi Speech-to-Text
        // Untuk sementara hanya update status
        $khotbah->transkrip_awal = "Transkrip akan diproses...";
        $khotbah->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
