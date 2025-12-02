<?php

namespace App\Http\Controllers;

use App\Services\SpeechToTextService;
use App\Services\CombinedLLMService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class ProcessController extends Controller
{
    private $sttService;
    private $combinedService;

    public function __construct(
        SpeechToTextService $sttService,
        CombinedLLMService $combinedService
    ) {
        $this->sttService = $sttService;
        $this->combinedService = $combinedService;
    }

    /**
     * Process audio through complete pipeline:
     * STT → Cleaning → Summarization
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function processAudio(Request $request): JsonResponse
    {
        try {
            // Validate input
            $validated = $request->validate([
                'gcs_path' => 'required|string',
            ]);

            $gcsPath = $validated['gcs_path'];

            // Step 1: Speech-to-Text
            $rawTranscript = $this->sttService->transcribe($gcsPath);

            if (empty($rawTranscript)) {
                return response()->json([
                    'success' => false,
                    'error' => 'STT returned empty transcript'
                ], 422);
            }

            // Step 2+3: Combined cleaning + summarization
            $combined = $this->combinedService->process($rawTranscript);
            $cleanText = $combined['clean_text'] ?? '';
            $summary = $combined['summary'] ?? '';
            $mainMessage = $combined['main_message'] ?? '';

            if (empty($cleanText)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Text cleaning failed'
                ], 422);
            }

            // Format output according to specification
            $formattedOutput = $this->formatOutput(
                $cleanText,
                $summary,
                $mainMessage
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'clean_text' => $cleanText,
                    'summary' => $summary,
                    'main_message' => $mainMessage,
                    'formatted_output' => $formattedOutput
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function formatOutput(string $cleanText, string $summary, string $mainMessage): string
    {
        $output = "=== TEKS TERPERBAIKI ===\n";
        $output .= $cleanText . "\n\n";
        $output .= "=== RINGKASAN (3x lebih singkat) ===\n";
        $output .= $summary . "\n\n";
        $output .= "=== PESAN UTAMA ===\n";
        $output .= $mainMessage;

        return $output;
    }
}
