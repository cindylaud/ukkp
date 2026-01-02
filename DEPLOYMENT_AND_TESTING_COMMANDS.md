# 🚀 DEPLOYMENT & TESTING COMMANDS

**Quick Reference for Setup & Testing**  
**Date:** 3 January 2026

---

## ⚡ Quick Start (5 minutes)

```bash
# 1. Install dependencies
composer require getid3/getid3

# 2. Clear cache
php artisan cache:clear

# 3. Start queue worker (in separate terminal)
php artisan queue:work

# 4. Test endpoint in browser
# Go to: http://localhost/admin/khotbah/123/processing-status
# (Replace 123 with actual khotbah ID after upload)
```

---

## 🔧 Setup & Installation

### Step 1: Install Required Dependencies

```bash
# Install getID3 library
composer require getid3/getid3

# Verify installation
composer show | grep getid3
# Output should show: getid3/getid3 installed
```

### Step 2: Verify System Requirements

```bash
# Check ffprobe availability
which ffprobe          # Linux/Mac
where ffprobe          # Windows (Command Prompt)

# If not found, install:
# Ubuntu/Debian: sudo apt-get install ffmpeg
# macOS: brew install ffmpeg
# Windows: Download from ffmpeg.org or use chocolatey
```

### Step 3: Clear Application Cache

```bash
# Clear all caches
php artisan cache:clear
php artisan config:cache
php artisan view:clear

# Restart queue if already running
# (Kill existing queue:work and restart)
```

### Step 4: Start Queue Worker

```bash
# Terminal 1: Start queue worker
php artisan queue:work

# You should see:
# Starting Worker Processor...
# Processing: App\Jobs\ProcessKhotbahJob

# Or run in background (Linux/Mac):
php artisan queue:work > /dev/null 2>&1 &

# Or use supervisor for production
# (See supervisor-khotbah.conf example)
```

---

## 🧪 Testing Commands

### Test 1: Upload Audio & Monitor Logs

```bash
# Terminal 1: Tail logs in real-time
tail -f storage/logs/laravel.log | grep -E "ProcessKhotbahJob|Durasi|Duration"

# Terminal 2: Upload audio via web interface
# 1. Go to: http://localhost/admin/khotbah/create
# 2. Fill form and upload MP3 file
# 3. Watch logs for:
#    - "ProcessKhotbahJob: ===== MULAI PROSES ====="
#    - "Durasi terdeteksi: 1664s = 28 menit"
#    - "✅ Transkrip berhasil disimpan"
```

### Test 2: Check Database Value

```bash
# Terminal: Use PHP Artisan Tinker
php artisan tinker

# Inside tinker:
>>> $khotbah = Khotbah::latest()->first();
>>> $khotbah->durasi;
=> 28

>>> $khotbah->audio_file;
=> "khotbah/20260103_xxx.mp3"

>>> exit;
```

### Test 3: Test Endpoint Directly

```bash
# Using curl (Linux/Mac):
curl http://localhost/admin/khotbah/123/processing-status \
  -H "X-Requested-With: XMLHttpRequest" | jq .

# Using PowerShell (Windows):
$response = Invoke-WebRequest -Uri "http://localhost/admin/khotbah/123/processing-status" `
  -Headers @{"X-Requested-With"="XMLHttpRequest"}
$response.Content | ConvertFrom-Json | ConvertTo-Json

# Expected response:
# {
#   "progress": 100,
#   "status": "done",
#   "duration": 28,
#   "audio_url": "http://localhost/storage/khotbah/xxx.mp3",
#   "transkrip_awal": "...",
#   "ringkasan_awal": "...",
#   "done": true
# }
```

### Test 4: Monitor DevTools Network Requests

```
1. Open browser: http://localhost/admin/khotbah/123
2. Press F12 (Open DevTools)
3. Go to: Network tab
4. Filter by: "processing-status"
5. Watch for requests every 4 seconds
6. Click on each request → Response tab
7. Verify JSON response includes:
   - duration: integer
   - audio_url: string
   - transkrip_awal: string or null
   - ringkasan_awal: string or null
```

### Test 5: Check Console Logs

```
1. Open browser: http://localhost/admin/khotbah/123
2. Press F12 (Open DevTools)
3. Go to: Console tab
4. You should see messages:
   - "🔄 Starting polling (every 4 seconds)..."
   - "📡 Polling response: {...}"
   - "✅ Durasi updated: 28 menit"
   - "✅ Audio player injected: http://..."
   - "✅ Transkrip updated"
   - "✅ Ringkasan updated"
   - "🎉 Processing complete!"
   - "⏹️ Polling stopped"
