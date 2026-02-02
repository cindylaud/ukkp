<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SermonSummaryService
{
    protected SummarizationService $summarizationService;

    public function __construct()
    {
        $this->summarizationService = new SummarizationService();
    }

    /**
     * Generate summary dari teks transkrip
     * Digunakan oleh kedua mode: audio (setelah STT) dan manual (langsung dari textarea)
     * 
     * @param string $text Teks transkrip yang akan diringkas
     * @return array ['summary' => string, 'main_message' => string]
     */
    public function generateFromText(string $text): array
    {
        try {
            Log::info('SermonSummaryService: Starting summarization', [
                'text_length' => strlen($text)
            ]);

            // Gunakan service existing SummarizationService yang sudah terhubung ke FastAPI
            $result = $this->summarizationService->summarize($text);

            Log::info('SermonSummaryService: Summarization completed', [
                'summary_length' => strlen($result['summary'] ?? ''),
                'main_message_length' => strlen($result['main_message'] ?? '')
            ]);

            return $result;

        } catch (\Exception $e) {
            Log::error('SermonSummaryService: Summarization failed', [
                'error' => $e->getMessage(),
                'exception' => $e
            ]);

            // Return fallback jika error
            return [
                'summary' => $this->fallbackSummary($text),
                'main_message' => $this->fallbackMainMessage($text),
            ];
        }
    }

    /**
     * Fallback summary - ambil paragraph pertama atau potongan teks
     */
    private function fallbackSummary(string $text): string
    {
        $textLength = strlen(trim($text));
        
        if ($textLength < 100) {
            return $text;
        }

        // Ambil 800 karakter pertama sebagai fallback
        $fallback = substr(trim($text), 0, 800);
        
        if (strlen($text) > 800) {
            $fallback = rtrim($fallback) . '...';
        }

        return $fallback ?: '[Ringkasan tidak tersedia]';
    }

    /**
     * Fallback main message - ekstrak paragraph pertama
     */
    private function fallbackMainMessage(string $text): string
    {
        $paragraphs = explode("\n\n", trim($text));
        $firstParagraph = $paragraphs[0] ?? '';

        // Jika paragraph pertama terlalu panjang, ambil 1-2 kalimat pertama
        if (strlen($firstParagraph) > 200) {
            $sentences = explode('. ', $firstParagraph);
            $firstParagraph = ($sentences[0] ?? '') . '.';
            if (isset($sentences[1])) {
                $firstParagraph .= ' ' . $sentences[1] . '.';
            }
        }

        return trim($firstParagraph) ?: '[Pesan tidak tersedia]';
    }
}
