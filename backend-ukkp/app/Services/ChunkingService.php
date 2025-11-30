<?php

namespace App\Services;

class ChunkingService
{
    /**
     * Split text into chunks based on maximum length.
     * Tries to split at sentence boundaries for better coherence.
     * 
     * @param string $text Text to split
     * @param int $maxLength Maximum characters per chunk
     * @return array Array of text chunks
     */
    public function split(string $text, int $maxLength = 3000): array
    {
        if (empty(trim($text))) {
            return [];
        }

        if (mb_strlen($text) <= $maxLength) {
            return [$text];
        }

        $chunks = [];
        $sentences = $this->splitIntoSentences($text);
        $currentChunk = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            
            if (empty($sentence)) {
                continue;
            }

            // If single sentence exceeds max, force split by words
            if (mb_strlen($sentence) > $maxLength) {
                if (!empty($currentChunk)) {
                    $chunks[] = trim($currentChunk);
                    $currentChunk = '';
                }
                
                $wordChunks = $this->splitByWords($sentence, $maxLength);
                $chunks = array_merge($chunks, $wordChunks);
                continue;
            }

            // Check if adding this sentence would exceed limit
            $testChunk = $currentChunk . ' ' . $sentence;
            if (mb_strlen($testChunk) > $maxLength) {
                // Save current chunk and start new one
                if (!empty($currentChunk)) {
                    $chunks[] = trim($currentChunk);
                }
                $currentChunk = $sentence;
            } else {
                $currentChunk = $testChunk;
            }
        }

        // Add remaining chunk
        if (!empty(trim($currentChunk))) {
            $chunks[] = trim($currentChunk);
        }

        return $chunks;
    }

    private function splitIntoSentences(string $text): array
    {
        // Split by common sentence terminators while preserving them
        $pattern = '/(?<=[.!?])\s+/u';
        $sentences = preg_split($pattern, $text, -1, PREG_SPLIT_NO_EMPTY);
        
        return $sentences ?: [$text];
    }

    private function splitByWords(string $text, int $maxLength): array
    {
        $words = explode(' ', $text);
        $chunks = [];
        $currentChunk = '';

        foreach ($words as $word) {
            $testChunk = $currentChunk . ' ' . $word;
            
            if (mb_strlen($testChunk) > $maxLength) {
                if (!empty($currentChunk)) {
                    $chunks[] = trim($currentChunk);
                }
                $currentChunk = $word;
            } else {
                $currentChunk = $testChunk;
            }
        }

        if (!empty(trim($currentChunk))) {
            $chunks[] = trim($currentChunk);
        }

        return $chunks;
    }
}
