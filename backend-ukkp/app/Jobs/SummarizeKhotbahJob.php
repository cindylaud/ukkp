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
        $khotbah = Khotbah::find($this->khotbahId);

        if (!$khotbah) {
            Log::error("SummarizeKhotbahJob: Khotbah tidak ditemukan (ID {$this->khotbahId})");
            return;
        }

        try {
            Log::info("SummarizeKhotbahJob: Memulai ringkasan untuk khotbah ID {$this->khotbahId}");

            $text = $khotbah->transkrip_awal;

            if (!$text || strlen($text) < 50) {
                throw new \RuntimeException("Teks untuk ringkasan terlalu pendek.");
            }

            $service = new SummarizationService();

            // LLM Summaries
            $summary = $service->summarize($text);

            // Save to DB
            $khotbah->update([
                'ringkasan_awal' => $summary['summary'] ?? '',
                'pesan_utama'    => $summary['main_message'] ?? '',
            ]);

            Log::info("SummarizeKhotbahJob: Berhasil merangkum khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {
            Log::error("SummarizeKhotbahJob ERROR: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            // Re-throw untuk failed job handling
            throw $e;
        }
    }
}
