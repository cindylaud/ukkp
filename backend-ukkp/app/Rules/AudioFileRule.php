<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class AudioFileRule implements Rule
{
    /**
     * Custom validator untuk audio file yang fleksibel dengan MIME type M4A yang beragam.
     * 
     * Menerima:
     * - MP3: audio/mpeg, audio/mp3
     * - WAV: audio/wav, audio/x-wav, audio/wave
     * - M4A: audio/mp4, audio/x-m4a, video/mp4, application/octet-stream (dengan extension check)
     */
    
    public function passes($attribute, $value)
    {
        // Jika bukan file, reject
        if (!$value) {
            return false;
        }

        // Get original filename extension
        $originalName = $value->getClientOriginalName();
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // Get MIME type
        $mimeType = strtolower($value->getMimeType());

        // Get guessed MIME type (sometimes more accurate)
        $guessedMimeType = strtolower($value->guessExtension());

        \Log::info("AudioFileRule validation:", [
            'filename' => $originalName,
            'extension' => $extension,
            'mimeType' => $mimeType,
            'guessedMimeType' => $guessedMimeType
        ]);

        // Check MP3 files
        if ($extension === 'mp3') {
            if (in_array($mimeType, ['audio/mpeg', 'audio/mp3', 'audio/x-mp3'])) {
                return true;
            }
        }

        // Check WAV files
        if ($extension === 'wav') {
            if (in_array($mimeType, ['audio/wav', 'audio/x-wav', 'audio/wave', 'audio/x-wave'])) {
                return true;
            }
        }

        // Check M4A files (handle beragam MIME type)
        if ($extension === 'm4a') {
            // M4A bisa punya berbagai MIME type, termasuk yang salah
            $m4aMimeTypes = [
                'audio/mp4',           // Standar
                'audio/x-m4a',         // Legacy
                'video/mp4',           // Sering salah dari browser
                'application/octet-stream',  // Fallback ketika tidak dikenali
                'application/mp4',     // Varian lain
            ];

            if (in_array($mimeType, $m4aMimeTypes)) {
                return true;
            }
        }

        // Fallback: jika extension valid tapi MIME type aneh, tetap accept
        // (karena MIME type bisa salah, tapi extension jarang salah)
        if (in_array($extension, ['mp3', 'wav', 'm4a'])) {
            \Log::warning("AudioFileRule: Accepting based on extension despite unusual MIME type", [
                'extension' => $extension,
                'mimeType' => $mimeType
            ]);
            return true;
        }

        return false;
    }

    public function message()
    {
        return 'Format audio tidak dikenali. Silakan unggah file MP3, WAV, atau M4A.';
    }
}
