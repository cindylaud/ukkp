<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class CleaningService
{
    private $client;
    private $apiKey;
    private $model;

    public function __construct()
    {
        $this->client = new Client(['timeout' => 600, 'connect_timeout' => 30]);
        // Use Gemini API (AI Studio) for cleaning
        $this->apiKey = env('GEMINI_API_KEY');
        $this->model = env('GEMINI_MODEL', 'gemini-2.0-flash');
    }

    public function clean(string $rawText): string
    {
        return $this->cleanWithPrompt($rawText, [$this, 'buildCleaningPrompt']);
    }

    /**
     * Clean and transform into reader-facing narrative (remove first-person, filler, keep meaning).
     */
    public function cleanNarrative(string $rawText): string
    {
        return $this->cleanWithPrompt($rawText, [$this, 'buildNarrativePrompt']);
    }

    /**
     * End-to-end pipeline for STT output → reader-ready transcript.
     */
    public function processTranskripWithAI(string $rawSttText): string
    {
        return $this->cleanNarrative($rawSttText);
    }

    /**
     * Shared cleaning pipeline with customizable prompt builder.
     */
    private function cleanWithPrompt(string $rawText, callable $promptBuilder): string
    {
        if (empty(trim($rawText))) {
            \Log::warning("CleaningService: Input text is empty");
            return '';
        }

        try {
            // FIXED: Log input text statistics
            \Log::info("CleaningService: Starting cleaning process");
            \Log::info("CleaningService: Input length: " . strlen($rawText) . " characters");
            
            // Panggil ChunkingService
            $chunking = new \App\Services\ChunkingService();
            // pecah teks menjadi potongan aman (3000 karakter untuk transkrip panjang)
            $chunks = $chunking->split($rawText, 3000);

            // FIXED: Log chunk statistics
            \Log::info("CleaningService: Split into " . count($chunks) . " chunks");

            $cleanedChunks = [];

            foreach ($chunks as $i => $chunk) {
                // FIXED: Log per-chunk processing
                \Log::info("CleaningService: Processing chunk " . ($i + 1) . "/" . count($chunks) . " (length: " . strlen($chunk) . " chars)");
                
                $prompt = $promptBuilder($chunk);
                
                // FIXED: Retry 3x jika result kosong
                $result = $this->callGeminiTrimmed($prompt);
                
                // FIXED: Retry if empty
                $retryCount = 0;
                while (empty(trim($result)) && $retryCount < 3) {
                    $retryCount++;
                    \Log::warning("CleaningService: Chunk " . ($i + 1) . " returned empty result, retry #{$retryCount}...");
                    sleep(2);
                    $result = $this->callGeminiTrimmed($prompt);
                }
                
                // FIXED: Fallback ke chunk asli jika masih kosong
                if (empty(trim($result))) {
                    \Log::error("CleaningService: Chunk " . ($i + 1) . " still empty after 3 retries. Using original chunk.");
                    $result = $chunk;
                } else {
                    \Log::info("CleaningService: Chunk " . ($i + 1) . " cleaned successfully (output: " . strlen($result) . " chars)");
                }
                
                $cleanedChunks[] = $result;
                
                // Delay antar chunk untuk menghindari rate limit
                if ($i < count($chunks) - 1) {
                    usleep(500000); // 0.5 detik
                }
            }

            $finalText = implode("\n\n", $cleanedChunks);
            
            // FIXED: Log final statistics
            \Log::info("CleaningService: ✅ Cleaning complete");
            \Log::info("CleaningService: ✅ Output length: " . strlen($finalText) . " characters");
            \Log::info("CleaningService: ✅ Chunks processed: " . count($cleanedChunks));

            return $finalText;

        } catch (Exception $e) {
            \Log::error("CleaningService: Exception - " . $e->getMessage());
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

    private function buildNarrativePrompt(string $text): string
    {
        return "Edit teks khotbah berikut menjadi narasi bacaan untuk website jemaat.

Aturan:
- Fokus pada inti pesan firman dan ayat Alkitab
- Hapus atau ringkas cerita/pengalaman pribadi pembicara
- Jangan gunakan sudut pandang orang pertama (saya, aku, kami, kita, gue, gua)
- Hilangkan bahasa lisan, dialog, dan filler (misal, nah, oke, jadi, eh, gitu, loh, lah, kan, anu, eee, uh)
- Rapikan struktur paragraf; bahasa formal-rohani yang layak dibaca
- Pertahankan makna teologis, jangan menambah tafsir baru
- Jangan merangkum berlebihan; jaga pesan tetap utuh

Teks khotbah:
{$text}

Hasil:
";
    }

    private function callGemini(string $prompt): string
    {
        // Use Gemini API (AI Studio) instead of Vertex
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";

        $response = $this->client->post($endpoint, [
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'query' => [
                'key' => $this->apiKey,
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
                    'maxOutputTokens' => 2048,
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
        // Use Gemini API (AI Studio) instead of Vertex
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";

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
            ]
        ];

        $tries = 0;
        $maxTries = 3;
        $lastException = null;
        while ($tries < $maxTries) {
            try {
                $response = $this->client->post($endpoint, [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'query' => [
                        'key' => $this->apiKey,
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
}
