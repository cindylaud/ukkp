<?php

namespace App\Jobs;

use App\Models\Khotbah;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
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
            $client = new Client(['timeout' => 3600]);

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

            $sttResponse = $client->post(env('FASTAPI_STT_URL'), [
                'form_params' => [
                    'gcs_path' => $khotbah->audio_file
                ]
            ]);

            $khotbah->update([
                'processing_status'  => 'running-stt',
                'processing_percent' => 40,
                'processing_message' => 'STT sedang memproses...'
            ]);

            $sttJson = json_decode($sttResponse->getBody(), true);
            $transcript = $sttJson['transcript'] ?? '';

            if (!$transcript) {
                Log::warning("ProcessKhotbahJob: STT menghasilkan transcript kosong.");
            }

            // ============================
            // 2. CALL SUMMARY API (JSON)
            // ============================
            $summaryText = "";

            if (!empty($transcript)) {
                $khotbah->update([
                    'processing_status'  => 'running-summary',
                    'processing_percent' => 70,
                    'processing_message' => 'Menyusun ringkasan...'
                ]);

                Log::info("ProcessKhotbahJob: Mengirim teks ke summarizer...");

                $summaryResponse = $client->post(env('FASTAPI_SUMMARIZE_URL'), [
                    'json' => [
                        'text' => $transcript
                    ]
                ]);

                $summaryJson = json_decode($summaryResponse->getBody(), true);
                $summaryText = $summaryJson['summary'] ?? '';
            }

            // ============================
            // 3. SIMPAN KE DATABASE
            // ============================
            $khotbah->update([
                'transkrip_awal'      => $transcript,
                'ringkasan_awal'      => $summaryText,
                'processing_status'   => 'done',
                'processing_percent'  => 100,
                'processing_message'  => 'Selesai diproses',
            ]);

            Log::info("ProcessKhotbahJob: Berhasil memproses khotbah ID {$this->khotbahId}");

        } catch (\Exception $e) {

            Log::error("ProcessKhotbahJob Error: " . $e->getMessage());

            // Simpan error ke database supaya admin bisa lihat
            $khotbah->update([
                'processing_status'  => 'error',
                'processing_percent' => 100,
                'processing_message' => $e->getMessage(),
            ]);
        }
    }
}
