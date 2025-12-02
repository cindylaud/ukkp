#!/usr/bin/env php
<?php

/**
 * Quick Vertex AI Health Check
 * Run: php check-vertex.php
 */

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

echo "🔍 Vertex AI Health Check\n";
echo str_repeat("=", 50) . "\n\n";

// 1. Check Project ID
$projectId = env('GOOGLE_PROJECT_ID');
echo "1️⃣  Project ID: ";
if ($projectId) {
    echo "✅ {$projectId}\n";
} else {
    echo "❌ NOT SET in .env\n";
    exit(1);
}

// 2. Check Credentials File
    $credsPath = storage_path('app/google/ukkp-gcs.json');
echo "2️⃣  Credentials: ";
if ($credsPath && file_exists($credsPath)) {
    echo "✅ {$credsPath}\n";
    $creds = json_decode(file_get_contents($credsPath), true);
    if ($creds && isset($creds['client_email'])) {
        echo "    Service Account: {$creds['client_email']}\n";
    }
} else {
    echo "❌ NOT FOUND: {$credsPath}\n";
    exit(1);
}

// 3. Check Location & Models
$location = env('VERTEX_LOCATION', 'us-central1');
$cleanModel = env('VERTEX_CLEANING_MODEL', 'gemini-1.5-flash-001');
$summaryModel = env('VERTEX_SUMMARY_MODEL', 'gemini-1.5-flash-8b-001');

echo "3️⃣  Location: ✅ {$location}\n";
echo "4️⃣  Cleaning Model: ✅ {$cleanModel}\n";
echo "5️⃣  Summary Model: ✅ {$summaryModel}\n\n";

// 4. Test Auth Token
echo "6️⃣  Testing Auth Token...\n";
try {
    $auth = new \App\Services\VertexAuthService();
    $token = $auth->getAccessToken();
    echo "    ✅ Token generated (" . strlen($token) . " chars)\n\n";
} catch (Exception $e) {
    echo "    ❌ Auth Failed: " . $e->getMessage() . "\n\n";
    exit(1);
}

// 5. Test Vertex API
echo "7️⃣  Testing Vertex AI API...\n";
$client = new \GuzzleHttp\Client(['timeout' => 30]);
$host = env('VERTEX_API_HOST', 'aiplatform.googleapis.com');
$url = "https://{$host}/v1/projects/{$projectId}/locations/{$location}/publishers/google/models";

try {
    $response = $client->get($url, [
        'headers' => [
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ]
    ]);
    
    $data = json_decode($response->getBody()->getContents(), true);
    
    if (isset($data['models']) && count($data['models']) > 0) {
        echo "    ✅ API Accessible! Found " . count($data['models']) . " models:\n";
        foreach (array_slice($data['models'], 0, 3) as $model) {
            $name = basename($model['name'] ?? '');
            echo "       - {$name}\n";
        }
    } else {
        echo "    ⚠️  API responded but no models found\n";
    }
    
} catch (\GuzzleHttp\Exception\ClientException $e) {
    $statusCode = $e->getResponse()->getStatusCode();
    $body = $e->getResponse()->getBody()->getContents();
    
    echo "    ❌ API Error (HTTP {$statusCode})\n";
    
    if ($statusCode === 404) {
        echo "\n";
        echo "    🔧 SOLUTION: Vertex AI API is NOT ENABLED\n";
        echo "    → Go to: https://console.cloud.google.com/apis/library/aiplatform.googleapis.com\n";
        echo "    → Select project: {$projectId}\n";
        echo "    → Click ENABLE button\n";
        echo "    → Wait 2-3 minutes\n";
        echo "    → Run this script again\n";
    } elseif ($statusCode === 403) {
        echo "\n";
        echo "    🔧 SOLUTION: Service Account lacks permissions\n";
        echo "    → Go to: https://console.cloud.google.com/iam-admin/iam\n";
        echo "    → Find: {$creds['client_email']}\n";
        echo "    → Add role: Vertex AI User (roles/aiplatform.user)\n";
        echo "    → Run this script again\n";
    }
    
    if (strpos($body, 'DOCTYPE') === false) {
        echo "\n    Response: " . substr($body, 0, 200) . "\n";
    }
    
    exit(1);
    
} catch (Exception $e) {
    echo "    ❌ Connection Failed: " . $e->getMessage() . "\n\n";
    exit(1);
}

echo "\n";
echo str_repeat("=", 50) . "\n";
echo "✅ ALL CHECKS PASSED! Vertex AI is ready.\n";
echo str_repeat("=", 50) . "\n";
