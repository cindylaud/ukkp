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
        if (!$khotbah) return;

        try {

            $client = new Client(['timeout' => 600]);

            // ==== 1. STT PAKAI GCS PATH ====
            $sttResponse = $client->post(env('FASTAPI_STT_URL'), [
                'form_params' => [
                    'gcs_path' => $khotbah->audio_file   // contoh: ukkp-audio/audio/123-file.mp3
                ]
            ]);

            $sttJson = json_decode($sttResponse->getBody(), true);
            $transcript = $sttJson['transcript'] ?? '';

            // ==== 2. SUMMARY ====
            $summaryText = '';
            if ($transcript) {
                $summaryResponse = $client->post(env('FASTAPI_SUMMARIZE_URL'), [
                    'form_params' => [
                        'text' => $transcript
                    ]
                ]);

                $summaryJson = json_decode($summaryResponse->getBody(), true);
                $summaryText = $summaryJson['summary'] ?? '';
            }

            // ==== 3. SIMPAN KE DATABASE ====
            $khotbah->update([
                'transkrip_awal' => $transcript,
                'ringkasan_awal' => $summaryText,
                'id_status_khotbah' => 2  // Selesai diproses
            ]);

        } catch (\Exception $e) {
            Log::error("ProcessKhotbahJob Error: " . $e->getMessage());

            $khotbah->update([
                'transkrip_awal' => '[ERROR] ' . $e->getMessage(),
            ]);
        }
    }
}
