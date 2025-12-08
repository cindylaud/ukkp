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
