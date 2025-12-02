<?php

namespace App\Helpers;

class GCSHelper
{
    /**
     * Resolve Google Cloud Storage credentials path.
     * Auto-detect from multiple possible locations.
     * 
     * @return string Absolute path to credentials.json
     * @throws \Exception if credentials not found
     */
    public static function resolveCredentials(): string
    {
        // Preferred absolute file per spec
        $preferred = storage_path('app/google/ukkp-gcs.json');
        if (file_exists($preferred)) {
            return $preferred;
        }

        // Fallbacks using env
        $key = env('GOOGLE_APPLICATION_CREDENTIALS', 'ukkp-gcs.json');

        // 1. Absolute path from env
        if ($key && file_exists($key)) {
            return $key;
        }

        // 2. storage/app/<key>
        if ($key && file_exists(storage_path('app/' . $key))) {
            return storage_path('app/' . $key);
        }

        // 3. storage/app/google/<key>
        if ($key && file_exists(storage_path('app/google/' . $key))) {
            return storage_path('app/google/' . $key);
        }

        throw new \Exception(
            "Google Credentials not found. Expected: " . $preferred .
            ", or env GOOGLE_APPLICATION_CREDENTIALS pointing to a valid file."
        );
    }
}
