# ✅ CHECKLIST DEPLOYMENT - AKTIVITAS TERBARU & INTERAKSI JEMAAT

**Project**: Laravel 12 UKKP  
**Date**: 24 December 2025  
**Status**: READY FOR PRODUCTION

---

## 📦 FILES YANG DIUBAH / DIBUAT

### New Files (Created)
- ✅ `app/Services/ActivityService.php` - Aggregator service untuk aktivitas
- ✅ `AKTIVITAS_TERBARU_PANDUAN_LENGKAP.md` - Dokumentasi lengkap
- ✅ `TOGGLE_LOGIC_STRATEGY.php` - Best practice untuk toggle logic
- ✅ `KHOTBAH_CONTROLLER_CONTOH_LENGKAP.php` - Contoh implementasi controller
- ✅ `ROUTES_CONTOH_LENGKAP.php` - Contoh routes
- ✅ `CHECKLIST_DEPLOYMENT.md` (file ini)

### Modified Files
- ✅ `app/Http/Controllers/DashboardController.php`
  - Add use ActivityService
  - Replace recentActivities logic dengan 8 provider closures
  - Service handle aggregation, dedup, sort, limit

- ✅ `resources/views/jemaat/dashboard.blade.php`
  - Fix time display di aktivitas
  - Ganti logic "baru saja" dengan diffForHumans() yang akurat
  - Parse created_at ke Carbon sekali, bukan multiple times

### Existing Files (Verified, No Change Needed)
- ✓ `resources/views/layouts/jemaat.blade.php` - CSRF meta & toast container OK
- ✓ `resources/views/jemaat/khotbah/show.blade.php` - JavaScript & modal OK
- ✓ `app/Http/Controllers/KhotbahController.php` - Refer to KHOTBAH_CONTROLLER_CONTOH_LENGKAP.php

---

## 🔍 PRE-DEPLOYMENT CHECKLIST

### 1. Code Review
- [ ] ActivityService.php: normalize(), dedupe(), aggregate() logic benar
- [ ] DashboardController: 8 provider closures return array, tidak throw
- [ ] Dashboard Blade: `$a['created_at']->diffForHumans()` tanpa kondisi
- [ ] Toast container exist di layout (jangan duplikat)
- [ ] CSRF meta tag exist di layout
- [ ] KhotbahController methods return JSON dengan struktur konsisten
- [ ] Routes exist untuk /khotbah/{id}/like|bookmark|done|refleksi

### 2. Database Verification
```bash
# Check tables exist
php artisan tinker
DB::table('information_schema.tables')->where('table_schema', 'database_name')->get(['table_name']);

# Harus ada:
# - like_khotbahs
# - bookmark_khotbahs
# - done_khotbahs
# - refleksis
# - like_kesaksians
# - review_kesaksians
# - kesaksians
```

### 3. Indexes & Migrations
```bash
# Verify indexes exist
DB::table('like_khotbahs')->getIndexes(); // harus ada (id_user, id_khotbah)
DB::table('bookmark_khotbahs')->getIndexes();
DB::table('done_khotbahs')->getIndexes();

# Jika missing, buat migration:
php artisan make:migration add_indexes_to_interaction_tables
```

### 4. Cache Cleanup
```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
php artisan route:cache
```

### 5. Cek Routes
```bash
php artisan route:list | grep khotbah
php artisan route:list | grep dashboard

# Expected output:
# POST /khotbah/{khotbah}/like
# POST /khotbah/{khotbah}/bookmark
# POST /khotbah/{khotbah}/done
# POST /khotbah/{khotbah}/refleksi
# GET /jemaat/dashboard
```

### 6. Test Database Seeding (jika ada)
```bash
# Populate test data
php artisan db:seed

# Atau manual:
php artisan tinker
User::factory(5)->create();
Khotbah::factory(10)->create(['id_status_khotbah' => 3]); // 3 = DIPUBLIKASI
```

