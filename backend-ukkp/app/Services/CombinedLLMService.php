<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class CombinedLLMService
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
        $this->model = env('VERTEX_COMBINED_MODEL', 'gemini-1.5-flash');
        $this->host = env('VERTEX_API_HOST', 'aiplatform.googleapis.com');
    }

    /**
     * Returns ['clean_text' => string, 'summary' => string, 'main_message' => string]
     */
    public function process(string $rawText): array
    {
        if (empty(trim($rawText))) {
            return [ 'clean_text' => '', 'summary' => '', 'main_message' => '' ];
        }

        $chunking = new ChunkingService();
        $chunks = $chunking->split($rawText, 3000);

        $partialClean = [];
        foreach ($chunks as $i => $chunk) {
            $prompt = $this->buildCombinedPrompt($chunk, true);
            try {
                $out = $this->callGemini($prompt);
            } catch (Exception $e) {
                $out = [ 'clean' => $this->fallbackClean($chunk), 'summary' => $this->fallbackSummary($chunk) ];
            }
            $partialClean[] = $out['clean'];
            // Delay antar chunk
            if ($i < count($chunks) - 1) {
                usleep(500000); // 0.5 detik
            }
        }
        $cleanText = implode("\n\n", $partialClean);

        // Final summary and main message from cleaned text
        try {
            $finalPrompt = $this->buildCombinedPrompt($cleanText, false);
            $final = $this->callGemini($finalPrompt);
            $summary = $final['summary'] ?? '';
            $main = $final['main'] ?? '';
        } catch (Exception $e) {
            $summary = $this->fallbackSummary($cleanText);
            $main = $this->fallbackMainMessage($summary);
        }

        return [ 'clean_text' => trim($cleanText), 'summary' => trim($summary), 'main_message' => trim($main) ];
    }

    private function buildCombinedPrompt(string $text, bool $isChunk): string
    {
        if ($isChunk) {
            return "Anda adalah AI ahli dalam membersihkan dan merangkum khotbah.\n\nTUGAS:\n1. CLEANING: Tambahkan tanda baca lengkap, rapikan paragraf, ubah kata informal menjadi formal, hapus filler (eee, anu, gitu, lah, tuh). JANGAN ubah makna.\n2. SUMMARY: Buat ringkasan dengan kalimat BARU (bukan copy-paste), 3-5 kalimat, fokus poin penting.\n\nFormat keluaran:\n<clean>...teks bersih...</clean>\n<summary>...ringkasan...</summary>\n\nTEKS:\n$text\n";
        } else {
            return "Anda adalah AI yang merangkum khotbah.\n\nTUGAS:\n1. Gabungkan teks bersih berikut (sudah final).\n2. Buat RINGKASAN AKHIR dengan kalimat BARU, 5-10 kalimat, bahasa formal natural.\n3. Berikan PESAN UTAMA dalam 1-2 kalimat (inti rohani + aplikasi praktis).\n\nFormat keluaran:\n<clean>...gabungan teks bersih...</clean>\n<summary>...ringkasan akhir...</summary>\n<main>...pesan utama...</main>\n\nTEKS:\n$text\n";
        }
    }

    private function callGemini(string $prompt): array
    {
        $endpoint = "https://{$this->host}/v1/projects/{$this->projectId}/locations/{$this->location}/publishers/google/models/{$this->model}:generateContent";
        $auth = new VertexAuthService();
        $token = $auth->getAccessToken();

        $payload = [
            'contents' => [ [ 'role' => 'user', 'parts' => [ ['text' => $prompt] ] ] ],
            'generationConfig' => [ 'temperature' => 0.3, 'maxOutputTokens' => 2048 ],
            'safetySettings' => [
                [ 'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_NONE' ],
                [ 'category' => 'HARM_CATEGORY_HARASSMENT', 'threshold' => 'BLOCK_NONE' ],
                [ 'category' => 'HARM_CATEGORY_HATE_SPEECH', 'threshold' => 'BLOCK_NONE' ],
                [ 'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_NONE' ]
            ]
        ];

        $tries = 0; $maxTries = 3; $lastException = null;
        while ($tries < $maxTries) {
            try {
                $response = $this->client->post($endpoint, [
                    'headers' => [ 'Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json' ],
                    'json' => $payload
                ]);
                $data = json_decode($response->getBody()->getContents(), true);
                if (!isset($data['candidates'][0]['content']['parts'])) {
                    throw new Exception('Invalid LLM response');
                }
                $text = '';
                foreach ($data['candidates'][0]['content']['parts'] as $p) {
                    if (isset($p['text'])) { $text .= $p['text'] . ' '; }
                }
                $text = trim($text);
                return $this->parseCombinedOutput($text);
            } catch (Exception $e) {
                $lastException = $e;
                if ($e->getCode() === 429 || strpos($e->getMessage(), '429') !== false) { 
                    sleep(5); // Tunggu lebih lama untuk quota
                    $tries++; 
                    continue; 
                }
                throw $e;
            }
        }
        throw $lastException ?? new Exception('Gemini request failed after retries');
    }

    private function parseCombinedOutput(string $text): array
    {
        $clean = $this->between($text, '<clean>', '</clean>') ?? '';
        $summary = $this->between($text, '<summary>', '</summary>') ?? '';
        $main = $this->between($text, '<main>', '</main>') ?? '';
        if (!$clean && !$summary && !$main) {
            // fallback: treat entire text as clean
            $clean = $text;
        }
        return [ 'clean' => $clean, 'summary' => $summary, 'main' => $main ];
    }

    private function between(string $haystack, string $start, string $end): ?string
    {
        $pos = strpos($haystack, $start);
        if ($pos === false) return null;
        $pos += strlen($start);
        $endPos = strpos($haystack, $end, $pos);
        if ($endPos === false) return null;
        return trim(substr($haystack, $pos, $endPos - $pos));
    }

    private function fallbackClean(string $text): string
    {
        return trim(mb_substr($text, 0, 2500));
    }
    private function fallbackSummary(string $text): string
    {
        $sentences = preg_split('/(?<=[.!?])\s+/u', trim($text));
        $slice = array_slice($sentences, 0, 6);
        return implode(' ', $slice);
    }
    private function fallbackMainMessage(string $summary): string
    {
        $keywords = ['Yesus','Kristus','Tuhan','iman','kasih','pengharapan','ketaatan'];
        foreach ($keywords as $k) { if (stripos($summary, $k) !== false) { return 'Tekankan ' . $k . ' dan penerapannya.'; } }
        return 'Tekankan penerapan firman dalam kehidupan sehari-hari.';
    }
}
