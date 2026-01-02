# EXACT CODE REFERENCE - Khotbah Durasi Audio

**Purpose:** Quick reference untuk semua code changes  
**Date:** 3 January 2026

---

## 1. ProcessKhotbahJob.php - Duration Detection

**File:** `app/Jobs/ProcessKhotbahJob.php`  
**Lines:** 86-97

### Durasi Detection & Conversion Code

```php
// === STEP 1: DETECT AUDIO DURATION (Progress: 5-10%) ===
$this->updateProgress(5, 'processing');
Log::info("ProcessKhotbahJob: Mendeteksi durasi audio...");

$durationSeconds = $this->detectAudioDuration($khotbah->audio_file);
if ($durationSeconds > 0) {
    // Convert seconds to minutes with rounding (> 30 secs = round up)
    $durationMinutes = (int) ceil($durationSeconds / 60);
    $khotbah->update(['durasi' => $durationMinutes]);
    Cache::put($this->durationKey(), $durationMinutes, now()->addHours(24));
    Log::info("ProcessKhotbahJob: Durasi terdeteksi: {$durationSeconds}s = {$durationMinutes} menit");
}
```

### Duration Detection Helper (Lines 170-207)

```php
/**
 * Detect audio duration using getID3
 * Returns duration in seconds (INT)
 */
private function detectAudioDuration($audioPath)
{
    try {
        // Get full path from storage
        $fullPath = Storage::disk('local')->path($audioPath);

        if (!file_exists($fullPath)) {
            Log::warning("Audio file not found: {$fullPath}");
            return 0;
        }

        // Try getID3
        if (function_exists('getid3_lib') || class_exists('\getID3')) {
            $getID3 = new \getID3();
            $fileInfo = $getID3->analyze($fullPath);

            if (!empty($fileInfo['playtime_seconds'])) {
                return (int) round($fileInfo['playtime_seconds']);
            }
        }

        // Fallback: Try ffprobe if available
        $command = sprintf(
            'ffprobe -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1:nofile=1 "%s"',
            escapeshellarg($fullPath)
        );

        $output = @shell_exec($command);
        if ($output && is_numeric($output)) {
            return (int) round((float) $output);
        }

        Log::warning("Cannot detect audio duration for: {$audioPath}");
        return 0;

    } catch (\Exception $e) {
        Log::warning("Duration detection failed: " . $e->getMessage());
        return 0;
    }
}
```

---

## 2. AdminKhotbahController.php - Endpoint Response

**File:** `app/Http/Controllers/Admin/AdminKhotbahController.php`  
**Lines:** 820-863  
**Method:** `processingStatus()`

### Complete Method with Audio URL

```php
/**
 * API: Get real-time processing status from Cache
 * 
 * Returns JSON with:
 * - progress: 0-100 (%)
 * - status: queued, processing, done, failed
 * - transcript: content or null
 * - summary: content or null
 * - duration: minutes or null
 * - audio_url: URL to audio file or null
 */
public function processingStatus(Khotbah $khotbah)
{
    $khotbahId = $khotbah->id_khotbah;
    
    // Define cache keys (must match Job definitions)
    $progressKey = "khotbah_progress_{$khotbahId}";
    $statusKey = "khotbah_status_{$khotbahId}";
    $transcriptKey = "khotbah_transcript_{$khotbahId}";
    $summaryKey = "khotbah_summary_{$khotbahId}";
    $durationKey = "khotbah_duration_{$khotbahId}";
    
    // Get values from cache
    $progress = \Illuminate\Support\Facades\Cache::get($progressKey, 0);
    $status = \Illuminate\Support\Facades\Cache::get($statusKey, 'queued');
    $transcript = \Illuminate\Support\Facades\Cache::get($transcriptKey);
    $summary = \Illuminate\Support\Facades\Cache::get($summaryKey);
    $duration = \Illuminate\Support\Facades\Cache::get($durationKey);
    
    // Also check database values as fallback
    if (!$transcript && $khotbah->transkrip_awal) {
        $transcript = $khotbah->transkrip_awal;
    }
    if (!$summary && $khotbah->ringkasan_awal) {
        $summary = $khotbah->ringkasan_awal;
    }
    if (!$duration && $khotbah->durasi) {
        $duration = $khotbah->durasi;
    }
    
    // Get audio URL if available
    $audioUrl = null;
    if ($khotbah->audio_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($khotbah->audio_file)) {
        $audioUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($khotbah->audio_file);
    }
    
    return response()->json([
        'progress' => (int) $progress,
        'status' => $status,
        'transkrip_awal' => $transcript,
        'ringkasan_awal' => $summary,
        'duration' => $duration,
        'audio_url' => $audioUrl,
        'done' => $status === 'done',
    ]);
}
```

### Sample Response JSON

```json
{
  "progress": 100,
  "status": "done",
  "transkrip_awal": "Assalamu'alaikum warahmatullahi wabarakatuh. Alhamdulillah terima kasih atas kehadiran saudara-saudara semua...",
  "ringkasan_awal": "Khotbah ini membahas tentang pentingnya...",
  "duration": 28,
  "audio_url": "http://localhost/storage/khotbah/20260103_khotbah_001.mp3",
  "done": true
}
```

