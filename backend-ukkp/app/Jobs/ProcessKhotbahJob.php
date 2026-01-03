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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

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

    private function transcriptKey()
    {
        return "khotbah_transcript_{$this->khotbahId}";
    }

    private function summaryKey()
    {
        return "khotbah_summary_{$this->khotbahId}";
    }

    private function durationKey()
    {
        return "khotbah_duration_{$this->khotbahId}";
    }

    /**
     * Update cache with progress
     */
    private function updateProgress($percentage, $status = 'processing')
    {
        Cache::put($this->progressKey(), $percentage, now()->addHours(24));
        Cache::put($this->statusKey(), $status, now()->addHours(24));
        Log::info("ProcessKhotbahJob: Progress {$percentage}% | Status: {$status}");
    }

    public function handle()
    {
        $khotbah = Khotbah::find($this->khotbahId);

        if (!$khotbah) {
            Log::error("ProcessKhotbahJob: Khotbah tidak ditemukan (ID: {$this->khotbahId})");
            $this->updateProgress(0, 'failed');
            return;
        }

        try {
            // Initialize progress tracking immediately
            $this->updateProgress(0, 'started');
            Log::info("ProcessKhotbahJob: ===== MULAI PROSES ===== ID {$this->khotbahId}");
            
            $this->updateProgress(10, 'processing');

            // === STEP 1: SPEECH TO TEXT (Progress: 10-70%) ===
            Log::info("ProcessKhotbahJob: Memulai STT untuk GCS: {$khotbah->audio_file}");
            $this->updateProgress(20, 'processing');

            $sttService = new SpeechToTextService();
            $sttResult = $sttService->transcribe($khotbah->audio_file);

            $this->updateProgress(50, 'processing');

            $rawTranscript = $sttResult['raw_transcript'] ?? '';
            $cleanedByGoogle = $sttResult['cleaned_transcript'] ?? '';
            $formatted = $sttResult['formatted_transcript'] ?? '';

            Log::info("=== DEBUG STT OUTPUT ===");
            Log::info("RAW TRANSCRIPT LENGTH: " . strlen($rawTranscript) . " characters");
            Log::info("CLEANED BY GOOGLE LENGTH: " . strlen($cleanedByGoogle) . " characters");

            if (!$rawTranscript) {
                throw new \RuntimeException("STT tidak menghasilkan transkrip");
            }

            $this->updateProgress(65, 'processing');
            Log::info("ProcessKhotbahJob: STT berhasil");

            // === STEP 3: AI REFINEMENT (Progress: 70-85%) ===
            $this->updateProgress(70, 'processing');
            $initialText = $formatted ?: ($cleanedByGoogle ?: $rawTranscript);

            $cleanService = new CleaningService();
            $finalText = $cleanService->processTranskripWithAI($initialText);

            $this->updateProgress(85, 'processing');

            Log::info("=== DEBUG FINAL TEXT ===");
            Log::info("FINAL TEXT LENGTH: " . strlen($finalText) . " characters");

            if (empty(trim($finalText))) {
                throw new \RuntimeException("Hasil transkrip kosong setelah processing!");
            }

            // === STEP 4: SAVE TRANSCRIPT (Progress: 90%) ===
            $this->updateProgress(90, 'processing');

            Cache::put($this->transcriptKey(), $finalText, now()->addHours(24));
            $khotbah->update(['transkrip_awal' => $finalText]);

            Log::info("ProcessKhotbahJob: ✅ Transkrip berhasil disimpan ({" . strlen($finalText) . "} chars)");

            // === STEP 5: DISPATCH SUMMARIZATION (Progress: 95%) ===
            $this->updateProgress(95, 'processing');
            Log::info("ProcessKhotbahJob: Mengirim job summarization...");

            \App\Jobs\SummarizeKhotbahJob::dispatch($khotbah->id_khotbah)->delay(now()->addSeconds(2));

            // === COMPLETE (Progress: 100%) ===
            $this->updateProgress(100, 'done');
            Log::info("ProcessKhotbahJob: ✅ SELESAI - Khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {
            Log::error("ProcessKhotbahJob ERROR: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            $this->updateProgress(0, 'failed');
            throw $e;
        }
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception)
    {
        Log::error("ProcessKhotbahJob FAILED for khotbah {$this->khotbahId}: {$exception->getMessage()}");
        $this->updateProgress(0, 'failed');
    }
}
