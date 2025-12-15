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

    public function handle()
    {
        Log::info("▶️ SummarizeKhotbahJob dijalankan untuk ID: {$this->khotbahId}");

        $khotbah = Khotbah::find($this->khotbahId);

        if (!$khotbah) {
            Log::error("❌ Khotbah ID {$this->khotbahId} tidak ditemukan.");
            throw new \RuntimeException("Khotbah tidak ditemukan ID: {$this->khotbahId}");
        }

        try {
            // No progress tracking in DB

            $text = $khotbah->transkrip_awal;

            if (!$text || strlen($text) < 50) {
                Log::warning("⚠️ Teks terlalu pendek untuk diringkas. ID {$this->khotbahId}");
                $khotbah->update([
                    'ringkasan_awal' => '[Teks terlalu pendek untuk diringkas]',
                ]);
                return;
            }

            $service = new SummarizationService();
            Log::info("🔄 Mengirim teks ke FastAPI untuk ringkasan...");

            // Call summarize service
            $summaryData = $service->summarize($text);
            Log::info("📥 Ringkasan diterima dari API:", $summaryData);

            // Pastikan selalu ada text summary
            $summaryText = $this->stripMarkdown($summaryData['summary'] ?? null);

            if (!$summaryText) {
                Log::warning("⚠️ API tidak mengembalikan ringkasan, menggunakan fallback");
                $summaryText = $this->stripMarkdown("[Ringkasan Otomatis]\n" . substr($text, 0, 500));
            }

            // Update DB dengan ringkasan - SUCCESS
            $khotbah->update([
                'ringkasan_awal' => $summaryText,
            ]);

            Log::info("✅ Ringkasan berhasil disimpan untuk khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {
            Log::error("❌ ERROR SummarizeKhotbahJob: " . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            // No DB processing_* tracking per new flow
            
            // Throw untuk failed handler
            throw $e;
        }
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception)
    {
        $khotbah = Khotbah::find($this->khotbahId);
        if ($khotbah) {
            // No DB processing_* tracking per new flow
            
            Log::error("SummarizeKhotbahJob FAILED for khotbah {$this->khotbahId}: {$exception->getMessage()}");
        }
    }

    private function stripMarkdown(?string $text): string
    {
        if (!$text) return '';
        $clean = preg_replace('/\*\*|__|`|\*/', '', $text);
        // Remove simple markdown bullets/headers
        $clean = preg_replace('/^\s*[#>-]+\s*/m', '', $clean);
        // Collapse whitespace
        $clean = preg_replace('/[ \t]+/', ' ', $clean);
        $clean = preg_replace('/\n{2,}/', "\n\n", $clean);
        return trim($clean);
    }
}