---

## 3. show.blade.php - Polling JavaScript

**File:** `resources/views/admin/khotbah/show.blade.php`  
**Lines:** 1313-1410  
**Section:** Script Push

### Complete Polling Script

```javascript
// ===== POLLING FOR AUTO-UPDATE DURASI, AUDIO, TRANSKRIP, RINGKASAN =====
const khotbahId = {{ $khotbah->id_khotbah }};
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
let pollingTimer = null;

const pollStatus = async () => {
    try {
        const response = await fetch(`/admin/khotbah/${khotbahId}/processing-status`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
            },
            cache: 'no-store',
        });

        if (!response.ok) {
            console.warn('❌ Polling request failed:', response.status);
            return;
        }

        const data = await response.json();
        console.log('📡 Polling response:', data);

        // Update durasi if available and not yet filled
        if (data.duration && !document.querySelector('[data-durasi-filled="true"]')) {
            const durasiItems = document.querySelectorAll('.info-item');
            let durasiElement = null;
            
            for (let item of durasiItems) {
                const label = item.querySelector('.info-label');
                if (label && label.textContent.includes('Durasi Audio')) {
                    durasiElement = item;
                    break;
                }
            }
            
            if (durasiElement) {
                const valueDiv = durasiElement.querySelector('.info-value');
                valueDiv.innerHTML = `
                    <span class="duration-badge">
                        <i class="bi bi-clock"></i> ${data.duration} menit (berdasarkan audio)
                    </span>
                `;
                durasiElement.setAttribute('data-durasi-filled', 'true');
                console.log('✅ Durasi updated:', data.duration, 'menit');
            }
        }

        // Update audio player if audio file is available
        if (data.audio_url) {
            const fullWidthItems = document.querySelectorAll('.info-item-full');
            for (let item of fullWidthItems) {
                const label = item.querySelector('.info-label');
                if (label && label.textContent.includes('Audio Khotbah')) {
                    const valueDiv = item.querySelector('.info-value');
                    if (valueDiv && !valueDiv.querySelector('audio')) {
                        valueDiv.innerHTML = `
                            <audio controls class="audio-player">
                                <source src="${data.audio_url}" type="audio/mpeg">
                                Browser Anda tidak mendukung audio player.
                            </audio>
                        `;
                        console.log('✅ Audio player injected:', data.audio_url);
                    }
                    break;
                }
            }
        }

        // Update transkrip if available and changed
        if (data.transkrip_awal) {
            const transkriElement = document.querySelector('#transkrip-awal');
            if (transkriElement) {
                if (transkriElement.classList.contains('content-empty')) {
                    transkriElement.classList.remove('content-empty', 'card-empty');
                    transkriElement.classList.add('content-text', 'card-filled');
                    transkriElement.innerHTML = data.transkrip_awal;
                    console.log('✅ Transkrip updated');
                }
            }
        }

        // Update ringkasan if available and changed
        if (data.ringkasan_awal) {
            const ringkasanElement = document.querySelector('#ringkasan-awal');
            if (ringkasanElement) {
                if (ringkasanElement.classList.contains('content-empty')) {
                    ringkasanElement.classList.remove('content-empty', 'card-empty');
                    ringkasanElement.classList.add('content-text', 'card-filled');
                    // Handle both textarea and div
                    if (ringkasanElement.tagName === 'TEXTAREA') {
                        ringkasanElement.value = data.ringkasan_awal;
                    } else {
                        ringkasanElement.innerHTML = data.ringkasan_awal;
                    }
                    console.log('✅ Ringkasan updated');
                }
            }
        }

        // If done, hide processing card and stop polling
        if (data.done) {
            console.log('🎉 Processing complete!');
            const processingCard = document.querySelector('.processing-info-card');
            if (processingCard) {
                processingCard.style.display = 'none';
            }
            if (pollingTimer) {
                clearInterval(pollingTimer);
                pollingTimer = null;
                console.log('⏹️ Polling stopped');
            }
        }

    } catch (error) {
        console.error('❌ Polling error:', error);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    // Check if processing card is visible (job still running)
    const processingCard = document.querySelector('.processing-info-card');
    if (processingCard && processingCard.offsetParent !== null) {
        console.log('🔄 Starting polling (every 4 seconds)...');
        // Poll every 4 seconds (can be customized to 3-5 seconds as needed)
        pollingTimer = setInterval(pollStatus, 4000);
        // Also check immediately
        pollStatus();
    } else {
        console.log('✓ No processing card visible - polling not needed');
    }
});
```

---

## 4. Key Configuration Values

### Polling Interval
```javascript
// Currently: 4000ms (4 seconds)
// Can be adjusted to 3-5 seconds as needed
pollingTimer = setInterval(pollStatus, 4000);

// To change to 3 seconds:
pollingTimer = setInterval(pollStatus, 3000);

// To change to 5 seconds:
pollingTimer = setInterval(pollStatus, 5000);
```