```

---

## 📊 Database Verification Commands

### Check Latest Upload

```sql
-- MySQL/MariaDB
SELECT 
    id_khotbah,
    audio_file,
    durasi,
    IF(transkrip_awal IS NOT NULL, 'YES', 'NO') as transkrip,
    IF(ringkasan_awal IS NOT NULL, 'YES', 'NO') as ringkasan,
    created_at
FROM khotbahs
ORDER BY id_khotbah DESC
LIMIT 5;
```

### Check All Durations

```sql
-- Find all with durasi
SELECT 
    id_khotbah,
    judul,
    durasi,
    audio_file
FROM khotbahs
WHERE durasi IS NOT NULL
ORDER BY durasi DESC;

-- Statistics
SELECT 
    COUNT(*) as total_khotbahs,
    COUNT(durasi) as with_duration,
    MIN(durasi) as shortest,
    MAX(durasi) as longest,
    ROUND(AVG(durasi)) as average,
    ROUND(SUM(durasi)/60) as total_hours
FROM khotbahs;
```

### Find Null Durations

```sql
-- Find uploads without durasi yet
SELECT 
    id_khotbah,
    audio_file,
    durasi,
    created_at
FROM khotbahs
WHERE audio_file IS NOT NULL 
AND durasi IS NULL
ORDER BY created_at DESC;
```

---

## 🐛 Debugging Commands

### View Processing Logs

```bash
# Show only ProcessKhotbahJob logs
grep "ProcessKhotbahJob" storage/logs/laravel.log

# Show duration detection logs
grep "Durasi terdeteksi\|Duration detection" storage/logs/laravel.log

# Show errors
grep "ERROR\|FAILED" storage/logs/laravel.log

# Real-time log watching
tail -f storage/logs/laravel.log
```

### Check Queue Status

```bash
# See failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Clear failed jobs
php artisan queue:clear failed
```

### Test Duration Detection Directly

```bash
# Create test file
php artisan tinker

# Inside tinker:
>>> use App\Jobs\ProcessKhotbahJob;
>>> $job = new ProcessKhotbahJob(123);
>>> $method = new ReflectionMethod($job, 'detectAudioDuration');
>>> $method->setAccessible(true);
>>> $duration = $method->invoke($job, 'khotbah/test.mp3');
>>> echo "Duration: " . $duration . " seconds";
>>> exit;
```

---

## 🚨 Troubleshooting Commands

### If Durasi Not Saving

```bash
# 1. Check if job is running
php artisan queue:work --verbose

# 2. Check logs for duration detection errors
grep "Duration detection\|Cannot detect" storage/logs/laravel.log

# 3. Verify audio file exists
ls -la storage/app/khotbah/

# 4. Test getID3 directly
php artisan tinker
>>> $getID3 = new \getID3();
>>> $info = $getID3->analyze('/path/to/audio.mp3');
>>> echo $info['playtime_seconds'];
```

### If Audio URL Missing

```bash
# 1. Check storage configuration
php artisan tinker
>>> echo config('filesystems.disks.public.url');
=> /storage

# 2. Verify storage link exists
ls -la public/storage

# 3. Create link if missing
php artisan storage:link

# 4. Test URL generation
>>> use Illuminate\Support\Facades\Storage;
>>> Storage::disk('public')->url('khotbah/test.mp3');
```

### If Polling Not Working

```bash
# 1. Check browser console for errors (F12)
# 2. Check if processing card visible
# 3. Monitor network requests
# 4. Check JavaScript syntax errors
# 5. Clear browser cache (Ctrl+Shift+Delete)
```

---

## 🔍 Monitoring in Production

### Set Up Log Rotation

```bash
# Configure in .env
APP_LOG=single
APP_LOG_MAX_FILES=30

# Or use logging.php config:
# storage/logs/laravel.log gets rotated automatically
```

### Monitor Key Metrics

```bash
# Check queue depth
php artisan queue:work --verbose | grep "Processed"

# Count job failures
grep "failed\|FAILED" storage/logs/laravel.log | wc -l

