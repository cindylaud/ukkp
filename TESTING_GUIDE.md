# Testing Guide - Real-Time Processing with Cache

## 🧪 Quick Test Scenario

### Setup
1. Make sure Queue worker is running:
   ```bash
   php artisan queue:work --queue=default
   ```

2. Clear cache (optional):
   ```bash
   php artisan cache:clear
   ```

3. Open browser DevTools (F12) → Console tab

---

## ✅ Test Case 1: Full Processing Flow

### Steps
1. **Navigate to:** Admin Khotbah Upload page
   - URL: `/admin/khotbah/create`

2. **Fill Form:**
   - Judul: "Test Khotbah Real-Time"
   - Nama Pengkhotbah: "Pas. Test"
   - Tanggal Khotbah: Today's date
   - Estimasi Durasi: 15 (minutes, optional)
   - Audio File: Select any MP3/WAV file (~1-5 MB)

3. **Submit Form**
   - Should redirect to detail page immediately
   - Console should show: `"📄 Detail Khotbah ID: [ID]"`

4. **Observe Processing Card**
   - Progress bar should appear: "Memproses: 0%"
   - Processing card visible

5. **Monitor Progress (every 4 seconds):**
   - Console logs: `"🔄 Realtime processing polling started"`
   - Progress updates should appear in sequence:
     ```
     Progress 5% → Status: processing
     Progress 10% → Status: processing
     Progress 20% → Status: processing
     Progress 50% → Status: processing
     Progress 70% → Status: processing
     Progress 90% → Status: processing
     Progress 100% → Status: done
     ```

6. **Verify Transcript Injection**
   - Transkrip Awal box should populate (card-empty → card-filled)
   - Animation: Fade-in with smooth transition

7. **Verify Processing Card Hides**
   - After 100%, processing card should disappear (d-none class)
   - Console: Polling should stop

8. **Check Durasi Display**
   - Duration should show in MM:SS format
   - Example: "2:45" (2 minutes 45 seconds)

---

## ✅ Test Case 2: Estimasi Display

### Expected Behavior
1. Fill form with Estimasi: 20 minutes
2. After upload completes, detail page shows:
   ```
   Durasi Audio: 2:45 (detected)
   Estimasi Durasi: 20 menit (entered)
   ```

3. Both should display correctly without conflict

---

## ✅ Test Case 3: Cache Verification

### Manual Cache Check
```bash
# SSH into server or Artisan tinker
php artisan tinker

# Check cache value
>>> Cache::get('khotbah_progress_1')
=> 100

>>> Cache::get('khotbah_status_1')
=> "done"

>>> Cache::get('khotbah_transcript_1')
=> "long text..."

# Check cache expiration
>>> Cache::get('khotbah_progress_1', function() { return 'expired'; })
=> "expired"  // if TTL passed
```

---

## ✅ Test Case 4: API Endpoint

### Test Progress Endpoint
```bash
# From browser console
fetch('/admin/khotbah/1/processing-status')
  .then(r => r.json())
  .then(data => console.log(data))

# Expected response:
{
  "progress": 100,
  "status": "done",
  "transkrip_awal": "text content...",
  "ringkasan_awal": "summary...",
  "duration": 165,
  "done": true
}
```

---

## ✅ Test Case 5: Mobile Responsiveness

### Steps
1. Open detail page on mobile (or use DevTools responsive mode)
2. Processing card should:
   - Stack vertically
   - Fit screen width
   - Show progress bar clearly
3. Card animations should be smooth
4. No overflow or cutoff

---

## 🔍 Console Debugging

### Expected Console Logs

