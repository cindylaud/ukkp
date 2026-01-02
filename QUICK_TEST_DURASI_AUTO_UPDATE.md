# 🧪 QUICK TEST - DURASI AUTO-UPDATE & POLLING

## ⚡ 5-MINUTE TEST

### STEP 1: Upload Audio (1 min)
```
1. Go: Admin > Khotbah > Create
2. Fill: Judul, Pengkhotbah, Tanggal
3. Upload: Audio file (MP3/WAV)
4. Submit
5. Redirects to: Show page
```

### STEP 2: Watch Processing (2 min)
```
1. Show page loads (processing card visible)
2. Open DevTools (F12) → Network tab
3. Watch requests to /processing-status (setiap 4 detik)
4. Expected: Requests happen every 4 seconds
```

### STEP 3: Monitor Durasi Update (2 min)
```
1. Wait ~10 seconds
2. Check: "Durasi Audio" field
3. Expected: 
   - Change from "Terdeteksi otomatis..."
   - To: "X menit (berdasarkan audio)"
4. NO RELOAD NEEDED ✓
```

### STEP 4: Monitor Transkrip Update (bonus)
```
1. Wait ~30 more seconds
2. Check: Transkrip Awal section
3. Expected:
   - Change from "Belum tersedia"
   - To: [actual transcript text]
4. NO RELOAD NEEDED ✓
```

---

## 🔍 WHAT TO LOOK FOR

### Network Tab (DevTools → Network)
```
GET /admin/khotbah/123/processing-status  ← Repeated every 4 seconds
GET /admin/khotbah/123/processing-status  ← Until status = done
GET /admin/khotbah/123/processing-status  ← Then stops (no more requests)
```

### Console (DevTools → Console)
```
✓ Expected messages:
  - "🔄 Starting polling (every 4 seconds)..."
  - "📡 Polling response: {duration: 28, ...}"
  - "✅ Durasi updated: 28"
  - "✅ Transkrip updated"
  - "🎉 Processing complete!"
  - "⏹️ Polling stopped"

❌ SHOULD NOT see:
  - "Polling error:"
  - "Failed to fetch"
  - Any red errors
```

### Visual Check
```
PROCESSING CARD:
- Initially: Visible ✓
- After done: Hidden ✓

DURASI FIELD:
- Initially: "Terdeteksi otomatis saat upload"
- ~10s later: "28 menit (berdasarkan audio)" ✓

TRANSKRIP:
- Initially: Empty "Belum tersedia"
- ~30s later: Full text content ✓

NO PAGE RELOAD: ✓ (no F5, no location.reload)
```

---

## ✅ SUCCESS CRITERIA

All of these must happen WITHOUT reload:

- [ ] Durasi field updates from "Terdeteksi..." to "X menit..."
- [ ] Transkrip section updates from "Belum tersedia" to actual text
- [ ] Ringkasan section updates (if applicable)
- [ ] Processing card disappears automatically
- [ ] Console shows "🎉 Processing complete!"
- [ ] Network tab shows polling requests every 4 seconds
- [ ] Polling stops (no more requests) after done

---

## ⚠️ TROUBLESHOOTING

### Durasi NOT updating
```
Check:
1. DevTools Console - any errors?
2. ProcessKhotbahJob.php - is it saving durasi?
3. /processing-status endpoint - returning duration?
4. show.blade.php - is polling code present?

Debug:
- Add console.log in pollStatus()
- Check DB manually: SELECT durasi FROM khotbahs WHERE id = ?
```

### Polling NOT happening
```
Check:
1. Is processing card visible? (offsetParent !== null)
2. Is polling interval set? (4000ms)
3. DevTools Network tab - any requests at all?
4. Console - any polling error messages?

Debug:
- Check: document.querySelector('.processing-info-card')
- Verify: offsetParent (must not be null if visible)
```

### Transkrip NOT updating
```
Check:
1. /processing-status endpoint - returning transkrip_awal?
2. Show.blade.php - is element ID correct (#transkrip-awal)?
3. Console - any update messages?

Debug:
- Check DB: SELECT transkrip_awal FROM khotbahs WHERE id = ?
- Check endpoint response JSON
```

---

## 📊 EXPECTED TIMELINE

```
0s      Page load
↓ (wait)
5-10s   Durasi appears ✅
↓ (wait)
30-40s  Transkrip appears ✅
↓ (wait)
60-90s  Ringkasan appears ✅
↓ (wait)
95-100s Processing card disappears ✅
        Polling stops ✅
```

Times may vary based on audio length and server load.

---

## 🎯 FINAL CHECK

After audio processing completes:

1. **Database Check:**
   ```sql
   SELECT id_khotbah, durasi, transkrip_awal, ringkasan_awal 
   FROM khotbahs 
   WHERE id_khotbah = <uploaded-id>;
   ```
   - durasi should = integer minutes (not null, not seconds)
   - transkrip_awal should = full text (not null)
   - ringkasan_awal should = summary text (not null)

2. **UI Check:**
   - All fields visible and correct
   - Processing card hidden
   - No error messages

3. **Network Check:**
   - Polling requests stopped
   - No failed requests
   - Response times normal

---

## ✨ YOU'RE DONE WHEN:

✅ Everything updates without reload  
✅ Durasi saved as minutes (not seconds)  
✅ Console shows success messages  
✅ Database has correct values  
✅ Processing card disappears  
✅ Polling stops after done

---

**Test duration:** 5-10 minutes  
**Expected result:** All auto-updates work, no reload needed  
**If stuck:** Check console & network tabs for clues
