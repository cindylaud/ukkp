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

    public function __construct()
    {
        $this->client = new Client(['timeout' => 300]);
        $this->projectId = env('GOOGLE_PROJECT_ID', 'peaceful-bruin-479114-h0');
        $this->location = env('VERTEX_LOCATION', 'us-central1');
        $this->model = env('VERTEX_CLEANING_MODEL', 'gemini-2.0-flash-exp');
    }

    public function clean(string $rawText): string
    {
        if (empty(trim($rawText))) {
            return '';
        }

        try {
            $prompt = $this->buildCleaningPrompt($rawText);
            return $this->callGemini($prompt);
        } catch (Exception $e) {
            throw new Exception("Text cleaning failed: " . $e->getMessage());
        }
    }

    private function buildCleaningPrompt(string $text): string
    {
        return "
TUGAS: Bersihkan dan rapikan transkrip mentah berikut menjadi teks formal Bahasa Indonesia.

ATURAN:
1. Tambahkan tanda baca lengkap.
2. Buat paragraf yang rapi.
3. Ubah kata informal → formal.
4. Hapus kata filler (eee, anu, gitu, dll).
5. Jangan ubah makna.

OUTPUT: Hanya teks yang sudah dibersihkan.

TRANSKRIP:
$text
";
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
                    'temperature' => 0.3,
                    'maxOutputTokens' => 16000, // lebih aman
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

    private function getAccessToken(): string
    {
        $credentialsPath = env('GOOGLE_APPLICATION_CREDENTIALS');

        if (!$credentialsPath || !file_exists($credentialsPath)) {
            throw new Exception("Google credentials file not found");
        }

        // sementara masih pakai gcloud (di local OK)
        $command = "gcloud auth print-access-token 2>&1";
        $token = trim(shell_exec($command));

        if (empty($token) || strpos($token, 'ERROR') !== false) {
            throw new Exception("Failed to get access token");
        }

        return $token;
    }
}