```
✓ Bootstrap loaded - Modal ready
📄 Detail Khotbah ID: 1
🔄 Realtime processing polling started (interval: 4000ms)
ProcessKhotbahJob: Progress 5% | Status: processing
ProcessKhotbahJob: Progress 10% | Status: processing
ProcessKhotbahJob: Durasi terdeteksi: 165 detik
ProcessKhotbahJob: Progress 20% | Status: processing
ProcessKhotbahJob: Progress 50% | Status: processing
ProcessKhotbahJob: Progress 70% | Status: processing
ProcessKhotbahJob: Progress 90% | Status: processing
SummarizeKhotbahJob: Progress 95% | Status: processing
SummarizeKhotbahJob: Progress 100% | Status: done
[UI shows processing card → hidden]
[Transcript appears with fade-in animation]
```

---

## ❌ Troubleshooting

### Issue: Progress Stuck at 0%

**Cause:** Job not running  
**Fix:**
```bash
# Check if queue worker is running
ps aux | grep "queue:work"

# If not, start it:
php artisan queue:work --queue=default

# Or use supervisor (production)
supervisorctl status
```

### Issue: Transcript Not Appearing

**Cause:** Cache empty, STT failed  
**Fix:**
```bash
# Check Job logs
tail -f storage/logs/laravel.log | grep ProcessKhotbahJob

# Check cache manually
php artisan tinker
>>> Cache::get('khotbah_transcript_1')

# If null, check database
>>> Khotbah::find(1)->transkrip_awal
```

### Issue: Progress Updates Too Slow

**Cause:** Polling interval too large  
**Fix:** Edit show.blade.php
```javascript
const pollingIntervalMs = 2000;  // Change from 4000 to 2000
```

### Issue: Progress Bar Not Animating

**Cause:** CSS not loaded  
**Fix:**
- Clear browser cache (Ctrl+Shift+Delete)
- Hard refresh (Ctrl+Shift+R)
- Check DevTools → Network for CSS file

### Issue: API Returns 404

**Cause:** Route not registered  
**Fix:**
```bash
# Check route is registered
php artisan route:list | grep processing-status

# Should show:
# GET    admin/khotbah/{khotbah}/processing-status
```

---

## 📊 Performance Testing

### Load Test (using Apache Bench)
```bash
# Single request
ab -n 1 -c 1 http://localhost/admin/khotbah/1/processing-status

# 100 concurrent requests
ab -n 100 -c 10 http://localhost/admin/khotbah/1/processing-status

# Expected response time: < 50ms per request
```

### Expected Metrics
- **Response Time:** 5-50ms (Cache)
- **CPU Usage:** < 1% during polling
- **Memory:** < 5MB per concurrent polling
- **Cache Hit Rate:** > 99%

---

## ✅ Acceptance Criteria

All items below must be verified:

- [ ] Progress bar updates every 4 seconds
- [ ] Progress values: 0% → 10% → 20% → 50% → 70% → 90% → 100%
- [ ] Transcript appears when progress = 90%
- [ ] Summary appears when progress = 100%
- [ ] Processing card hides when progress = 100%
- [ ] Polling stops after completion
- [ ] No console errors
- [ ] Card animations smooth (fade-in)
- [ ] Durasi shows MM:SS format
- [ ] Estimasi displays if set
- [ ] Mobile layout responsive
- [ ] API endpoint returns correct JSON
- [ ] Cache keys expire after 24 hours
- [ ] Database values used as fallback

---

## 📋 Regression Testing

### Test with Existing Khotbahs
1. Navigate to existing khotbah detail page
2. Verify no processing card shows (only if transkrip_awal is NULL)
3. Verify durasi and estimasi display correctly
4. Verify transcript/summary display as normal

### Test Failed Uploads
1. Upload with invalid audio file
2. Verify error message shows
3. Verify progress stuck at 0% or shows error
4. Verify Job marked as failed

---

## 🎯 Sign-Off Checklist

- [ ] All tests pass
- [ ] Console logs match expected output
- [ ] Progress reaches 100%
- [ ] Transcript/Summary injected correctly
- [ ] Processing card hides
- [ ] No database errors
- [ ] Cache working properly
- [ ] Mobile responsive
- [ ] No breaking changes to existing features
- [ ] Ready for production

---

**Last Updated:** January 2, 2026  
**Status:** Ready for QA Testing
