<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class SummarizationService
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
        $this->model = env('VERTEX_SUMMARY_MODEL', 'gemini-1.5-flash');
        $this->host = env('VERTEX_API_HOST', 'aiplatform.googleapis.com');
    }

    /**
     * Produce structured output: summary (5–10 kalimat) + main message (1–2 kalimat).
     * Returns [ 'summary' => string, 'main_message' => string ].
     */
    public function summarize(string $text): array
    {
        if (empty(trim($text))) {
            return [ 'summary' => '', 'main_message' => '' ];
        }

        try {
            // 1. Chunk teks sebelum diringkas (reduksi awal)
            $chunking = new \App\Services\ChunkingService();
            $chunks = $chunking->split($text, 3000);

            $chunkSummaries = [];
            foreach ($chunks as $i => $chunk) {
                try {
                    $prompt = $this->buildSummaryPrompt($chunk, true);
                    $summary = $this->callGemini($prompt);
                    $chunkSummaries[] = $summary;
                    // Delay antar chunk
                    if ($i < count($chunks) - 1) {
                        usleep(500000); // 0.5 detik
                    }
                } catch (Exception $e) {
                    // Fallback lokal per chunk
                    $chunkSummaries[] = $this->fallbackSummary($chunk);
                }
            }

            // 2. Gabungkan ringkasan chunk lalu kompres lagi agar 3x lebih singkat total
            $combined = implode("\n", $chunkSummaries);
            try {
                $finalPrompt = $this->buildSummaryPrompt($combined, false);
                $finalSummary = $this->callGemini($finalPrompt);
            } catch (Exception $e) {
                $finalSummary = $this->fallbackSummary($combined);
            }

            // 3. Ekstrak pesan utama (1–2 kalimat inti rohani/aplikasi)
            try {
                $mainPrompt = $this->buildMainMessagePrompt($finalSummary);
                $mainMessage = $this->callGemini($mainPrompt);
            } catch (Exception $e) {
                $mainMessage = $this->fallbackMainMessage($finalSummary);
            }

            return [
                'summary' => trim($finalSummary),
                'main_message' => trim($mainMessage)
            ];
        } catch (Exception $e) {
            // Total gagal – gunakan fallback langsung dari teks penuh
            $fallbackSummary = $this->fallbackSummary($text);
            $fallbackMain = $this->fallbackMainMessage($fallbackSummary);
            return [ 'summary' => $fallbackSummary, 'main_message' => $fallbackMain ];
        }
    }

    private function buildSummaryPrompt(string $text, bool $isChunk): string
    {
        if ($isChunk) {
            return "Anda adalah AI yang merangkum khotbah.\n\nTUGAS:\n- Buat ringkasan bagian teks berikut dengan kalimat BARU (jangan menyalin kalimat asli).\n- Bahasa Indonesia formal dan natural.\n- Target 3-5 kalimat per bagian.\n- Fokus pada poin-poin penting.\n\nTEKS:\n$text\n\nHASIL RINGKASAN:";
        } else {
            return "Anda adalah AI yang merangkum khotbah.\n\nTUGAS:\n1. Gabungkan ringkasan bagian-bagian berikut menjadi ringkasan akhir yang jelas dan runtut.\n2. Tulis dengan kalimat BARU (bukan copy-paste).\n3. Panjang sekitar 5-10 kalimat.\n4. Bahasa Indonesia formal tetapi mudah dipahami.\n\nTEKS RINGKASAN BAGIAN:\n$text\n\nHASIL RINGKASAN AKHIR:";
        }
    }

    private function buildMainMessagePrompt(string $summary): string
    {
        return "Anda adalah AI yang merangkum khotbah.\n\nTUGAS:\nDari ringkasan berikut, tuliskan PESAN UTAMA dalam 1-2 kalimat yang merangkum inti rohani dan aplikasi praktis bagi jemaat.\n\nRINGKASAN:\n$summary\n\n=== PESAN UTAMA ===\n";
    }

    private function callGemini(string $prompt): string
    {
        $endpoint = "https://{$this->host}/v1/projects/{$this->projectId}/locations/{$this->location}/publishers/google/models/{$this->model}:generateContent";

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [ ['text' => $prompt] ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.4,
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
        $maxTries = 4;
        $lastException = null;
        while ($tries < $maxTries) {
            try {
                // Fetch a fresh token on each attempt to avoid expired tokens
                $token = $this->getAccessToken();
                $response = $this->client->post($endpoint, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $payload
                ]);
                $status = $response->getStatusCode();
                $raw = $response->getBody()->getContents();
                $result = json_decode($raw, true);
                if (!isset($result['candidates'][0]['content']['parts'])) {
                    throw new Exception("Invalid LLM response (status {$status}): {$raw}");
                }
                $final = '';
                foreach ($result['candidates'][0]['content']['parts'] as $p) {
                    if (isset($p['text'])) {
                        $final .= $p['text'] . ' ';
                    }
                }
                return trim($final);
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                $resp = $e->getResponse();
                $code = $resp ? $resp->getStatusCode() : $e->getCode();
                $body = $resp ? $resp->getBody()->getContents() : $e->getMessage();
                $lastException = new Exception("Gemini request failed (HTTP {$code}): {$body}");
                // Handle rate limits and transient errors
                if ($code === 429 || strpos($body, '429') !== false) {
                    sleep(5);
                    $tries++;
                    continue;
                }
                // Handle unauthorized/forbidden by refreshing token and retrying quickly
                if ($code === 401 || $code === 403) {
                    usleep(500000); // 0.5s backoff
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

    // ============== FALLBACKS (heuristik lokal) ==============
    private function fallbackSummary(string $text): string
    {
        // Ambil 5–8 kalimat pertama atau pecah berdasarkan titik.
        $sentences = preg_split('/(?<=[.!?])\s+/u', trim($text));
        $slice = array_slice($sentences, 0, 8);
        $summary = implode(' ', $slice);
        // Pangkas jika terlalu panjang
        if (mb_strlen($summary) > 2000) {
            $summary = mb_substr($summary, 0, 2000) . '...';
        }
        return $summary;
    }

    private function fallbackMainMessage(string $summary): string
    {
        // Cari kata kunci rohani umum untuk membangun pesan.
        $keywords = ['Yesus', 'Kristus', 'Tuhan', 'iman', 'kasih', 'pengharapan', 'ketaatan'];
        $found = [];
        foreach ($keywords as $k) {
            if (stripos($summary, $k) !== false) {
                $found[] = $k;
            }
        }
        $base = $found ? ('Fokus pada ' . implode(', ', $found) . ' serta penerapannya dalam hidup.') : 'Fokus pada penerapan firman Tuhan dalam kehidupan sehari-hari.';
        return $base;
    }
}
