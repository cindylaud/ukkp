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
            Log::error("SummarizeKhotbahJob: Khotbah tidak ditemukan (ID: {$this->khotbahId})");
            return;
        }

        try {
            // Pastikan transkrip sudah ada
            if (empty($khotbah->transkrip_awal)) {
                throw new \RuntimeException('Transkrip belum tersedia. Lakukan proses cleaning terlebih dahulu.');
            }

            // ============================
            // 1. SUMMARIZE (LLM)
            // ============================
            $khotbah->update([
                'processing_status'  => 'running-summary',
                'processing_percent' => 20,
                'processing_message' => 'Membuat ringkasan...'
            ]);

            $summarizationService = new SummarizationService();
            $summaryResult = $summarizationService->summarize($khotbah->transkrip_awal);
            
            $summaryText = $summaryResult['summary'] ?? '';
            $mainMessage = $summaryResult['main_message'] ?? '';

            if (!$summaryText) {
                throw new \RuntimeException('Summarization menghasilkan ringkasan kosong');
            }

            // ============================
            // 2. SIMPAN KE DATABASE
            // ============================
            $combinedSummary = $summaryText;
            if ($mainMessage) {
                $combinedSummary .= "\n\n=== PESAN UTAMA ===\n" . $mainMessage;
            }

            $khotbah->update([
                'ringkasan_awal'      => $combinedSummary,
                'processing_status'   => 'done',
                'processing_percent'  => 100,
                'processing_message'  => 'Ringkasan selesai dibuat.',
            ]);

            Log::info("SummarizeKhotbahJob: Berhasil membuat ringkasan khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {
            Log::error("SummarizeKhotbahJob Error: " . $e->getMessage());

            // Simpan error ke database
            $khotbah->update([
                'processing_status'  => 'summary-error',
                'processing_percent' => 100,
                'processing_message' => 'Gagal membuat ringkasan: ' . $e->getMessage(),
            ]);
        }
    }
}
