<?php

namespace App\Jobs;

use App\Models\Khotbah;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\SpeechToTextService;
use App\Services\CleaningService;
use Illuminate\Support\Facades\Log;

class ProcessKhotbahJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $khotbahId;
    public $timeout = 1800; // 30 minutes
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
        $khotbah = Khotbah::find($this->khotbahId);

        if (!$khotbah) {
            Log::error("ProcessKhotbahJob: Khotbah tidak ditemukan (ID: {$this->khotbahId})");
            return;
        }

        try {
            // No DB processing_* tracking per new flow

            Log::info("ProcessKhotbahJob: Memulai STT untuk GCS: {$khotbah->audio_file}");

            // ---- RUN STT (progress 20-50) ----
            $sttService = new SpeechToTextService();
            $sttResult = $sttService->transcribe($khotbah->audio_file);

            // No progress tracking

            $rawTranscript = $sttResult['raw_transcript'] ?? '';
            $cleanedByGoogle = $sttResult['cleaned_transcript'] ?? '';
            $formatted = $sttResult['formatted_transcript'] ?? '';

            // FIXED: Critical logging untuk debug STT output
            Log::info("=== DEBUG STT OUTPUT ===");
            Log::info("RAW TRANSCRIPT LENGTH: " . strlen($rawTranscript) . " characters");
            Log::info("RAW PREVIEW (first 300 chars): " . substr($rawTranscript, 0, 300));
            Log::info("RAW PREVIEW (last 200 chars): " . substr($rawTranscript, -200));
            Log::info("CLEANED BY GOOGLE LENGTH: " . strlen($cleanedByGoogle) . " characters");

            if (!$rawTranscript) {
                throw new \RuntimeException("STT tidak menghasilkan transkrip");
            }

            Log::info("ProcessKhotbahJob: STT berhasil, melanjutkan ke AI Studio untuk narasi pembaca...");

            // No progress tracking

            // Pilih sumber terbaik untuk diproses AI (formatted > cleaned > raw)
            $initialText = $formatted ?: ($cleanedByGoogle ?: $rawTranscript);

            // AI refinement (progress 50-80)
            $cleanService = new CleaningService();
            $finalText = $cleanService->processTranskripWithAI($initialText);
            
            // No progress tracking

            // Log hasil final
            Log::info("=== DEBUG FINAL TEXT ===");
            Log::info("FORMATTED LENGTH: " . strlen($formatted) . " characters");
            Log::info("FINAL TEXT LENGTH: " . strlen($finalText) . " characters");
            Log::info("FINAL PREVIEW (first 500 chars): " . substr($finalText, 0, 500));
            Log::info("FINAL PREVIEW (last 300 chars): " . substr($finalText, -300));

            // Validasi tidak kosong
            if (empty(trim($finalText))) {
                throw new \RuntimeException("Hasil transkrip kosong setelah processing!");
            }

            // ---- SAVE FINAL ----
            $khotbah->update([
                'transkrip_awal' => $finalText,
            ]);

            Log::info("ProcessKhotbahJob: ✅ BERHASIL memproses khotbah ID {$this->khotbahId}");
            Log::info("ProcessKhotbahJob: ✅ Final transcript saved: " . strlen($finalText) . " characters");

            // Dispatch summarization job
            \App\Jobs\SummarizeKhotbahJob::dispatch($khotbah->id_khotbah)->delay(now()->addSeconds(2));

        } catch (\Exception $e) {
            Log::error("ProcessKhotbahJob ERROR: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            // Do not store processing_* or audio_* state; only log
            
            // Re-throw untuk failed job handling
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
            
            Log::error("ProcessKhotbahJob FAILED for khotbah {$this->khotbahId}: {$exception->getMessage()}");
        }
    }
}
