# QUICK TEST GUIDE - Khotbah Durasi Audio

**⏱️ Waktu:** 5-10 menit  
**Level:** Beginner (Admin)

---

## 🚀 Cara Test

### Step 1: Prepare Test Audio (1 menit)

Gunakan audio file apapun:
- Format: MP3, WAV, M4A
- Durasi: 10-60 menit (apa saja)
- Size: Max 50MB

**Test Files yang Cocok:**
- Podcast episode
- Sermon recording
- Music file

---

### Step 2: Open DevTools (1 menit)

```
1. Buka browser: Chrome / Firefox / Edge
2. Press F12 (atau Ctrl+Shift+I)
3. Go to tab: NETWORK
4. Filter: "processing-status"
```

---

### Step 3: Upload Audio & Monitor (3-5 menit)

**Action:**
1. Go to: `http://localhost/admin/khotbah/create`
2. Fill form:
   - Audio File: [Choose your MP3]
   - Judul: "Test Khotbah" 
   - Pengkhotbah: "Admin Test"
   - Tanggal: [Any date]
3. Click "Upload & Proses Selanjutnya"

**Observe:**
- ✅ File uploaded
- ✅ Page redirect to detail page
- ✅ Processing card visible: "Memproses Audio Khotbah"

---

### Step 4: Monitor Polling Requests (5 menit)

**In DevTools Network tab:**

```
Watch for these requests (every 4 seconds):

Request:  GET /admin/khotbah/XXX/processing-status

Response example (first 10 seconds):
{
  "progress": 20,
  "status": "processing",
  "duration": null,          ← Still null
  "audio_url": "http://...",
  "transkrip_awal": null,
  "ringkasan_awal": null,
  "done": false
}

Response after 10 seconds:
{
  "progress": 40,
  "status": "processing",
  "duration": 28,            ← NOW HAS VALUE!
  "audio_url": "http://...",
  "transkrip_awal": null,
  "ringkasan_awal": null,
  "done": false
}
```

**In Page (UI):**

```
Timeline:

T=0s   :
  ├─ Processing card: VISIBLE
  ├─ Audio player: NOT VISIBLE
  ├─ Durasi: "Terdeteksi otomatis saat upload"

T=4-8s :
  ├─ Durasi updated: "28 menit (berdasarkan audio)" ✅
  ├─ Audio player: NOW VISIBLE & PLAYABLE ✅
  ├─ Can play audio without refresh

T=20s  :
  ├─ Transkrip section: Shows content ✅

T=60s  :
  ├─ Ringkasan section: Shows content ✅

T=100s :
  ├─ Processing card: HIDDEN ✅
  ├─ All sections: FILLED
  ├─ Polling: STOPPED ✅
```

---

## ✔️ Validation Checklist

### Database Check

```sql
-- Check if durasi saved correctly
SELECT id_khotbah, audio_file, durasi, transkrip_awal, ringkasan_awal 
FROM khotbahs 
ORDER BY id_khotbah DESC 
LIMIT 1;

-- Expected result:
-- id: 123, durasi: 28, transkrip_awal: [text], ringkasan_awal: [text]
```

### Browser Console Check (F12)

```javascript
// You should see these logs:

✓ Bootstrap loaded - Modal ready
🔄 Starting polling (every 4 seconds)...
📡 Polling response: {progress: 5, ...}
✅ Durasi updated: 28 menit
✅ Audio player injected: http://localhost/storage/khotbah/xxx.mp3
✅ Transkrip updated
✅ Ringkasan updated
🎉 Processing complete!
⏹️ Polling stopped
```

### Audio Player Check

```
1. Look for: <audio controls> element
2. Try to play audio
3. Expected: Audio plays without issues
4. No page reload after playing
```

---

## ❌ Common Issues & Fixes

### Issue 1: Durasi tetap NULL

**Sign:** Durasi tidak berubah dari "Terdeteksi otomatis saat upload"

**Fix:**
```bash
# 1. Check getID3 is installed
composer show | grep getid3

# 2. Install if missing
composer require getid3/getid3

# 3. Check ffprobe available
which ffprobe

# 4. Check logs
grep "Duration detection" storage/logs/laravel.log
```

---

### Issue 2: Audio player tidak muncul

**Sign:** Audio player tidak visible meskipun polling running

**Fix:**
```javascript
// In console, check:
document.querySelector('audio')  // Should not be null

// If null, check response:
fetch('/admin/khotbah/123/processing-status')
  .then(r => r.json())
  .then(d => console.log(d.audio_url))  // Should have URL
```

---

### Issue 3: Polling tidak start

**Sign:** No requests in Network tab every 4 seconds

**Fix:**
```javascript
// Check if processing card visible
const card = document.querySelector('.processing-info-card');
console.log('Card visible:', card && card.offsetParent !== null);

// If false, polling won't start (which is correct - no processing)
```

---

## 📊 Success Criteria

✅ **Test PASSED if:**

- [ ] Durasi appears as "XX menit (berdasarkan audio)" (not NULL)
- [ ] Audio player visible & playable within 10 seconds
- [ ] Transkrip content appears (not "Belum tersedia")
- [ ] Ringkasan content appears (not "Belum tersedia")
- [ ] Processing card hides automatically (not manually)
- [ ] Polling requests visible in DevTools (every 4 seconds)
- [ ] **NO window.location.reload() called** (page never refreshes)
- [ ] Console shows success messages (✅ Durasi updated, etc.)

---

## 🐛 Debug Commands

### 1. Check Queue Worker

```bash
# Terminal 1: Start queue worker
php artisan queue:work

# You should see:
# Processing: App\Jobs\ProcessKhotbahJob
# Processed: App\Jobs\ProcessKhotbahJob
```

### 2. Monitor Logs

```bash
# Terminal 2: Watch logs
tail -f storage/logs/laravel.log

# Search for:
grep "ProcessKhotbahJob" storage/logs/laravel.log
grep "Durasi terdeteksi" storage/logs/laravel.log
```

### 3. Database Query

```bash
# Check if durasi saved
php artisan tinker
>>> Khotbah::latest()->first()->durasi;
=> 28

>>> Khotbah::latest()->first()->audio_file;
=> "khotbah/20260103_xxx.mp3"
```

---

## 📝 Test Report Template

```
Test Date: [DATE]
Test Time: [TIME]
Tester: [YOUR_NAME]

Audio File Used: [FILE_NAME] (duration: [SECS] seconds)
Expected Duration: [MINUTES] menit

✅ Durasi detected correctly:    [ ] YES  [ ] NO
✅ Audio player visible:          [ ] YES  [ ] NO
✅ Transkrip appears:             [ ] YES  [ ] NO
✅ Ringkasan appears:             [ ] YES  [ ] NO
✅ Processing card hidden:        [ ] YES  [ ] NO
✅ No page reload:                [ ] YES  [ ] NO
✅ Polling requests visible:      [ ] YES  [ ] NO

Issues Found:
[List any issues or errors]

Notes:
[Any additional observations]

Overall Result: [ ] PASS  [ ] FAIL
```

---

## 🎯 Next Steps After Test

If **ALL** checks pass ✅:
1. ✅ Ready for deployment
2. ✅ No database migrations needed
3. ✅ No breaking changes
4. ✅ Safe to deploy to production

If **ANY** check fails ❌:
1. Check troubleshooting section
2. Review console logs
3. Check database values
4. Run `php artisan cache:clear`
5. Retry from Step 1

---

**Test Created:** 3 January 2026  
**Version:** 1.0

Good luck with testing! 🚀
