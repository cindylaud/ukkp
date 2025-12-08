<?php

namespace App\Jobs;

use App\Models\Khotbah;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\SpeechToTextService;
use Illuminate\Support\Facades\Log;

class ProcessKhotbahJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $khotbahId;
    public $timeout = 3600; // 1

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
            Log::info("ProcessKhotbahJob: Memulai STT untuk GCS: {$khotbah->audio_file}");

            // ---- RUN STT ----
            $sttService = new SpeechToTextService();
            $sttResult = $sttService->transcribe($khotbah->audio_file);

            $rawTranscript = $sttResult['raw_transcript'] ?? '';
            $cleanedByGoogle = $sttResult['cleaned_transcript'] ?? '';

            // FIXED: Critical logging untuk debug STT output
            Log::info("=== DEBUG STT OUTPUT ===");
            Log::info("RAW TRANSCRIPT LENGTH: " . strlen($rawTranscript) . " characters");
            Log::info("RAW PREVIEW (first 300 chars): " . substr($rawTranscript, 0, 300));
            Log::info("RAW PREVIEW (last 200 chars): " . substr($rawTranscript, -200));
            Log::info("CLEANED BY GOOGLE LENGTH: " . strlen($cleanedByGoogle) . " characters");

            if (!$rawTranscript) {
                throw new \RuntimeException("STT tidak menghasilkan transkrip");
            }

            Log::info("ProcessKhotbahJob: STT berhasil, menggunakan hasil formatted dari FastAPI...");

            // ---- USE FORMATTED RESULT DIRECTLY FROM FASTAPI ----
            // FIXED: Tidak pakai CleaningService lagi, langsung ambil dari FastAPI
            // FastAPI sudah handle: sermon_cleaner.py + transcript_formatter.py
            $formatted = $sttResult['formatted_transcript'] ?? '';
            $finalText = $formatted ?: ($cleanedByGoogle ?: $rawTranscript);
            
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

        } catch (\Exception $e) {
            Log::error("ProcessKhotbahJob ERROR: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            // FIXED: Simpan raw transcript sebagai fallback jika ada error
            if (isset($rawTranscript) && !empty($rawTranscript)) {
                Log::warning("ProcessKhotbahJob: Menyimpan raw transcript sebagai fallback...");
                $khotbah->update(['transkrip_awal' => $rawTranscript]);
            }
            
            // Re-throw untuk failed job handling
            throw $e;
        }
    }
}
