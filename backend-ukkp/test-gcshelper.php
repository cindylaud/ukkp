<?php
/**
 * Test GCSHelper Auto-Detection
 */

require __DIR__ . '/vendor/autoload.php';

use App\Helpers\GCSHelper;

echo "🔄 Testing GCSHelper::resolveCredentials()...\n\n";

try {
    $path = GCSHelper::resolveCredentials();
    echo "✅ SUCCESS!\n";
    echo "Resolved path: {$path}\n";
    echo "File exists: " . (file_exists($path) ? 'YES' : 'NO') . "\n";
    echo "File size: " . filesize($path) . " bytes\n";
    
    // Test if it's valid JSON
    $content = file_get_contents($path);
    $json = json_decode($content, true);
    
    if ($json && isset($json['type']) && $json['type'] === 'service_account') {
        echo "✅ Valid service account JSON\n";
        echo "Project ID: " . ($json['project_id'] ?? 'N/A') . "\n";
        echo "Client Email: " . ($json['client_email'] ?? 'N/A') . "\n";
    } else {
        echo "❌ Invalid credentials format\n";
    }
    
} catch (\Exception $e) {
    echo "❌ FAILED: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n✅ GCSHelper is working correctly!\n";
