<?php

namespace App\Helpers;

use App\Models\Kesaksian;
use Illuminate\Support\Str;

class AuthorDisplayHelper
{
    /**
     * Display author for ADMIN/PENGURUS context
     * Always shows real identity, ignores anonim flag
     * 
     * @param Kesaksian $kesaksian
     * @return string
     */
    public static function displayAuthorAdmin($kesaksian): string
    {
        $user = $kesaksian->user;
        
        if (!$user) {
            return 'Tidak diketahui';
        }
        
        // Priority: nama > username > fallback
        $nama = trim((string) ($user->nama ?? ''));
        $username = trim((string) ($user->username ?? ''));
        
        if ($nama !== '') {
            return $nama;
        }
        
        if ($username !== '') {
            return $username;
        }
        
        return 'Tidak diketahui';
    }
    
    /**
     * Display author for PUBLIC context (jemaat/guest/landing)
     * Respects anonim flag: masks if anonymous, shows real if not
     * 
     * @param Kesaksian $kesaksian
     * @return string
     */
    public static function displayAuthorPublic($kesaksian): string
    {
        $user = $kesaksian->user;
        
        if (!$user) {
            return 'Anonim';
        }
        
        $username = trim((string) ($user->username ?? ''));
        $nama = trim((string) ($user->nama ?? ''));
        
        // Check if anonymous (anonim field is enum: 'yes' or 'no')
        $isAnonymous = ($kesaksian->anonim === 'yes');
        
        if ($isAnonymous) {
            // Apply masking
            $baseText = $username !== '' ? $username : ($nama !== '' ? $nama : 'Anonim');
            return self::maskName($baseText);
        }
        
        // Not anonymous: show real identity
        // Priority: username > nama > fallback
        if ($username !== '') {
            return $username;
        }
        
        if ($nama !== '') {
            return $nama;
        }
        
        return 'Jemaat';
    }
    
    /**
     * Generate clean excerpt from kesaksian content
     * 
     * @param Kesaksian $kesaksian
     * @param int $length
     * @return string
     */
    public static function kesaksianExcerpt($kesaksian, int $length = 140): string
    {
        $text = '';
        
        // For panduan type: combine all three sections
        if ($kesaksian->tipe_penulisan === 'panduan' && $kesaksian->panduan) {
            $parts = array_filter([
                $kesaksian->panduan->kondisi_sebelum,
                $kesaksian->panduan->perjumpaan,
                $kesaksian->panduan->kehidupan_sesudah,
            ]);
            $text = implode(' ', $parts);
        } 
        // For bebas type: try multiple possible content fields
        else {
            // Try all possible content field names in order of priority
            $possibleFields = [
                'isi_kesaksian',
                'isi',
                'deskripsi',
                'konten',
                'content',
            ];
            
            foreach ($possibleFields as $field) {
                $value = $kesaksian->$field ?? null;
                if ($value && trim((string) $value) !== '') {
                    $text = $value;
                    break;
                }
            }
            
            // If still empty, check if panduan relation exists (bebas might use panduan table)
            if (!$text && $kesaksian->panduan) {
                $parts = array_filter([
                    $kesaksian->panduan->kondisi_sebelum,
                    $kesaksian->panduan->perjumpaan,
                    $kesaksian->panduan->kehidupan_sesudah,
                ]);
                if (!empty($parts)) {
                    $text = implode(' ', $parts);
                }
            }
        }
        
        // Clean the text
        $text = strip_tags(trim((string) $text));
        
        // Normalize whitespace
        $text = preg_replace('/\s+/', ' ', $text);
        
        // If still empty after all attempts, return default message
        if ($text === '') {
            return 'Kesaksian ini belum memiliki isi.';
        }
        
        // Limit length
        return Str::limit($text, $length);
    }
    
    /**
     * Mask a name for anonymous display
     * 
     * @param string $name
     * @return string
     */
    private static function maskName(string $name): string
    {
        $name = trim($name);
        
        if ($name === '' || $name === 'Anonim') {
            return 'Anonim';
        }
        
        $len = mb_strlen($name);
        
        // Very short names (1-2 chars): show first + *
        if ($len <= 2) {
            return mb_substr($name, 0, 1) . '*';
        }
        
        // Short names (3-4 chars): first + stars + last
        if ($len <= 4) {
            return mb_substr($name, 0, 1) . str_repeat('*', $len - 2) . mb_substr($name, -1);
        }
        
        // Longer names (5+ chars): first 2 + stars + last
        return mb_substr($name, 0, 2) . str_repeat('*', $len - 3) . mb_substr($name, -1);
    }
}

