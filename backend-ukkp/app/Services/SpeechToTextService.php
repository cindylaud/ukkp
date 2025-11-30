<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class SpeechToTextService
{
    private $fastApiUrl;
    private $client;

    public function __construct()
    {
        $this->fastApiUrl = env('FASTAPI_STT_URL', 'http://127.0.0.1:8001/google-stt');
        $this->client = new Client(['timeout' => 900]);
    }

    /**
     * Transcribe audio file to raw text using Google STT.
     * 
     * @param string $gcsPath GCS path (gs://bucket/file.mp3)
     * @return string Raw transcript without punctuation
     * @throws Exception
     */
    public function transcribe(string $gcsPath): string
    {
        try {
            $response = $this->client->post($this->fastApiUrl, [
                'json' => ['gcs_path' => $gcsPath]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['error']) && $result['error']) {
                throw new Exception("STT Error: " . $result['error']);
            }

            if (empty($result['transcript'])) {
                throw new Exception("STT returned empty transcript");
            }

            return $result['transcript'];
        } catch (Exception $e) {
            throw new Exception("Speech-to-Text failed: " . $e->getMessage());
        }
    }
}
