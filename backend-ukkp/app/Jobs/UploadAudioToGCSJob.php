<?php

namespace App\Jobs;

use App\Models\Khotbah;
use Google\Cloud\Storage\StorageClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UploadAudioToGCSJob implements ShouldQueue
{
    use Queueable;

    public $timeout = 600;  // 10 minutes for upload + GCS transfer
    public $tries = 2;
    public $backoff = 60;   // Retry after 1 minute if failed

    public function __construct(
        public int $khotbahId,
        public string $localPath,
        public string $originalFilename
    ) {}

    public function handle(): void
    {
        try {
            $khotbah = Khotbah::findOrFail($this->khotbahId);
            $localFullPath = storage_path('app/public/' . $this->localPath);

            if (!file_exists($localFullPath)) {
                throw new \Exception("Local file not found: {$localFullPath}");
            }

            // Set GCS credentials
            $keyFilePath = base_path('storage/app/google/ukkp-gcs.json');
            putenv("GOOGLE_APPLICATION_CREDENTIALS={$keyFilePath}");

            if (!file_exists($keyFilePath)) {
                throw new \Exception("GCS credentials not found at: {$keyFilePath}");
            }

            $projectId = env('GOOGLE_PROJECT_ID', 'peaceful-bruin-479114-h0');
            $bucketName = env('GOOGLE_BUCKET', 'ukkp-audio');

            // Initialize GCS client
            $gcs = new StorageClient([
                'keyFilePath' => $keyFilePath,
                'projectId' => $projectId,
            ]);

            $bucket = $gcs->bucket($bucketName);

            // Upload file with chunked reading to avoid memory issues
            $gcsObjectName = 'audio/' . $this->originalFilename;

            Log::info("UploadAudioToGCSJob: Starting upload for khotbah {$this->khotbahId} to gs://{$bucketName}/{$gcsObjectName}");

            $bucket->upload(
                fopen($localFullPath, 'r'),
                [
                    'name' => $gcsObjectName,
                    'resumable' => true,  // Enable resumable upload for stability
                ]
            );

            // Update khotbah with GCS URI
            $gcsUri = 'gs://' . $bucketName . '/' . $gcsObjectName;
            $khotbah->update(['audio_file' => $gcsUri]);

            Log::info("UploadAudioToGCSJob: Successfully uploaded khotbah {$this->khotbahId} to {$gcsUri}");

            // Delete local copy after successful upload
            Storage::disk('public')->delete($this->localPath);

            // Now dispatch the processing job
            ProcessKhotbahJob::dispatch($this->khotbahId);

        } catch (\Throwable $e) {
            Log::error("UploadAudioToGCSJob failed for khotbah {$this->khotbahId}: {$e->getMessage()}", [
                'exception' => $e,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // Mark khotbah with error status (optional: add error_message column)
            $khotbah = Khotbah::find($this->khotbahId);
            if ($khotbah) {
                Log::error("Marking khotbah {$this->khotbahId} as failed due to GCS upload error");
                // For now just log; you could add a 'failed' status if needed
            }

            throw $e;  // Rethrow so queue system retries
        }
    }
}
