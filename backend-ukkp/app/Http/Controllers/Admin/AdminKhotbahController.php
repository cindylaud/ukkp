<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\RiwayatValidasi;
use App\Models\StatusKhotbah;
use App\Helpers\KitabHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKhotbahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Khotbah::with(['topiks', 'statusKhotbah']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status_khotbah_id', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $khotbahs = $query->orderBy('created_at', 'desc')->paginate(10);
        $statuses = StatusKhotbah::all();

        return view('admin.khotbah.index', compact('khotbahs', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $topiks = \App\Models\TopikKhotbah::orderBy('nama_topik')->get();
        
        // Get distinct kitab singkatan from database
        $kitabsFromDb = \App\Models\AyatReferensi::select('kitab')
            ->distinct()
            ->pluck('kitab');
        
        // Get ordered kitab list (singkatan => nama lengkap) using helper
        $kitabs = KitabHelper::getOrderedKitabs($kitabsFromDb);
        
        return view('admin.khotbah.create', compact('topiks', 'kitabs'));
    }
    
    /**
     * API: Get pasal list by kitab
     */
    public function getPasal($kitab)
    {
        $pasals = \App\Models\AyatReferensi::where('kitab', $kitab)
            ->select('pasal')
            ->distinct()
            ->orderByRaw('CAST(pasal AS UNSIGNED)')
            ->pluck('pasal');
        
        return response()->json($pasals);
    }
    
    /**
     * API: Get ayat list by kitab and pasal
     */
    public function getAyat($kitab, $pasal)
    {
        $ayats = \App\Models\AyatReferensi::where('kitab', $kitab)
            ->where('pasal', $pasal)
            ->select('ayat', 'id_ayat_referensi', 'firman')
            ->get()
            ->sortBy(function($item) {
                // Extract first number from ayat (handles "16", "16-17", "16a", etc)
                preg_match('/^(\d+)/', $item->ayat, $matches);
                return isset($matches[1]) ? (int)$matches[1] : 0;
            })
            ->values(); // Reset array keys after sorting
        
        return response()->json($ayats);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'nama_pengkhotbah' => 'required|string|max:100',
            'audio_file' => 'required|file|mimes:mp3,wav|max:10240',
            'durasi' => 'required|integer',
            'tanggal' => 'required|date'
        ]);

        $audioPath = $request->file('audio_file')->store('khotbah/audio');

        $khotbah = Khotbah::create([
            'judul' => $validated['judul'],
            'nama_pengkhotbah' => $validated['nama_pengkhotbah'],
            'audio_file' => $audioPath,
            'durasi' => $validated['durasi'],
            'tanggal' => $validated['tanggal'],
            'status_khotbah_id' => 1 // Draft status
        ]);

        // Process speech-to-text and TextRank here
        // This should be handled by a job queue

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil diunggah dan sedang diproses');
    }

    /**
     * Validate transcription and summary
     */
    public function validate(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'validasi_transkrip' => 'required|in:setuju,revisi',
            'validasi_ringkasan' => 'required|in:setuju,revisi',
            'transkrip_final' => 'required_if:validasi_transkrip,revisi',
            'ringkasan_final' => 'required_if:validasi_ringkasan,revisi'
        ]);

        RiwayatValidasi::create([
            'khotbah_id' => $khotbah->id,
            'validasi_transkrip' => $validated['validasi_transkrip'],
            'validasi_ringkasan' => $validated['validasi_ringkasan'],
            'transkrip_final' => $validated['transkrip_final'] ?? null,
            'ringkasan_final' => $validated['ringkasan_final'] ?? null
        ]);

        $khotbah->status_khotbah_id = 2; // Set to validated
        $khotbah->save();

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', 'Validasi berhasil disimpan');
    }

    /**
     * Publish the sermon
     */
    public function publish(Khotbah $khotbah)
    {
        if ($khotbah->status_khotbah_id !== 2) {
            return back()->with('error', 'Khotbah harus divalidasi terlebih dahulu');
        }

        $khotbah->status_khotbah_id = 3; // Set to published
        $khotbah->save();

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil dipublikasikan');
    }

    /**
     * Show details of a sermon
     */
    public function show(Khotbah $khotbah)
    {
        $khotbah->load(['topiks', 'statusKhotbah', 'riwayatValidasi']);
        return view('admin.khotbah.show', compact('khotbah'));
    }

    /**
     * Show edit form
     */
    public function edit(Khotbah $khotbah)
    {
        return view('admin.khotbah.edit', compact('khotbah'));
    }

    /**
     * Update the sermon
     */
    public function update(Request $request, Khotbah $khotbah)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'nama_pengkhotbah' => 'required|string|max:100',
            'audio_file' => 'nullable|file|mimes:mp3,wav|max:10240',
            'durasi' => 'required|integer',
            'tanggal' => 'required|date'
        ]);

        if ($request->hasFile('audio_file')) {
            Storage::delete($khotbah->audio_file);
            $validated['audio_file'] = $request->file('audio_file')->store('khotbah/audio');
        }

        $khotbah->update($validated);

        return redirect()->route('admin.khotbah.show', $khotbah)
            ->with('success', 'Khotbah berhasil diperbarui');
    }

    /**
     * Delete the sermon
     */
    public function destroy(Khotbah $khotbah)
    {
        Storage::delete($khotbah->audio_file);
        $khotbah->delete();

        return redirect()->route('admin.khotbah.index')
            ->with('success', 'Khotbah berhasil dihapus');
    }
}