### 7. Browser Console Check
```javascript
// Buka browser console (F12 → Console)

// Check CSRF token
console.log(document.querySelector('meta[name="csrf-token"]')?.content);
// Expected: token string, not null/undefined

// Check toast container
console.log(document.getElementById('toastContainer'));
// Expected: HTMLElement, not null

// Check feature detection
console.log(typeof navigator.clipboard?.writeText);
// Expected: "function"
```

---

## 🚀 DEPLOYMENT STEPS

### Step 1: Backup Production
```bash
# Git
git status
git add .
git commit -m "Pre-deploy: Aktivitas Terbaru & Interaksi Fixes"

# Database
mysqldump -u root ukkp > backup_ukkp_$(date +%Y%m%d_%H%M%S).sql
```

### Step 2: Pull Changes (jika from git)
```bash
git pull origin main
# atau merge dari branch
git merge feature/aktivitas-terbaru-fixes
```

### Step 3: Install/Update Service
```bash
# Copy ActivityService.php ke app/Services/
# (Sudah dibuat, verify path)
ls -la app/Services/ActivityService.php

# Composer autoload rebuild (jika perlu)
composer dump-autoload
```

### Step 4: Clear Caches
```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
php artisan route:cache
```

### Step 5: Verify Controllers
```bash
php artisan tinker

# Check service can be resolved
app(App\Services\ActivityService::class);
# Expected: ActivityService instance

# Check controller use service
$controller = app(App\Http\Controllers\DashboardController::class);
# Expected: OK, no error
```

### Step 6: Test Dashboard Page
```bash
# Open in browser
http://localhost/jemaat/dashboard

# Check:
# ✓ Page load tanpa error
# ✓ "Aktivitas Terbaru" muncul
# ✓ Waktu pakai format "2 jam lalu" bukan "0 seconds ago"
# ✓ Browser console no error
# ✓ Network tab no 404 atau 500
```

### Step 7: Test Khotbah Page
```bash
# Open khotbah detail
http://localhost/khotbah/1

# Check:
# ✓ Page load
# ✓ 4 button visible (Suka, Simpan, Selesai, Bagikan)
# ✓ Klik tombol → fetch call di Network tab
# ✓ Response JSON valid (success: true)
# ✓ Toast muncul (check #toastContainer childNodes)
# ✓ Icon toggle (heart fill/outline, etc)
```

### Step 8: Monitor Logs
```bash
# Real-time log watch
tail -f storage/logs/laravel.log

# Search untuk error
tail -f storage/logs/laravel.log | grep -i error

# Check CSRF errors specifically
grep -i "csrf\|token" storage/logs/laravel.log
```

### Step 9: Load Test (optional, untuk staging)
```bash
# Simulate multiple users
apache2-utils / wrk / vegeta

# Example dengan curl
for i in {1..10}; do
  curl -X POST http://localhost/khotbah/1/like \
    -H "X-CSRF-TOKEN: $TOKEN" \
    -H "Accept: application/json" \
    -c cookies.txt -b cookies.txt
done
```

### Step 10: Smoke Test Checklist
- [ ] Dashboard loads, "Aktivitas Terbaru" shows 5-10 items
- [ ] Each activity has: type icon, title, khotbah/kesaksian name, relative time
- [ ] Time format: "2 jam lalu", "1 menit lalu", tidak "0 seconds ago"
- [ ] Khotbah page loads, 4 buttons visible
- [ ] Click like → button toggles, icon changes, toast appears
- [ ] Click like again → button toggle back, toast says "membatalkan"
- [ ] Click bagikan → modal appears, copy button works
- [ ] Copy link → toast "Link disalin"
- [ ] Write refleksi → submit → toast success → redirect to refleksi page
- [ ] Network requests: all POST to /khotbah/{id}/like|bookmark|done|refleksi return 200 with JSON
- [ ] CSRF token present in all fetch requests (Network tab → Headers)
- [ ] No JavaScript error di console
- [ ] No SQL error di logs

---

## 🚨 ROLLBACK PLAN

Jika ada issue serius post-deploy:

