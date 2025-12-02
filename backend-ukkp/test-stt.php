<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$k = App\Models\Khotbah::latest()->first();
if (!$k) {
    echo "No khotbah found\n";
    exit;
}

echo "Testing STT for Khotbah ID: " . $k->id . "\n";
echo "Audio file: " . $k->audio_file . "\n\n";

try {
    $sttService = new App\Services\SpeechToTextService();
    echo "Calling STT service...\n";
    $transcript = $sttService->transcribe($k->audio_file);
    echo "SUCCESS!\n";
    echo "Transcript length: " . strlen($transcript) . " chars\n";
    echo "Preview: " . substr($transcript, 0, 200) . "...\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
