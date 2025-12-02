<?php
/**
 * Complete STT Flow Test Script
 * Tests: FastAPI connection → STT → Cleaning → Database save
 */

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== UKKP STT v2 Full Flow Test ===\n\n";

// 1. Get latest khotbah
$khotbah = App\Models\Khotbah::latest()->first();
if (!$khotbah) {
    echo "❌ No khotbah found in database\n";
    exit(1);
}

echo "✅ Khotbah found:\n";
echo "   ID: {$khotbah->id}\n";
echo "   Judul: {$khotbah->judul}\n";
echo "   Audio: {$khotbah->audio_file}\n";
echo "   Status: {$khotbah->processing_status}\n\n";

// 2. Check FastAPI connection
echo "🔍 Testing FastAPI connection...\n";
try {
    $client = new \GuzzleHttp\Client(['timeout' => 5]);
    $response = $client->get('http://127.0.0.1:8001/health');
    $health = json_decode($response->getBody(), true);
    echo "✅ FastAPI is running: " . json_encode($health) . "\n\n";
} catch (Exception $e) {
    echo "❌ FastAPI not reachable: " . $e->getMessage() . "\n";
    echo "   Please start: uvicorn main:app --host 0.0.0.0 --port 8001\n";
    exit(1);
}

// 3. Test SpeechToTextService
echo "🎤 Testing SpeechToTextService...\n";
echo "   URL: " . env('FASTAPI_STT_URL') . "\n";
echo "   GCS Path: {$khotbah->audio_file}\n";
echo "   (This may take 1-5 minutes for long audio...)\n\n";

try {
    $sttService = new App\Services\SpeechToTextService();
    $transcript = $sttService->transcribe($khotbah->audio_file);
    
    echo "✅ STT Success!\n";
    echo "   Transcript length: " . strlen($transcript) . " chars\n";
    echo "   Preview (first 200 chars):\n";
    echo "   " . substr($transcript, 0, 200) . "...\n\n";
    
    // 4. Test CleaningService
    echo "🧹 Testing CleaningService...\n";
    $cleaningService = new App\Services\CleaningService();
    $cleanTranscript = $cleaningService->clean($transcript);
    
    echo "✅ Cleaning Success!\n";
    echo "   Clean transcript length: " . strlen($cleanTranscript) . " chars\n";
    echo "   Preview:\n";
    echo "   " . substr($cleanTranscript, 0, 200) . "...\n\n";
    
    // 5. Save to database
    echo "💾 Saving to database...\n";
    $khotbah->update([
        'transkrip_awal' => $cleanTranscript,
        'processing_status' => 'cleaned',
        'processing_percent' => 100,
        'processing_message' => 'Test berhasil'
    ]);
    
    echo "✅ Database updated!\n";
    echo "   Check: http://localhost/admin/khotbah/{$khotbah->id}/process\n\n";
    
    echo "🎉 FULL FLOW TEST PASSED!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
