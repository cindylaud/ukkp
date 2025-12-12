<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;
use Illuminate\Support\Facades\Log;

class SpeechToTextService
{
    private $fastApiUrl;
    private $client;

    public function __construct()
    {
        $this->fastApiUrl = env('FASTAPI_STT_URL', 'http://127.0.0.1:8001/transcribe');
        $this->client = new Client([
            'timeout' => 1800,
            'connect_timeout' => 30,
        ]);
    }

    public function transcribe(string $gcsPath): array
    {
        Log::info("SpeechToTextService: Sending STT request", [
            'url' => $this->fastApiUrl,
            'gcs_path' => $gcsPath
        ]);

        try {
            $response = $this->client->post($this->fastApiUrl, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ],
                'json' => [
                    'gcs_path' => $gcsPath   // ← PERBAIKAN PENTING
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            return [
                'raw_transcript' => $result['raw_transcript'] ?? '',
                'cleaned_transcript' => $result['cleaned_transcript'] ?? '',
                'formatted_transcript' => $result['formatted_transcript'] ?? '',
            ];

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            throw new Exception("STT gagal: " . $e->getMessage());
        } catch (Exception $e) {
            throw new Exception("STT gagal: " . $e->getMessage());
        }
    }
}
