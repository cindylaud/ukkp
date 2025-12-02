# Test FastAPI /transcribe endpoint dengan POST request
# Usage: .\test-transcribe-endpoint.ps1

Write-Host "=== Testing FastAPI /transcribe Endpoint ===" -ForegroundColor Cyan
Write-Host ""

# 1. Check if FastAPI is running
Write-Host "1. Checking FastAPI health..." -ForegroundColor Yellow
try {
    $health = Invoke-RestMethod -Uri "http://127.0.0.1:8001/health" -Method Get
    Write-Host "   ✅ FastAPI is running: $($health | ConvertTo-Json -Compress)" -ForegroundColor Green
} catch {
    Write-Host "   ❌ FastAPI not running!" -ForegroundColor Red
    Write-Host "   Start it with: uvicorn main:app --host 0.0.0.0 --port 8001 --reload" -ForegroundColor Yellow
    exit 1
}

Write-Host ""

# 2. Get GCS path from latest khotbah
Write-Host "2. Getting audio file from database..." -ForegroundColor Yellow
$phpScript = @'
<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$k = App\Models\Khotbah::latest()->first();
echo $k ? $k->audio_file : '';
'@

Set-Location "c:\Users\Cindy\ukkp\backend-ukkp"
$phpScript | Out-File -Encoding UTF8 -FilePath "temp-get-audio.php"
$gcsPath = php temp-get-audio.php
Remove-Item "temp-get-audio.php" -ErrorAction SilentlyContinue

if ([string]::IsNullOrEmpty($gcsPath)) {
    Write-Host "   ❌ No audio file found in database" -ForegroundColor Red
    exit 1
}

Write-Host "   ✅ Audio file: $gcsPath" -ForegroundColor Green
Write-Host ""

# 3. Test POST request to /transcribe
Write-Host "3. Sending POST request to /transcribe..." -ForegroundColor Yellow
Write-Host "   URL: http://127.0.0.1:8001/transcribe" -ForegroundColor Gray
Write-Host "   Method: POST" -ForegroundColor Gray
Write-Host "   Body: {`"gcs_path`": `"$gcsPath`"}" -ForegroundColor Gray
Write-Host "   (This may take 1-5 minutes...)" -ForegroundColor Gray
Write-Host ""

$body = @{
    gcs_path = $gcsPath
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "http://127.0.0.1:8001/transcribe" `
        -Method Post `
        -ContentType "application/json" `
        -Body $body `
        -TimeoutSec 900  # 15 minutes
    
    if ($response.error -eq $true) {
        Write-Host "   ❌ STT Error: $($response.message)" -ForegroundColor Red
    } elseif ($response.transcript) {
        $transcriptLength = $response.transcript.Length
        Write-Host "   ✅ STT Success!" -ForegroundColor Green
        Write-Host "   Transcript length: $transcriptLength characters" -ForegroundColor Green
        Write-Host ""
        Write-Host "   Preview (first 200 chars):" -ForegroundColor Cyan
        Write-Host "   $($response.transcript.Substring(0, [Math]::Min(200, $transcriptLength)))..." -ForegroundColor White
    } else {
        Write-Host "   ⚠️  Unexpected response format:" -ForegroundColor Yellow
        Write-Host "   $($response | ConvertTo-Json -Depth 3)" -ForegroundColor White
    }
    
} catch {
    $statusCode = $_.Exception.Response.StatusCode.value__
    $statusDesc = $_.Exception.Response.StatusDescription
    
    Write-Host "   ❌ Request Failed!" -ForegroundColor Red
    Write-Host "   Status: $statusCode $statusDesc" -ForegroundColor Red
    
    if ($statusCode -eq 405) {
        Write-Host "" 
        Write-Host "   💡 ERROR 405 = Method Not Allowed" -ForegroundColor Yellow
        Write-Host "   Ini berarti Anda menggunakan GET, bukan POST!" -ForegroundColor Yellow
        Write-Host "   Script ini sudah benar (POST), tapi mungkin ada test manual dengan GET." -ForegroundColor Yellow
    }
    
    Write-Host ""
    Write-Host "   Error details: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "=== Test Complete ===" -ForegroundColor Cyan
