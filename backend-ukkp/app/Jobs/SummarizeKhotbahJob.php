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
use Illuminate\Support\Facades\Cache;

class SummarizeKhotbahJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $khotbahId;
    public $timeout = 900; // 15 minutes
    public $tries = 3;

    public function backoff()
    {
        return [10, 30, 60];
    }

    public function __construct($khotbahId)
    {
        $this->khotbahId = $khotbahId;
    }

    /**
     * Cache key helpers
     */
    private function progressKey()
    {
        return "khotbah_progress_{$this->khotbahId}";
    }

    private function statusKey()
    {
        return "khotbah_status_{$this->khotbahId}";
    }

    private function summaryKey()
    {
        return "khotbah_summary_{$this->khotbahId}";
    }

    /**
     * Update cache with progress
     */
    private function updateProgress($percentage, $status = 'processing')
    {
        Cache::put($this->progressKey(), $percentage, now()->addHours(24));
        Cache::put($this->statusKey(), $status, now()->addHours(24));
        Log::info("SummarizeKhotbahJob: Progress {$percentage}% | Status: {$status}");
    }

    public function handle()
    {
        Log::info("▶️ SummarizeKhotbahJob dijalankan untuk ID: {$this->khotbahId}");

        $khotbah = Khotbah::find($this->khotbahId);

        if (!$khotbah) {
            Log::error("❌ Khotbah ID {$this->khotbahId} tidak ditemukan.");
            $this->updateProgress(100, 'failed');
            throw new \RuntimeException("Khotbah tidak ditemukan ID: {$this->khotbahId}");
        }

        try {
            // === STEP 1: CHECK TEXT ===
            $this->updateProgress(95, 'processing');
            $text = $khotbah->transkrip_awal;

            if (!$text || strlen($text) < 50) {
                Log::warning("⚠️ Teks terlalu pendek untuk diringkas. ID {$this->khotbahId}");
                $fallbackSummary = '[Teks terlalu pendek untuk diringkas]';
                Cache::put($this->summaryKey(), $fallbackSummary, now()->addHours(24));
                $khotbah->update(['ringkasan_awal' => $fallbackSummary]);
                $this->updateProgress(100, 'done');
                return;
            }

            // === STEP 2: GENERATE SUMMARY ===
            $this->updateProgress(97, 'processing');
            $service = new SummarizationService();
            Log::info("🔄 Mengirim teks ke FastAPI untuk ringkasan...");

            $summaryData = $service->summarize($text);
            Log::info("📥 Ringkasan diterima dari API");

            // === STEP 3: SAVE SUMMARY ===
            $summaryText = $this->stripMarkdown($summaryData['summary'] ?? null);

            if (!$summaryText) {
                Log::warning("⚠️ API tidak mengembalikan ringkasan, menggunakan fallback");
                $summaryText = $this->stripMarkdown("[Ringkasan Otomatis]\n" . substr($text, 0, 500));
            }

            Cache::put($this->summaryKey(), $summaryText, now()->addHours(24));
            $khotbah->update(['ringkasan_awal' => $summaryText]);

            $this->updateProgress(100, 'done');
            Log::info("✅ Ringkasan berhasil disimpan untuk khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {
            Log::error("❌ ERROR SummarizeKhotbahJob: " . $e->getMessage());
            Log::error($e->getTraceAsString());
            $this->updateProgress(100, 'failed');
            throw $e;
        }
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception)
    {
        Log::error("SummarizeKhotbahJob FAILED for khotbah {$this->khotbahId}: {$exception->getMessage()}");
        $this->updateProgress(100, 'failed');
    }

    private function stripMarkdown(?string $text): string
    {
        if (!$text) return '';
        $clean = preg_replace('/\*\*|__|`|\*/', '', $text);
        $clean = preg_replace('/^\s*[#>-]+\s*/m', '', $clean);
        return trim($clean);
    }
}