### Cache Duration
```php
// Currently: 24 hours
Cache::put($this->durationKey(), $durationMinutes, now()->addHours(24));

// Can be adjusted to:
// 1 hour:
now()->addHours(1)

// 7 days:
now()->addDays(7)

// Indefinite (not recommended):
null
```

### Storage Disk Configuration
```php
// Disk used for audio files:
'public'

// If using different disk, update:
\Illuminate\Support\Facades\Storage::disk('your-disk-name')->url($khotbah->audio_file);
```

---

## 5. Database Schema (Reference)

```sql
-- Relevant columns in khotbahs table
CREATE TABLE khotbahs (
    id_khotbah INT PRIMARY KEY AUTO_INCREMENT,
    audio_file VARCHAR(255) NULLABLE,          -- Path to audio file
    durasi INT NULLABLE,                        -- Duration in MINUTES (not seconds!)
    estimasi INT NULLABLE,                      -- Manual reading duration estimate
    transkrip_awal LONGTEXT NULLABLE,          -- Initial transcription from STT
    ringkasan_awal LONGTEXT NULLABLE,          -- Initial summary from AI
    transkrip_final LONGTEXT NULLABLE,         -- Final transcription (by shepherd)
    ringkasan_final LONGTEXT NULLABLE,         -- Final summary (by shepherd)
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    ...
);

-- Example data after processing:
-- id: 1
-- audio_file: "khotbah/20260103_001.mp3"
-- durasi: 28                           <- Automatically filled!
-- estimasi: NULL                       <- Manual field (separate from durasi)
-- transkrip_awal: "Assalamu'alaikum..." <- Automatically filled!
-- ringkasan_awal: "Khotbah tentang..." <- Automatically filled!
```

---

## 6. Rounding Formula Verification

```javascript
// JavaScript implementation
function convertToMinutes(seconds) {
    return Math.ceil(seconds / 60);
}

// Test cases
console.log(convertToMinutes(1664));  // 28 (27:44)
console.log(convertToMinutes(612));   // 11 (10:12)
console.log(convertToMinutes(900));   // 15 (15:00)
console.log(convertToMinutes(931));   // 16 (15:31)
console.log(convertToMinutes(75));    // 2  (1:15)

// PHP equivalent
ceil($seconds / 60);
```

---

## 7. HTTP Response Examples

### Endpoint: `GET /admin/khotbah/123/processing-status`

**Response during processing (T=5s):**
```json
{
  "progress": 5,
  "status": "processing",
  "transkrip_awal": null,
  "ringkasan_awal": null,
  "duration": null,
  "audio_url": null,
  "done": false
}
```

**Response after duration detected (T=10s):**
```json
{
  "progress": 20,
  "status": "processing",
  "transkrip_awal": null,
  "ringkasan_awal": null,
  "duration": 28,
  "audio_url": "http://localhost/storage/khotbah/xxx.mp3",
  "done": false
}
```

**Response after all processing (T=100s):**
```json
{
  "progress": 100,
  "status": "done",
  "transkrip_awal": "Assalamu'alaikum warahmatullahi wabarakatuh...",
  "ringkasan_awal": "Dalam khotbah ini, pembicara menekankan...",
  "duration": 28,
  "audio_url": "http://localhost/storage/khotbah/xxx.mp3",
  "done": true
}
```

---

## 8. Debug/Testing SQL

```sql
-- Check if durasi saved correctly
SELECT id_khotbah, audio_file, durasi, 
       IF(transkrip_awal IS NOT NULL, 'YES', 'NO') as transkrip_saved,
       IF(ringkasan_awal IS NOT NULL, 'YES', 'NO') as ringkasan_saved
FROM khotbahs 
WHERE id_khotbah = 123;

-- Check all audio files without duration
SELECT id_khotbah, audio_file, durasi FROM khotbahs 
WHERE audio_file IS NOT NULL AND durasi IS NULL;

-- Check average duration
SELECT AVG(durasi) as avg_duration, MIN(durasi) as min, MAX(durasi) as max
FROM khotbahs 
WHERE durasi IS NOT NULL;
```

---

## 9. Environment Setup

```bash
# Install dependencies
composer require getid3/getid3

# Verify installation
composer show | grep getid3

# Check ffprobe availability
which ffprobe          # Linux/Mac
where ffprobe          # Windows

# Start queue worker (required!)
php artisan queue:work

# Clear cache before testing
php artisan cache:clear
php artisan config:cache
```

---

## 10. Troubleshooting Commands

```bash
# Check logs for duration detection
grep "Duration detection\|Durasi terdeteksi" storage/logs/laravel.log

# Tail logs while uploading
tail -f storage/logs/laravel.log

# Check queue
php artisan queue:work --verbose

# Test audio duration directly
php artisan tinker
>>> $khotbah = Khotbah::find(123);
>>> $khotbah->durasi;
=> 28
```

---

**Reference Version:** 1.0  
**Last Updated:** 3 January 2026  
**Status:** ✅ Production Ready
