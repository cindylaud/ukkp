<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class TranscriptFormatter
{
    /**
     * Filler words that should be removed or minimized
     */
    private const FILLER_WORDS = [
        'gitu ya' => '',
        'oke' => '',
        'nah' => '',
        'misalnya' => 'contohnya',
        'hmm' => '',
        'um' => '',
        'eh' => '',
        'anu' => '',
        'kayak gitu' => 'seperti itu',
        'gitu doang' => '',
    ];

    /**
     * Format transcript: split into paragraphs, clean punctuation, remove fillers
     * 
     * @param string $text Raw transcript
     * @return string Formatted transcript
     */
    public static function format(string $text): string
    {
        Log::info("TranscriptFormatter: Starting formatting");
        Log::info("Input length: " . strlen($text) . " characters");

        $text = self::removeDuplicateWords($text);
        $text = self::removeFillerWords($text);
        $text = self::cleanPunctuation($text);
        $text = self::splitIntoParagraphs($text);

        Log::info("TranscriptFormatter: Formatting complete");
        Log::info("Output length: " . strlen($text) . " characters");

        return $text;
    }

    /**
     * Remove duplicate consecutive words (e.g., "gitu ya gitu ya" → "gitu ya")
     */
    private static function removeDuplicateWords(string $text): string
    {
        Log::info("Removing duplicate words");
        
        // Match repeated words separated by space/punctuation
        // Pattern: word + (space/punct) + same word
        $text = preg_replace('/\b(\w+)\s+(?:ya\s+)?(?=\1\b)/i', '', $text);
        
        // Remove specific duplicate patterns
        $patterns = [
            '/\b(gitu\s+ya\s+){2,}/i' => 'gitu ya ',
            '/\b(oke\s+){2,}/i' => 'oke ',
            '/\b(nah\s+){2,}/i' => 'nah ',
        ];
        
        foreach ($patterns as $pattern => $replacement) {
            $text = preg_replace($pattern, $replacement, $text);
        }
        
        return $text;
    }

    /**
     * Remove or replace filler words
     */
    private static function removeFillerWords(string $text): string
    {
        Log::info("Removing filler words");
        
        foreach (self::FILLER_WORDS as $filler => $replacement) {
            // Case-insensitive replacement with word boundaries
            $pattern = '/\b' . preg_quote($filler, '/') . '\b/i';
            $text = preg_replace($pattern, $replacement, $text);
        }
        
        // Clean up multiple spaces
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }

    /**
     * Clean punctuation: fix spacing, capitalization
     */
    private static function cleanPunctuation(string $text): string
    {
        Log::info("Cleaning punctuation");
        
        // Remove spaces before punctuation
        $text = preg_replace('/\s+([.,!?;:])/u', '$1', $text);
        
        // Add space after punctuation (except if already there)
        $text = preg_replace('/([.,!?;:])(?!\s|$)/u', '$1 ', $text);
        
        // Fix multiple punctuation (remove duplicates like "..")
        $text = preg_replace('/([.,!?;:])\\1+/u', '$1', $text);
        
        // Ensure sentence starts with capital letter
        $text = preg_replace_callback(
            '/(?:^|\. |\? |! )(\w)/u',
            function ($matches) {
                return strtoupper($matches[0]);
            },
            $text
        );
        
        // Clean up multiple spaces
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }

    /**
     * Split text into paragraphs
     */
    private static function splitIntoParagraphs(string $text): string
    {
        Log::info("Splitting into paragraphs");
        
        // Split by sentence (period, question mark, exclamation)
        $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z])/u', $text);
        $sentences = array_map('trim', $sentences);
        $sentences = array_filter($sentences);
        
        Log::info("Total sentences: " . count($sentences));
        
        if (empty($sentences)) {
            return $text;
        }
        
        // Group sentences into paragraphs (3-5 per paragraph)
        $paragraphs = [];
        $sentencesPerParagraph = rand(3, 5);
        
        for ($i = 0; $i < count($sentences); $i += $sentencesPerParagraph) {
            $chunk = array_slice($sentences, $i, $sentencesPerParagraph);
            $paragraph = implode(' ', $chunk);
            
            if (!preg_match('/[.!?]$/', $paragraph)) {
                $paragraph .= '.';
            }
            
            $paragraphs[] = trim($paragraph);
        }
        
        Log::info("Total paragraphs: " . count($paragraphs));
        
        return implode("\n\n", $paragraphs);
    }

    /**
     * Additional utility: remove very short lines (noise)
     */
    public static function removeNoise(string $text, int $minLength = 10): string
    {
        $lines = explode("\n", $text);
        $cleaned = array_filter($lines, function ($line) use ($minLength) {
            return strlen(trim($line)) >= $minLength;
        });
        
        return implode("\n", $cleaned);
    }

    /**
     * Normalize whitespace and line breaks
     */
    public static function normalizeWhitespace(string $text): string
    {
        // Remove multiple spaces
        $text = preg_replace('/\s+/', ' ', $text);
        
        // Normalize line breaks to double newline (paragraph)
        $text = preg_replace('/\n\n+/', "\n\n", $text);
        
        return trim($text);
    }
}
