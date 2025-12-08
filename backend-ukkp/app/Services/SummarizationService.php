<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Exception;
use Illuminate\Support\Facades\Log;

class SummarizationService
{
    protected Client $client;
    protected string $endpoint;
    protected const MAX_RETRIES = 3;
    protected const FALLBACK_CONTENT = '[Ringkasan tidak tersedia]';

    public function __construct()
    {
        $this->client = new Client([
            'timeout'         => 300,
            'connect_timeout' => 30,
        ]);

        // Use FASTAPI_SUMMARIZE_URL from .env
        $this->endpoint = env('FASTAPI_SUMMARIZE_URL', 'http://127.0.0.1:8001/summarize');
    }

    /**
     * Generate summary dari transkrip menggunakan FastAPI endpoint.
     * ALWAYS returns [ 'summary' => string, 'main_message' => string ]
     * NEVER throws exception unless connection completely fails.
     * 
     * @param string $text Text to summarize
     * @param int $attempt Current retry attempt
     * @return array ['summary' => string, 'main_message' => string]
     */
    public function summarize(string $text, int $attempt = 1): array
    {
        $textLength = strlen(trim($text));
        
        if ($textLength < 100) {
            Log::warning("SummarizationService: Text too short ({$textLength} chars)");
            return [
                'summary'      => $text,
                'main_message' => $text,
            ];
        }

        try {
            $startTime = microtime(true);
            
            Log::info("=== SummarizationService: Attempt {$attempt}/{self::MAX_RETRIES} ===");
            Log::info("Endpoint: {$this->endpoint}");
            Log::info("Text length: {$textLength} characters");

            $response = $this->client->post($this->endpoint, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept'       => 'application/json',
                ],
                'json' => [
                    'text'       => $text,
                    'max_length' => 500,
                ],
            ]);

            $duration = round((microtime(true) - $startTime) * 1000, 2);
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            
            Log::info("API Response: HTTP {$statusCode} | Duration: {$duration}ms");
            Log::info("Response body length: " . strlen($body) . " bytes");

            // Parse JSON response
            $data = json_decode($body, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error("JSON Parse Error: " . json_last_error_msg());
                Log::error("Raw body: " . substr($body, 0, 500));
                return $this->getFallbackResponse($text);
            }

            // Validate summary field exists
            if (!isset($data['summary']) || empty(trim($data['summary']))) {
                Log::error("API Response: Missing or empty 'summary' field");
                Log::error("Full response: " . json_encode($data));
                return $this->getFallbackResponse($text);
            }

            $summary = $data['summary'];
            
            // Check if this is a fallback response from FastAPI
            if (stripos($summary, 'Fallback Mode') !== false || stripos($summary, '[ERROR]') !== false) {
                Log::warning("API returned fallback/error summary");
                
                // Attempt retry if we haven't exhausted attempts
                if ($attempt < self::MAX_RETRIES) {
                    Log::warning("Retrying in 30 seconds (attempt " . ($attempt + 1) . ")...");
                    sleep(30);
                    return $this->summarize($text, $attempt + 1);
                }
            }
            
            Log::info("Summary generated successfully");
            Log::info("Summary length: " . strlen($summary) . " characters");
            Log::info("Reduction: " . ($data['reduction_percent'] ?? 'N/A') . "%");

            $mainMessage = $this->extractMainMessage($summary);

            return [
                'summary'      => $summary,
                'main_message' => $mainMessage,
            ];

        } catch (GuzzleException $e) {
            Log::error("SummarizationService Guzzle Error: " . $e->getMessage());
            Log::error("Request Exception Code: " . $e->getCode());
            
            // Retry on connection/timeout errors
            if ($attempt < self::MAX_RETRIES && ($e->getCode() == 0 || str_contains($e->getMessage(), 'timeout'))) {
                Log::warning("Retrying due to connection error (attempt " . ($attempt + 1) . ")...");
                sleep(30);
                return $this->summarize($text, $attempt + 1);
            }
            
            Log::error("Connection failed after {$attempt} attempt(s)");
            return $this->getFallbackResponse($text);
            
        } catch (Exception $e) {
            Log::error("SummarizationService Unexpected Error: " . $e->getMessage());
            Log::error("Exception Type: " . get_class($e));
            return $this->getFallbackResponse($text);
        }
    }

    /**
     * Return fallback summary from original text
     * Extracts first few paragraphs to create a basic summary
     */
    private function getFallbackResponse(string $text): array
    {
        Log::info("SummarizationService: Using fallback response");
        
        // Extract first 500-800 characters as fallback
        $fallback = substr(trim($text), 0, 800);
        
        // Add ellipsis if truncated
        if (strlen($text) > 800) {
            $fallback = rtrim($fallback) . '...';
        }

        return [
            'summary'      => $fallback ?: self::FALLBACK_CONTENT,
            'main_message' => $fallback ?: self::FALLBACK_CONTENT,
        ];
    }

    /**
     * Extract main message dari summary (first 1-2 paragraphs atau sentences)
     */
    private function extractMainMessage(string $summary): string
    {
        // Remove fallback prefix if present
        $summary = preg_replace('/^\[.*?\]\s*/i', '', $summary);
        
        // Get first paragraph or first few sentences
        $paragraphs = explode("\n\n", $summary);
        $firstParagraph = $paragraphs[0] ?? '';
        
        // If first paragraph is too long, get first 1-2 sentences
        if (strlen($firstParagraph) > 200) {
            $sentences = explode('. ', $firstParagraph);
            $firstParagraph = ($sentences[0] ?? '') . '. ';
            if (isset($sentences[1])) {
                $firstParagraph .= $sentences[1] . '. ';
            }
        }
        
        return trim($firstParagraph) ?: self::FALLBACK_CONTENT;
    }

    /*
     * OLD METHODS - NO LONGER USED (kept for reference)
     * These methods are commented out because we now use FastAPI endpoint
     *
    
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
     */
}
