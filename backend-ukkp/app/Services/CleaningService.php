<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class CleaningService
{
    private $client;
    private $projectId;
    private $location;
    private $model;
    private $host;

    public function __construct()
    {
        $this->client = new Client(['timeout' => 600, 'connect_timeout' => 30]);
        $this->projectId = env('GOOGLE_PROJECT_ID', 'peaceful-bruin-479114-h0');
        $this->location = env('VERTEX_LOCATION', 'us-central1');
        $this->model = env('VERTEX_CLEANING_MODEL', 'gemini-1.5-flash');
        $this->host = env('VERTEX_API_HOST', 'aiplatform.googleapis.com');
    }

    public function clean(string $rawText): string
    {
        if (empty(trim($rawText))) {
            return '';
        }

        try {
            // Panggil ChunkingService
            $chunking = new \App\Services\ChunkingService();
            // pecah teks menjadi potongan aman (3000 karakter untuk transkrip panjang)
            $chunks = $chunking->split($rawText, 3000);

            $cleanedChunks = [];

            foreach ($chunks as $i => $chunk) {
                $prompt = $this->buildCleaningPrompt($chunk);
                // panggil Gemini, tetapi selalu dengan output kecil yang aman
                $result = $this->callGeminiTrimmed($prompt);
                $cleanedChunks[] = $result;
                // Delay antar chunk untuk menghindari rate limit
                if ($i < count($chunks) - 1) {
                    usleep(500000); // 0.5 detik
                }
            }

            return implode("\n\n", $cleanedChunks);

        } catch (Exception $e) {
            throw new Exception("Text cleaning failed: " . $e->getMessage());
        }
    }

    private function buildCleaningPrompt(string $text): string
    {
        return "
Anda adalah ahli linguistik Bahasa Indonesia.

TUGAS:
- Tambahkan tanda baca lengkap (titik, koma, tanda tanya).
- Rapikan paragraf.
- Perbaiki bahasa menjadi formal tetapi tetap natural.
- Hilangkan kata-kata tidak baku (misal: 'tuh', 'gitu', 'loh', 'lah', 'kan', 'eee', 'anu').
- Jangan mengubah makna kalimat.
- Jangan merangkum.
- Output harus berupa teks final yang sudah rapi.

TEKS ASLI:
{$text}

HASIL:
";
    }

    private function callGemini(string $prompt): string
    {
        $endpoint = "https://{$this->host}/v1/projects/{$this->projectId}/locations/{$this->location}/publishers/google/models/{$this->model}:generateContent";

        $token = $this->getAccessToken();

        $response = $this->client->post($endpoint, [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 2048, // lebih aman
                ]
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);

        if (!isset($result['candidates'][0]['content']['parts'])) {
            throw new Exception("Gemini API returned invalid response");
        }

        $parts = $result['candidates'][0]['content']['parts'];

        $finalText = "";
        foreach ($parts as $p) {
            if (isset($p['text'])) {
                $finalText .= $p['text'] . " ";
            }
        }

        return trim($finalText);
    }

    private function callGeminiTrimmed(string $prompt): string
    {
        $endpoint = "https://{$this->host}/v1/projects/{$this->projectId}/locations/{$this->location}/publishers/google/models/{$this->model}:generateContent";

        $token = $this->getAccessToken();

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [ ['text' => $prompt] ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 2048
            ],
            'safetySettings' => [
                [ 'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_NONE' ],
                [ 'category' => 'HARM_CATEGORY_HARASSMENT', 'threshold' => 'BLOCK_NONE' ],
                [ 'category' => 'HARM_CATEGORY_HATE_SPEECH', 'threshold' => 'BLOCK_NONE' ],
                [ 'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_NONE' ]
            ]
        ];

        $tries = 0;
        $maxTries = 3;
        $lastException = null;
        while ($tries < $maxTries) {
            try {
                $response = $this->client->post($endpoint, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $payload
                ]);
                $status = $response->getStatusCode();
                $bodyRaw = $response->getBody()->getContents();
                $result = json_decode($bodyRaw, true);
                if (!isset($result['candidates'][0]['content']['parts'])) {
                    throw new Exception("Gemini API invalid response (status {$status}): {$bodyRaw}");
                }
                $final = "";
                foreach ($result['candidates'][0]['content']['parts'] as $p) {
                    if (isset($p['text'])) $final .= $p['text'] . " ";
                }
                return trim($final);
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                $resp = $e->getResponse();
                $code = $resp ? $resp->getStatusCode() : $e->getCode();
                $body = $resp ? $resp->getBody()->getContents() : $e->getMessage();
                $lastException = new Exception("Gemini request failed (HTTP {$code}): {$body}");
                if ($code === 429 || strpos($body, '429') !== false) {
                    sleep(5);
                    $tries++;
                    continue;
                }
                throw $lastException;
            } catch (Exception $e) {
                $lastException = $e;
                if ($e->getCode() === 429 || strpos($e->getMessage(), '429') !== false) {
                    sleep(5);
                    $tries++;
                    continue;
                }
                throw $e;
            }
        }
        throw $lastException ?? new Exception('Gemini request failed after retries');
    }

    private function getAccessToken(): string
    {
        $auth = new \App\Services\VertexAuthService();
        return $auth->getAccessToken();
    }
}
