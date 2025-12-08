<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class ApiLogger
{
    /**
     * Log API request and response details
     * 
     * @param string $method HTTP method (GET, POST, etc)
     * @param string $url Full URL
     * @param mixed $payload Request payload (array or string)
     * @param int $statusCode HTTP status code
     * @param string|array $response Response body
     * @param int $duration Duration in milliseconds
     * @param ?string $error Error message if any
     */
    public static function log(
        string $method,
        string $url,
        mixed $payload,
        int $statusCode,
        string|array $response,
        int $duration,
        ?string $error = null
    ): void {
        $logLevel = $statusCode >= 200 && $statusCode < 300 ? 'info' : 'error';
        
        Log::$logLevel("=== API CALL: {$method} ===");
        Log::$logLevel("URL: {$url}");
        Log::$logLevel("Duration: {$duration}ms");
        Log::$logLevel("Status: {$statusCode}");
        
        // Log request payload (truncated if too long)
        if (is_array($payload)) {
            $payload = json_encode($payload, JSON_UNESCAPED_UNICODE);
        }
        $payloadPreview = strlen($payload) > 500 ? substr($payload, 0, 500) . '...' : $payload;
        Log::$logLevel("Request: {$payloadPreview}");
        
        // Log response (truncated if too long)
        $responseStr = is_array($response) ? json_encode($response, JSON_UNESCAPED_UNICODE) : $response;
        $responsePreview = strlen($responseStr) > 500 ? substr($responseStr, 0, 500) . '...' : $responseStr;
        Log::$logLevel("Response: {$responsePreview}");
        
        if ($error) {
            Log::error("Error: {$error}");
        }
    }

    /**
     * Quick summary log for API calls
     */
    public static function summary(string $service, string $method, string $url, int $statusCode, int $duration): void
    {
        $logLevel = $statusCode >= 200 && $statusCode < 300 ? 'info' : 'warning';
        Log::$logLevel("[{$service}] {$method} {$url} → {$statusCode} ({$duration}ms)");
    }
}
