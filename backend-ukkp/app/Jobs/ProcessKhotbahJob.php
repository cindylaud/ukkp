<?php

namespace App\Jobs;

use App\Models\Khotbah;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use App\Services\SpeechToTextService;
use Illuminate\Support\Facades\Log;

class ProcessKhotbahJob implements ShouldQueue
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
            Log::error("ProcessKhotbahJob: Khotbah tidak ditemukan (ID: {$this->khotbahId})");
            return;
        }

        try {
            $sttService = new SpeechToTextService();

            // Mark as running STT
            $khotbah->update([
                'processing_status'  => 'running-stt',
                'processing_percent' => 10,
                'processing_message' => 'Mengirim audio ke layanan STT'
            ]);

            // ============================
            // 1. CALL STT API (Long Running)
            // ============================
            Log::info("ProcessKhotbahJob: Mengirim ke STT API: " . $khotbah->audio_file);

            $rawTranscript = $sttService->transcribe($khotbah->audio_file);

            $khotbah->update([
                'processing_status'  => 'running-stt',
                'processing_percent' => 40,
                'processing_message' => 'STT sedang memproses...'
            ]);
            // ============================
            // 2. CLEAN TRANSCRIPT (LLM)
            // ============================
            $khotbah->update([
                'processing_status'  => 'running-clean',
                'processing_percent' => 55,
                'processing_message' => 'Membersihkan teks (LLM)...'
            ]);

            $cleaningService = new \App\Services\CleaningService();
            $cleanTranscript = $cleaningService->clean($rawTranscript);
            
            if (!$cleanTranscript) {
                throw new \RuntimeException('Cleaning menghasilkan teks kosong');
            }

            // ============================
            // 3. SIMPAN KE DATABASE (STT + CLEANING SELESAI)
            // ============================
            $khotbah->update([
                'transkrip_awal'      => $cleanTranscript,
                'processing_status'   => 'cleaned',
                'processing_percent'  => 100,
                'processing_message'  => 'Transkrip sudah dibersihkan. Klik "Buat Ringkasan" untuk melanjutkan.',
            ]);

            Log::info("ProcessKhotbahJob: Berhasil memproses khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {

            Log::error("ProcessKhotbahJob STT Error: " . $e->getMessage());

            // Simpan error ke database supaya admin bisa lihat
            $khotbah->update([
                'processing_status'  => 'error',
                'processing_percent' => 100,
                'processing_message' => $e->getMessage(),
            ]);
        }
    }
}
