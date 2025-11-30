<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class SummarizationService
{
    private $client;
    private $chunkingService;
    private $projectId;
    private $location;
    private $model;

    public function __construct(ChunkingService $chunkingService)
    {
        $this->client = new Client(['timeout' => 300]);
        $this->chunkingService = $chunkingService;
        $this->projectId = env('GOOGLE_PROJECT_ID', 'peaceful-bruin-479114-h0');
        $this->location = env('VERTEX_LOCATION', 'us-central1');
        $this->model = env('VERTEX_SUMMARY_MODEL', 'gemini-2.0-flash-exp');
    }

    /**
     * Summarize cleaned text using Gemini with chunking support.
     * Returns structured output with summary and main message.
     * 
     * @param string $cleanText Cleaned text from CleaningService
     * @return array ['summary' => string, 'main_message' => string]
     * @throws Exception
     */
    public function summarize(string $cleanText): array
    {
        if (empty(trim($cleanText))) {
            throw new Exception("Cannot summarize empty text");
        }

        try {
            $wordCount = str_word_count($cleanText);
            $chunks = $this->chunkingService->split($cleanText, 8000);

            if (count($chunks) === 1) {
                // Single chunk - direct summarization
                $summary = $this->summarizeChunk($chunks[0], $wordCount);
            } else {
                // Multiple chunks - summarize each then combine
                $partialSummaries = [];
                foreach ($chunks as $index => $chunk) {
                    $partial = $this->summarizeChunk($chunk, $wordCount, $index + 1, count($chunks));
                    $partialSummaries[] = $partial;
                }
                
                // Combine partial summaries
                $combined = implode("\n\n", $partialSummaries);
                $summary = $this->combineSummaries($combined, $wordCount);
            }

            // Extract main message
            $mainMessage = $this->extractMainMessage($cleanText);

            return [
                'summary' => $summary,
                'main_message' => $mainMessage
            ];
        } catch (Exception $e) {
            throw new Exception("Summarization failed: " . $e->getMessage());
        }
    }

    private function summarizeChunk(string $text, int $totalWords, int $chunkNum = 1, int $totalChunks = 1): string
    {
        $targetWords = max(80, floor($totalWords / 3));
        $targetWords = min($targetWords, 300);

        $chunkInfo = $totalChunks > 1 ? " (Bagian {$chunkNum}/{$totalChunks})" : "";

        $prompt = "TUGAS: Parafrase isi khotbah menjadi ringkasan singkat dan padat{$chunkInfo}. JANGAN menyalin kalimat asli. Gunakan kata-kata sendiri.\n\n";
        $prompt .= "STRUKTUR RINGKASAN:\n";
        $prompt .= "1. Tema Utama (1 kalimat): Apa inti pesan khotbah ini?\n";
        $prompt .= "2. Poin-Poin Kunci (3-5 bullet points): Gagasan utama yang disampaikan\n";
        $prompt .= "3. Ayat Alkitab (jika disebutkan): Referensi ayat yang dipakai\n";
        $prompt .= "4. Aplikasi Praktis (1-2 kalimat): Bagaimana jemaat menerapkan pesan ini?\n\n";
        $prompt .= "Gunakan bahasa sendiri, BUKAN kutipan langsung. Batas maksimum {$targetWords} kata. Fokus pada pesan inti.\n\n";
        $prompt .= "TEKS:\n{$text}";

        return $this->callGemini($prompt);
    }

    private function combineSummaries(string $combined, int $totalWords): string
    {
        $targetWords = max(80, floor($totalWords / 3));
        $targetWords = min($targetWords, 250);

        $prompt = "Gabungkan ringkasan berikut menjadi SATU ringkasan koheren (maksimal {$targetWords} kata). ";
        $prompt .= "Hilangkan duplikasi dan kalimat yang berulang. Gunakan parafrase. ";
        $prompt .= "Fokus pada tema utama, poin kunci, ayat, dan aplikasi praktis. ";
        $prompt .= "JANGAN tambahkan informasi baru.\n\n{$combined}";

        return $this->callGemini($prompt);
    }

    private function extractMainMessage(string $text): string
    {
        $prompt = "Ambil inti utama khotbah ini dalam 1-2 kalimat formal Bahasa Indonesia tanpa menambah informasi baru.\n\n";
        $prompt .= substr($text, 0, 4000);

        return $this->callGemini($prompt);
    }

    private function callGemini(string $prompt): string
    {
        $endpoint = "https://{$this->location}-aiplatform.googleapis.com/v1/projects/{$this->projectId}/locations/{$this->location}/publishers/google/models/{$this->model}:generateContent";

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
                    'temperature' => 0.4,
                    'maxOutputTokens' => 8192,
                ]
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);

        if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception("Gemini API returned invalid response");
        }

        return trim($result['candidates'][0]['content']['parts'][0]['text']);
    }

    private function getAccessToken(): string
    {
        $credentialsPath = env('GOOGLE_APPLICATION_CREDENTIALS');
        
        if (!$credentialsPath || !file_exists($credentialsPath)) {
            throw new Exception("Google credentials file not found");
        }

        $command = "gcloud auth print-access-token 2>&1";
        $token = trim(shell_exec($command));
        
        if (empty($token) || strpos($token, 'ERROR') !== false) {
            throw new Exception("Failed to get access token");
        }

        return $token;
    }
}
