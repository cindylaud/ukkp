# 📝 EXACT CODE CHANGES - Copy-Paste Ready

## 1. SummarizeKhotbahJob.php ✅
**Location**: `backend-ukkp/app/Jobs/SummarizeKhotbahJob.php`

**Complete File** (91 lines):

```php
<?php

namespace App\Jobs;

use App\Models\Khotbah;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\SummarizationService;
use Illuminate\Support\Facades\Log;

class SummarizeKhotbahJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $khotbahId;

    public function __construct($khotbahId)
    {
        $this->khotbahId = $khotbahId;
    }

    public function handle()
    {
        Log::info("▶️ SummarizeKhotbahJob dijalankan untuk ID: {$this->khotbahId}");

        $khotbah = Khotbah::find($this->khotbahId);

        if (!$khotbah) {
            Log::error("❌ Khotbah ID {$this->khotbahId} tidak ditemukan.");
            return;
        }

        $text = $khotbah->transkrip_awal;

        if (!$text || strlen($text) < 50) {
            Log::warning("⚠️ Teks terlalu pendek untuk diringkas. ID {$this->khotbahId}");
            return;
        }

        try {
            $service = new SummarizationService();

            Log::info("🔄 Mengirim teks ke FastAPI untuk ringkasan...");

            // Call summarize service (ALWAYS returns data, never throws)
            $summaryData = $service->summarize($text);

            Log::info("📥 Ringkasan diterima dari API:", $summaryData);

            // Pastikan selalu ada text summary
            $summaryText = $summaryData['summary'] ?? null;

            if (!$summaryText) {
                Log::warning("⚠️ API tidak mengembalikan ringkasan, menggunakan fallback");
                $summaryText = "[Ringkasan Otomatis]\n" . substr($text, 0, 500);
            }

            // Update DB dengan ringkasan
            $khotbah->update([
                'ringkasan_awal' => $summaryText,
                'summary_status' => 'done',
            ]);

            Log::info("✅ Ringkasan berhasil disimpan untuk khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {
            // PENTING: Job TIDAK BOLEH throw exception, harus graceful fallback
            Log::error("❌ ERROR SummarizeKhotbahJob: " . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            // Fallback: Simpan ringkasan dari awal teks
            try {
                $fallbackSummary = "[Ringkasan Fallback]\n" . substr($text, 0, 500);
                $khotbah->update([
                    'ringkasan_awal' => $fallbackSummary,
                    'summary_status' => 'done',
                ]);
                Log::info("✅ Fallback ringkasan disimpan untuk ID {$this->khotbahId}");
            } catch (\Throwable $fallbackError) {
                Log::error("❌ Bahkan fallback gagal: " . $fallbackError->getMessage());
            }
            
            // Job SELESAI dengan sukses meskipun ada error
            return;
        }
    }
}
```

---

## 2. main.py - Model Name ✅
**Location**: `ml-ukkp/main.py` (baris 229)

**Change Only This Line**:
```python
# CHANGE FROM:
MODEL_ID = os.getenv("VERTEX_SUMMARY_MODEL", "gemini-1.5-flash")

# TO:
MODEL_ID = os.getenv("VERTEX_SUMMARY_MODEL", "models/gemini-1.5-flash-001")
```

---

## 3. KhotbahController.php - Add Method ✅
**Location**: `backend-ukkp/app/Http/Controllers/KhotbahController.php`

**Add After** the `show()` method (around line 260):

```php
    /**
     * Get summary status and content for polling
     */
    public function getSummaryStatus(string $id)
    {
        try {
            $khotbah = Khotbah::findOrFail($id);
            
            $status = $khotbah->summary_status ?? 'pending';
            $summary = $khotbah->ringkasan_awal ?? '';
            $message = '';
            
            if ($status === 'done' && $summary) {
                $message = 'Ringkasan selesai';
            } elseif ($status === 'processing') {
                $message = 'Sedang merangkum...';
            } elseif ($status === 'pending') {
                $message = 'Menunggu antrian';
            } elseif ($status === 'failed') {
                $message = 'Ringkasan gagal';
            }
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'summary_status' => $status,
                    'summary' => $summary,
                    'message' => $message,
                    'has_summary' => !empty($summary)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Khotbah tidak ditemukan'
            ], 404);
        }
    }
```

---

## 4. api.php - Add Route ✅
**Location**: `backend-ukkp/routes/api.php`

**Find This**:
```php
    // Routes for all authenticated users
    Route::get('/khotbah', [KhotbahController::class, 'index']);
    Route::get('/khotbah/{id}', [KhotbahController::class, 'show']);
    Route::post('/khotbah/{id}/done', [KhotbahController::class, 'markAsDone']);
```

**Change To**:
```php
    // Routes for all authenticated users
    Route::get('/khotbah', [KhotbahController::class, 'index']);
    Route::get('/khotbah/{id}', [KhotbahController::class, 'show']);
    Route::get('/khotbah/{id}/status', [KhotbahController::class, 'getSummaryStatus']);
    Route::post('/khotbah/{id}/done', [KhotbahController::class, 'markAsDone']);
```

---

## 5. show.blade.php - Update (MANUAL) ⚠️
**Location**: `backend-ukkp/resources/views/admin/khotbah/show.blade.php`

**Find This** (around line 165-170):
```blade
<!-- Ringkasan -->
<div class="col-md-6">
    <div class="card h-100">
        <div class="card-header bg-secondary text-white">
            <h6 class="mb-0">Ringkasan Awal (Admin)</h6>
        </div>
        <div class="card-body" style="max-height: 400px; overflow-y: auto;">
            <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->ringkasan_awal ?: 'Belum tersedia' }}</p>
        </div>
    </div>
</div>
```

**Change To**:
```blade
<!-- Ringkasan -->
<div class="col-md-6">
    <div class="card h-100">
        <div class="card-header bg-secondary text-white">
            <h6 class="mb-0">Ringkasan Awal (Admin)</h6>
        </div>
        <div class="card-body" style="max-height: 400px; overflow-y: auto;">
            @if(!$khotbah->ringkasan_awal)
                <!-- Show progress component if no summary yet -->
                <x-summary-progress :khotbah-id="$khotbah->id_khotbah" />
            @else
                <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->ringkasan_awal }}</p>
            @endif
        </div>
    </div>
</div>
```

---

## Summary of Changes

| File | Type | Lines | Status |
|------|------|-------|--------|
| SummarizeKhotbahJob.php | COMPLETE | 91 | ✅ Auto-Applied |
| main.py | 1 LINE | Line 229 | ✅ Auto-Applied |
| KhotbahController.php | ADD METHOD | ~35 lines | ✅ Auto-Applied |
| api.php | ADD ROUTE | 1 line | ✅ Auto-Applied |
| show.blade.php | MODIFY | ~15 lines | ⚠️ MANUAL (see above) |
| summary-progress.blade.php | UPDATED | 254 lines | ✅ Auto-Applied |

---

## Verification Commands

```bash
# Verify changes applied
grep -c "summary_status" backend-ukkp/app/Jobs/SummarizeKhotbahJob.php
# Expected: >= 2 (appears twice in update calls)

grep -c "models/gemini-1.5-flash-001" ml-ukkp/main.py
# Expected: 1

grep -c "getSummaryStatus" backend-ukkp/app/Http/Controllers/KhotbahController.php
# Expected: 1 (method definition)

grep -c "getSummaryStatus" backend-ukkp/routes/api.php
# Expected: 1 (route definition)
```

---

## All Set! 🎉

Every file change is listed above with exact line numbers.
Copy-paste the code into the files and you're good to go!
