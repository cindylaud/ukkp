<?php

namespace App\Http\Controllers;

use App\Services\SpeechToTextService;
use App\Services\CleaningService;
use App\Services\SummarizationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class ProcessController extends Controller
{
    private $sttService;
    private $cleaningService;
    private $summarizationService;

    public function __construct(
        SpeechToTextService $sttService,
        CleaningService $cleaningService,
        SummarizationService $summarizationService
    ) {
        $this->sttService = $sttService;
        $this->cleaningService = $cleaningService;
        $this->summarizationService = $summarizationService;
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

            // Step 2: Clean and normalize text
            $cleanText = $this->cleaningService->clean($rawTranscript);

            if (empty($cleanText)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Text cleaning failed'
                ], 422);
            }

            // Step 3: Summarization
            $summaryResult = $this->summarizationService->summarize($cleanText);

            // Format output according to specification
            $formattedOutput = $this->formatOutput(
                $cleanText,
                $summaryResult['summary'],
                $summaryResult['main_message']
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'clean_text' => $cleanText,
                    'summary' => $summaryResult['summary'],
                    'main_message' => $summaryResult['main_message'],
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
