<?php
/**
 * SNIPPET: Tambahkan ke AdminKhotbahController.php
 * 
 * Location: app/Http/Controllers/Admin/AdminKhotbahController.php
 */

// Tambahkan use statement di atas:
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// ============================================
// METHOD: SUMMARIZE
// ============================================

/**
 * Generate ringkasan otomatis dari transkrip
 * 
 * Route: POST /admin/khotbah/{id}/summarize
 * 
 * @param Khotbah $khotbah
 * @return \Illuminate\Http\JsonResponse
 */
public function summarize(Khotbah $khotbah)
{
    try {
        Log::info("Summarize request for khotbah: {$khotbah->id}");
        
        // Pastikan ada transkrip
        if (!$khotbah->transkrip) {
            return response()->json([
                'error' => 'Transkrip tidak ada atau masih kosong',
                'message' => 'Silakan tunggu hingga transkrip selesai diproses'
            ], 400);
        }
        
        Log::info("Transkrip length: " . strlen($khotbah->transkrip));
        
        // Call FastAPI endpoint untuk membuat ringkasan
        // Gemini akan memproses transkrip dan membuat ringkasan
        $response = Http::timeout(600)  // 10 minutes timeout
            ->post(config('services.fastapi.url') . '/summarize', [
                'text' => $khotbah->transkrip,
                'max_length' => 500  // Optional: limit ringkasan ke 500 kata
            ]);
        
        if (!$response->successful()) {
            Log::error("FastAPI summarize error: " . $response->body());
            return response()->json([
                'error' => 'Gagal membuat ringkasan',
                'message' => 'Ada kesalahan pada server AI'
            ], 500);
        }
        
        $data = $response->json();
        
        Log::info("Summary generated successfully");
        Log::info("Summary length: " . strlen($data['summary'] ?? ''));
        
        return response()->json([
            'summary' => $data['summary'] ?? $data['ringkasan'] ?? '',
            'status' => 'success',
            'timestamp' => now()
        ]);
        
    } catch (\Exception $e) {
        Log::error("Summarize exception: " . $e->getMessage());
        
        return response()->json([
            'error' => 'Terjadi kesalahan',
            'message' => $e->getMessage()
        ], 500);
    }
}


// ============================================
// METHOD: SAVE SUMMARY
// ============================================

/**
 * Simpan ringkasan ke database
 * 
 * Route: POST /admin/khotbah/{id}/save-summary
 * 
 * @param Request $request
 * @param Khotbah $khotbah
 * @return \Illuminate\Http\JsonResponse
 */
public function saveSummary(Request $request, Khotbah $khotbah)
{
    try {
        Log::info("Save summary request for khotbah: {$khotbah->id}");
        
        // Validate input
        $validated = $request->validate([
            'summary' => 'required|string|max:5000'
        ]);
        
        // Simpan ke database
        $khotbah->ringkasan = $validated['summary'];
        $khotbah->ringkasan_generated_at = now();
        $khotbah->save();
        
        Log::info("Summary saved successfully for khotbah: {$khotbah->id}");
        
        return response()->json([
            'status' => 'success',
            'message' => 'Ringkasan berhasil disimpan',
            'timestamp' => now()
        ]);
        
    } catch (\Exception $e) {
        Log::error("Save summary exception: " . $e->getMessage());
        
        return response()->json([
            'error' => 'Terjadi kesalahan',
            'message' => $e->getMessage()
        ], 500);
    }
}


// ============================================
// UPDATE: MIGRATION UNTUK DATABASE
// ============================================

/**
 * Jalankan migration ini untuk add ringkasan columns:
 * 
 * php artisan make:migration add_ringkasan_columns_to_khotbahs
 */

// File: database/migrations/YYYY_MM_DD_HHMMSS_add_ringkasan_columns_to_khotbahs.php
public function up()
{
    Schema::table('khotbahs', function (Blueprint $table) {
        // Add columns jika belum ada
        if (!Schema::hasColumn('khotbahs', 'ringkasan')) {
            $table->longText('ringkasan')->nullable()->comment('AI-generated summary');
        }
        
        if (!Schema::hasColumn('khotbahs', 'ringkasan_generated_at')) {
            $table->timestamp('ringkasan_generated_at')->nullable();
        }
    });
}

public function down()
{
    Schema::table('khotbahs', function (Blueprint $table) {
        $table->dropColumn(['ringkasan', 'ringkasan_generated_at']);
    });
}


// ============================================
// UPDATE: ROUTES
// ============================================

/**
 * routes/web.php
 * 
 * Tambahkan routes berikut di dalam admin route group:
 */

Route::middleware(['auth', 'admin'])->group(function () {
    // ... existing routes
    
    Route::post('/admin/khotbah/{khotbah}/summarize', [AdminKhotbahController::class, 'summarize']);
    Route::post('/admin/khotbah/{khotbah}/save-summary', [AdminKhotbahController::class, 'saveSummary']);
});


// ============================================
// UPDATE: ENVIRONMENT CONFIG
// ============================================

/**
 * .env
 * 
 * Pastikan ada:
 */

FASTAPI_URL=http://127.0.0.1:8001

/**
 * config/services.php
 * 
 * Tambahkan:
 */

'fastapi' => [
    'url' => env('FASTAPI_URL', 'http://127.0.0.1:8001'),
],


// ============================================
// USAGE DI BLADE
// ============================================

/**
 * resources/views/admin/khotbah/process.blade.php
 * 
 * Setelah transkrip section, tambahkan:
 */

@include('components.summary-section')

// Atau:
<x-summary-section :khotbah="$khotbah" />
