# ✅ QUICK START - Test Progress Bar Feature

**Time**: 10 minutes
**Difficulty**: Easy

---

## 🚀 Setup (2 minutes)

### 1. Clear Cache
```bash
cd backend-ukkp
php artisan cache:clear
php artisan route:cache
```

### 2. Run Migrations (if not done)
```bash
php artisan migrate
```

### 3. Start Queue Worker
```bash
# Terminal 1
php artisan queue:work --verbose
```

### 4. Start FastAPI (if needed)
```bash
# Terminal 2
cd ml-ukkp
python main.py
# Expected: Uvicorn running on http://127.0.0.1:8001
```

### 5. Start Laravel (if needed)
```bash
# Terminal 3
cd backend-ukkp
php artisan serve
# Expected: http://127.0.0.1:8000
```

---

## 🧪 Test Sequence (8 minutes)

### Test 1: Visual Check (1 minute)
1. Open browser: http://localhost:8000/admin/khotbah
2. Click any khotbah to open detail page
3. Scroll down to "Ringkasan Awal (Admin)" card
4. Look for button "Buat Ringkasan"

**Expected**:
```
✅ Button visible in card header
✅ Button text: "📝 Buat Ringkasan" (or similar)
✅ Button not disabled
✅ No progress bar visible yet
```

---

### Test 2: Click Button (1 minute)
1. Make sure transkrip_awal has content
   - If empty, run STT first: click "Jalankan STT"
2. Click "Buat Ringkasan" button
3. Observe immediately

**Expected**:
```
✅ Button becomes disabled
✅ Button shows spinner: ⟳ Sedang merangkum...
✅ Progress bar appears with smooth animation
✅ Progress bar at ~10%
✅ Status text: "Mengirim data ke server..."
✅ Textarea empty (waiting for result)
```

---

### Test 3: Progress Animation (3 minutes)
1. Watch progress bar for next 30-60 seconds
2. Observe status text changes

**Expected Timeline**:
```
0-5 sec:  Progress 10%, "Mengirim data ke server..."
5-15 sec: Progress 30-40%, "Model sedang memproses..."
15-40 sec: Progress 50-80%, "Ringkasan sedang dibuat..."
40-60 sec: Progress 85-90%, still processing...
60+ sec:  Progress 100%, "Ringkasan selesai!"
```

---

### Test 4: Completion (1 minute)
1. Wait for progress bar to reach 100%

**Expected**:
```
✅ Progress bar reaches 100%
✅ Status text: "Ringkasan selesai!"
✅ Textarea populates with ringkasan
✅ Button changes to "📝 Buat Ulang" (or normal state)
✅ Progress bar fades out smoothly
✅ Button returns to enabled state
✅ Can click again to generate new ringkasan
```

---

### Test 5: Verify Data (1 minute)
1. Check that ringkasan was saved to database

```bash
php artisan tinker

# Check khotbah
>>> $khotbah = App\Models\Khotbah::find(1);
>>> $khotbah->ringkasan_awal;
# Should show ringkasan text

>>> $khotbah->summary_status;
# Should show 'done'

>>> exit
```

**Expected**:
```
✅ ringkasan_awal has content (not empty)
✅ summary_status = 'done'
✅ Content looks like a proper summary
```

---

## 🐛 Troubleshooting

### Problem: Button doesn't appear
**Solution**: 
1. Refresh page: F5
2. Check browser console: F12 → Console
3. Look for JavaScript errors
4. Verify show.blade.php was updated

### Problem: Button click does nothing
**Solution**:
1. Check DevTools Network tab (F12 → Network)
2. Click button, look for POST request to `/admin/khotbah/{id}/summarize`
3. If no request, JavaScript error in console
4. Check if CSRF token exists in page source: Ctrl+U → search "csrf"

### Problem: Progress bar appears but doesn't update
**Solution**:
1. Check Network tab for polling requests to `/api/khotbah/{id}/status`
2. If requests fail, verify endpoint exists
3. Check queue worker console for job processing
4. Verify Laravel log: `tail -f storage/logs/laravel.log`

### Problem: Progress bar reaches 100% but textarea empty
**Solution**:
1. Check database: Is ringkasan_awal populated?
2. Check if summary_status = 'done'
3. Check FastAPI console for errors
4. Check Laravel log for SummarizeKhotbahJob errors

### Problem: Page not responsive on mobile
**Solution**:
1. Check Bootstrap 5 is loaded
2. Test on different screen sizes
3. Open DevTools, toggle device toolbar
4. Verify CSS has proper media queries

---

## 📊 Success Criteria

After all tests, you should see:

```
✅ Button visible and clickable
✅ Progress bar shows and animates
✅ Status text updates appropriately
✅ Ringkasan appears in textarea
✅ Database saves ringkasan
✅ No JavaScript errors in console
✅ No server errors in logs
✅ Works on desktop, tablet, mobile
✅ Can generate multiple summaries
```

---

## 🎯 What to Check in Console

### Browser Console (F12 → Console)
```javascript
// Should NOT see these errors:
// ❌ Uncaught ReferenceError: khotbahId is not defined
// ❌ Cannot read property 'getElementById'
// ❌ CSRF token not found

// Should see these logs (if you add them):
// ✅ "Starting ringkasan process..."
// ✅ "Polling status endpoint..."
// ✅ "Ringkasan complete!"
```

### Network Tab (F12 → Network)
```
POST /admin/khotbah/1/summarize      200 OK
GET  /api/khotbah/1/status           200 OK (repeat every 2s)
GET  /api/khotbah/1/status           200 OK
GET  /api/khotbah/1/status           200 OK
... (continues until status = done)
```

### Laravel Log (storage/logs/laravel.log)
```
▶️ SummarizeKhotbahJob dijalankan untuk ID: 1
🔄 Mengirim teks ke FastAPI untuk ringkasan...
📥 Ringkasan diterima dari API
✅ Ringkasan berhasil disimpan untuk khotbah ID 1
```

---

## ⏱️ Timing Reference

**For typical sermon (10,000 words)**:
- Sending to server: 1-2 seconds
- Gemini processing: 20-40 seconds
- Return result: 1-2 seconds
- **Total: 30-60 seconds**

If it takes longer than 90 seconds:
- Check FastAPI is running
- Check Gemini API is accessible
- Check network latency

---

## 📝 Quick Reference

| Action | Expected Result |
|--------|-----------------|
| Click button | Spinner appears, progress bar shows |
| Wait 30 sec | Progress reaches 60% |
| Wait 60 sec | Progress reaches 100%, summary shows |
| Click again | New summary can be generated |
| Check DB | ringkasan_awal has content |
| Refresh page | Summary persists |

---

## ✅ Final Checklist

Before marking as complete:

- [ ] All 3 services running (Laravel, FastAPI, Queue)
- [ ] Can open admin khotbah detail page
- [ ] "Buat Ringkasan" button visible
- [ ] Button clickable and disables on click
- [ ] Progress bar appears and animates
- [ ] Status text updates every 2 seconds
- [ ] Ringkasan appears in textarea after completion
- [ ] Database updates with new summary
- [ ] No errors in console or logs
- [ ] Works on mobile too

---

**If all checks pass**: ✅ **YOU'RE DONE!**

The progress bar feature is working perfectly. Enjoy! 🎉

---

**Need help?** Check the detailed guide: `PROGRESS_BAR_IMPLEMENTATION.md`