# Monitor specific errors
grep "Duration detection failed" storage/logs/laravel.log
```

### Set Up Alerts (Optional)

```bash
# Monitor log file size
watch -n 10 'ls -lh storage/logs/laravel.log'

# Alert if too many failures
grep -c "FAILED" storage/logs/laravel.log | \
  awk '{if ($1 > 10) print "ALERT: " $1 " failures"}'
```

---

## 📝 Maintenance Commands

### Regular Maintenance

```bash
# Clear old logs
find storage/logs -name "*.log" -mtime +30 -delete

# Clear old cache
php artisan cache:clear

# Optimize autoloader
composer install --no-dev --optimize-autoloader

# Clear view cache
php artisan view:clear
```

### Pre-Deployment Checklist

```bash
# Verify getID3 installed
composer show | grep getid3

# Verify ffprobe available
which ffprobe

# Check disk space
df -h

# Check database connectivity
php artisan db:show

# Run migrations (if any)
php artisan migrate

# Clear all caches
php artisan cache:clear
php artisan config:cache
php artisan view:clear

# Start queue
php artisan queue:work
```

---

## 🎯 Test Checklist (Step by Step)

```bash
# Step 1: Install
composer require getid3/getid3
php artisan cache:clear

# Step 2: Start queue (Terminal 1)
php artisan queue:work

# Step 3: Monitor logs (Terminal 2)
tail -f storage/logs/laravel.log | grep -E "ProcessKhotbahJob|Durasi"

# Step 4: Upload (Terminal 3 / Browser)
# Go to: http://localhost/admin/khotbah/create
# Upload MP3 file
# Note the ID from URL

# Step 5: Monitor processing
# Watch Terminal 2 for:
# - "===== MULAI PROSES ====="
# - "Durasi terdeteksi: XXs = YY menit"
# - "Transkrip berhasil disimpan"

# Step 6: Check database
php artisan tinker
>>> $khotbah = Khotbah::find(123);
>>> echo $khotbah->durasi;  // Should show: 28 (or your duration)

# Step 7: Test endpoint
curl http://localhost/admin/khotbah/123/processing-status | jq .

# Step 8: Open page in browser
# http://localhost/admin/khotbah/123
# Open DevTools (F12)
# Watch:
# - Network tab for polling requests
# - Console for success messages
# - UI for durasi/player appearing

# ✅ All checks passed? Ready for production!
```

---

## 🆘 Emergency Commands

### If Queue is Stuck

```bash
# Kill all queue workers
pkill -f "queue:work"

# Clear failed jobs
php artisan queue:clear failed

# Restart queue
php artisan queue:work
```

### If Need to Reprocess

```bash
# Via tinker
php artisan tinker

>>> $khotbah = Khotbah::find(123);
>>> $khotbah->update(['durasi' => null, 'transkrip_awal' => null, 'ringkasan_awal' => null]);
>>> App\Jobs\ProcessKhotbahJob::dispatch(123);
>>> exit;

# Queue should pick up job again
```

### If Cache Is Corrupted

```bash
# Clear all caches
php artisan cache:clear
redis-cli FLUSHALL        # If using Redis
memcache-cli flush_all    # If using Memcache

# Restart queue
php artisan queue:work
```

---

## 📋 Success Criteria

After running all tests, you should see:

```
✅ getID3 library installed
✅ ffprobe available on system
✅ Queue worker running
✅ Durasi detected and saved to database
✅ Durasi format: integer minutes (28, not 1664)
✅ Audio URL in endpoint response
✅ Audio player visible in browser
✅ Polling requests every 4 seconds
✅ Transkrip appears after STT (~20s)
✅ Ringkasan appears after AI (~60s)
✅ Processing card disappears
✅ Console shows all ✅ messages
✅ NO page reload at any point
```

---

## 📞 Need Help?

### Check Documentation
1. KHOTBAH_DURASI_AUDIO_FIX.md - Full guide
2. QUICK_TEST_DURASI_AUDIO.md - Quick test
3. EXACT_CODE_REFERENCE.md - Code details
4. VERIFICATION_CHECKLIST_DURASI_AUDIO.md - Verification

### Check Logs
```bash
grep "ProcessKhotbahJob\|ERROR\|FAILED" storage/logs/laravel.log
```

### Monitor Queue
```bash
php artisan queue:work --verbose
```

---

**Version:** 1.0  
**Last Updated:** 3 January 2026  
**Status:** Ready for use
