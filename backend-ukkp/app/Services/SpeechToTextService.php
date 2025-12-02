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
        // Updated to use /transcribe endpoint (Speech-to-Text v2)
        $this->fastApiUrl = env('FASTAPI_STT_URL', 'http://127.0.0.1:8001/transcribe');
        $this->client = new Client([
            'timeout' => 900,           // 15 minutes for long audio
            'connect_timeout' => 30,
        ]);
    }

    /**
     * Transcribe audio file using Google Speech-to-Text v2 API.
     * 
     * @param string $gcsPath GCS path (gs://bucket/file.mp3)
     * @return string Cleaned transcript
     * @throws Exception
     */
    public function transcribe(string $gcsPath): string
    {
        Log::info("SpeechToTextService: Calling STT API", [
            'url' => $this->fastApiUrl,
            'gcs_path' => $gcsPath
        ]);

        try {
            $response = $this->client->post($this->fastApiUrl, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'gcs_path' => $gcsPath,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            
            Log::info('SpeechToTextService: STT response received', [
                'has_error' => isset($result['error']),
                'has_transcript' => isset($result['transcript']),
                'transcript_length' => isset($result['transcript']) ? strlen($result['transcript']) : 0
            ]);

            // Check for error in new format: {"error": true, "message": "reason"}
            if (isset($result['error']) && $result['error'] === true) {
                $errorMsg = $result['message'] ?? 'Unknown STT error';
                throw new Exception("STT v2 Error: " . $errorMsg);
            }

            if (empty($result['transcript'])) {
                throw new Exception("STT returned empty transcript. Audio mungkin terlalu pendek atau tidak berisi suara.");
            }

            Log::info("SpeechToTextService: Success", ['transcript_chars' => strlen($result['transcript'])]);
            
            return $result['transcript'];
            
        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            Log::error("SpeechToTextService: Connection failed", ['error' => $e->getMessage()]);
            throw new Exception("Tidak dapat terhubung ke FastAPI di " . $this->fastApiUrl . ". Pastikan service berjalan.");
            
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $statusCode = $e->hasResponse() ? $e->getResponse()->getStatusCode() : 'N/A';
            Log::error("SpeechToTextService: Request failed", [
                'status' => $statusCode,
                'error' => $e->getMessage()
            ]);
            throw new Exception("STT request failed (HTTP {$statusCode}): " . $e->getMessage());
            
        } catch (Exception $e) {
            Log::error("SpeechToTextService: Unexpected error", ['error' => $e->getMessage()]);
            throw new Exception("Speech-to-Text failed: " . $e->getMessage());
        }
    }
}