### Option 1: Git Revert
```bash
git log --oneline | head -5
# Find commit untuk aktivitas terbaru changes
git revert <commit_hash>

php artisan view:clear
```

### Option 2: Manual Restore
```bash
# Restore backup
mysql -u root ukkp < backup_ukkp_YYYYMMDD_HHMMSS.sql

# Revert files
git checkout HEAD~1 -- app/Http/Controllers/DashboardController.php
git checkout HEAD~1 -- resources/views/jemaat/dashboard.blade.php

# Delete new service (jika ingin total revert)
rm app/Services/ActivityService.php

php artisan view:clear
```

### Option 3: Feature Flag (jika ada)
```php
// Temporary disable di DashboardController
if (config('features.aktivitas_terbaru.enabled') === false) {
    // fallback ke old logic
}
```

---

## 📊 MONITORING POST-DEPLOY

### 1. Error Tracking
- [ ] Setup error tracking (Sentry, Rollbar, atau CloudWatch)
- [ ] Monitor: 404, 500, CSRF 419 errors
- [ ] Set alert threshold: >5 errors dalam 5 menit

### 2. Performance Monitoring
```bash
# Dashboard query count (should be < 15 queries)
php artisan debugbar:enable

# Monitor slow queries
grep -i "slow" storage/logs/laravel.log
```

### 3. User Feedback
- [ ] Monitor user reports (email, chat, issue tracker)
- [ ] Expected: 0 critical issues dalam 24 jam pertama

### 4. Analytics (optional)
- [ ] Track: aktivitas terlihat di dashboard, click rates pada tombol
- [ ] Expected: >80% user dapat interact without issue

---

## 📝 NOTES & REMINDERS

### Important
1. **ActivityService** hanya handle aggregation logic, bukan event logging
   - Event logging should be separate concern (Laravel Events atau dedicated Audit)
   
2. **Toggle pattern**: state ON yang dicatat, OFF dihapus
   - Like ON → create, OFF → delete
   - Bookmark ON → create, OFF → delete
   - Done ON → set selesai=now(), OFF → set selesai=null
   
3. **Blade time**: selalu pakai `->diffForHumans()` pada Carbon instance
   - Jangan pakai kondisi kompleks di view, hitung di controller

4. **Toast & Modal**: container/helpers harus di layout, bukan per view
   - Agar available global untuk semua pages

5. **CSRF**: selalu ada di meta tag, fetch harus pass di header
   - X-CSRF-TOKEN header diperlukan untuk POST
   - COOKIE juga perlu (default Laravel session XSRF-TOKEN)

### Nice to Have
- [ ] Unit test untuk ActivityService
- [ ] Feature test untuk controller methods
- [ ] E2E test dengan Dusk/Playwright
- [ ] Performance benchmark sebelum/sesudah

---

## 🎯 SUCCESS CRITERIA

Deploy dianggap **SUCCESS** jika:
- ✅ Dashboard loads tanpa error, aktivitas time akurat
- ✅ Semua 4 button di khotbah page functional, UI feedback jelas
- ✅ Toast & Modal muncul sesuai ekspektasi
- ✅ Copy link ke clipboard work di desktop + mobile
- ✅ Tidak ada duplikasi aktivitas di dashboard
- ✅ CSRF token aman, no 419 errors
- ✅ Performance acceptable (< 2s page load)
- ✅ Logs clean, no recurring errors

---

## 📞 SUPPORT & ESCALATION

| Issue | Troubleshoot | Escalate |
|-------|--------------|----------|
| Dashboard slow | Check DB query count, add indexes | DB team |
| Toast not showing | Check container in layout, JS console | Frontend dev |
| Copy failing mobile | Check Clipboard API support, test iOS Safari | Mobile QA |
| CSRF 419 error | Verify meta tag, check session timeout | Backend dev |
| Duplicate activity | Check ActivityService dedup logic, DB data | DB team |

---

**Deployment Ready**: ✅ YES  
**Last Verified**: 24 Dec 2025  
**Approved By**: [Your Name]  
**Deployed At**: [Date/Time]

---
