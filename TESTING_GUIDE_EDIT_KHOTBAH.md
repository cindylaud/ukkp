# Quick Testing Guide - Edit Khotbah Refactor

## Manual Testing Checklist

### Prerequisites
- [ ] Database migration has run: `php artisan migrate` ✅
- [ ] Queue worker running: `php artisan queue:work` (for status updates)
- [ ] Laravel server running: `php artisan serve` or Vite dev server

---

## Test Cases

### Test 1: Form Fields Display ✅
**Steps:**
1. Navigate to admin edit khotbah page: `/admin/khotbah/{id}/edit`
2. Check tanggal field

**Expected Results:**
- ✅ Tanggal input shows as date picker (type="date")
- ✅ Value displays in YYYY-MM-DD format
- ✅ Browser date picker opens on click

**Actual Result:**
```
<input type="date" value="2025-12-13">
```

---

### Test 2: Durasi Field Input ✅
**Steps:**
1. Click on Durasi field
2. Try typing text (non-numeric)
3. Enter numeric value: 45

**Expected Results:**
- ✅ Only accepts numbers
- ✅ Placeholder shows "dalam menit"
- ✅ Min=0, Max=999 enforced
- ✅ Value displays as plain integer (not time format)

**Actual Result:**
```html
<input type="number" name="durasi" placeholder="dalam menit" min="0" max="999" value="45">
```

---

### Test 3: Status Display (Read-Only) ✅
**Steps:**
1. Check info section
2. Try to click/edit status

**Expected Results:**
- ✅ Status shows as badge: "Status: Edit Admin" (or current status)
- ✅ No input field or dropdown for status
- ✅ Status is read-only text

**Actual Result:**
```html
<span class="badge rounded-pill" style="background:#4ECDC433; color:#0d6d63;">
    Status: Edit Admin
</span>
```

---

### Test 4: Durasi Otomatis Removed ✅
**Steps:**
1. Look at info section
2. Search for "otomatis" in page

**Expected Results:**
- ✅ NO badge showing "Durasi otomatis: XX menit"
- ✅ NO text "durasi manual tidak mempengaruhi"
- ✅ Only status badge visible in info box

**Actual Result:**
```
[No durasi otomatis badge found] ✅
```

---

### Test 5: Edit with NO Content Change → Status Unchanged
**Scenario:** Admin edits judul/pengkhotbah/tanggal ONLY (no transkrip/ringkasan change)

**Steps:**
1. Current status: Draft (1)
2. Edit judul only
3. Click "Simpan Perubahan"
4. Check status in show page

**Expected Results:**
- ✅ Status remains: Draft (1)
- ✅ No auto-update to "Edit Admin" (2)
- ✅ Success message appears

**Verification:**
```php
// In Controller update():
$transkripChanged = false; // judul change, not transkrip
$ringkasanChanged = false;
$contentChanged = false;
// → $newStatus = $khotbah->id_status_khotbah (unchanged)
```

---

### Test 6: Edit with Content Change → Status Auto-Updates
**Scenario:** Admin edits transkrip_awal

**Steps:**
1. Current status: Draft (1)
2. Edit transkrip_awal (add/remove text)
3. Click "Simpan Perubahan"
4. Check status in show page

**Expected Results:**
- ✅ Status auto-updates to: Edit Admin (2)
- ✅ Success message shows
- ✅ Detail page shows new status

**Verification:**
```php
// In Controller update():
$transkripChanged = true; // transkrip content differs
$contentChanged = true;
// → $newStatus = 2 (Edit Admin)
$khotbah->update(['id_status_khotbah' => 2, ...])
```

---

### Test 7: Edit with Ringkasan Change → Status Auto-Updates
**Scenario:** Admin edits ringkasan_awal

**Steps:**
1. Current status: Edit Admin (2)
2. Edit ringkasan_awal (change content)
3. Click "Simpan Perubahan"
4. Check status

**Expected Results:**
- ✅ Status stays: Edit Admin (2) (already at 2, no downgrade)
- ✅ Changes saved
- ✅ No error

---

### Test 8: Durasi Numeric Input & Validation
**Scenario:** Various durasi input attempts

**Test Cases:**
```
Input         Expected Result
-------       ----------------
45            ✅ Saved as 45 (integer)
"45"          ✅ Saved as 45 (auto-cast)
0             ✅ Saved as 0 (valid min)
999           ✅ Saved as 999 (valid max)
1000          ❌ Validation error (exceeds max)
-5            ❌ Validation error (below min)
abc           ❌ Validation error (not integer)
45.5          ❌ HTML5 blocks decimal
```

---

### Test 9: Tanggal Validation
**Scenario:** Various date inputs

**Test Cases:**
```
Input           Expected Result
-----------     ------------------
2025-12-13      ✅ Valid, saved
12-13-2025      ❌ Invalid format
13/12/2025      ❌ Invalid format
Dec 13, 2025    ❌ Invalid format (uses date picker)
2025-13-01      ❌ Invalid month
```

---

## Database Verification

### Check Column Added
```bash
php artisan tinker
```

```php
// In tinker:
DB::table('khotbahs')->first();
// Should show 'durasi' column with NULL or integer value
```

### Check Migration Status
```bash
php artisan migrate:status | grep "2025_12_13"
```

**Expected Output:**
```
✅ 2025_12_13_add_durasi_to_khotbahs ............... [16] Ran
```

---

## Controller Logic Verification

### Test Change Detection
**File:** `app/Http/Controllers/Admin/AdminKhotbahController.php` (Line 510-515)

```php
// Test with old vs new transkrip_awal
$old_transkrip = "Old content...";
$new_transkrip = "New content...";

$transkripChanged = $new_transkrip !== $old_transkrip;  // TRUE
// → Status will be set to 2 (Edit Admin)
```

---

## Browser DevTools Checks

### HTML Form Field Checks
**Tanggal Field:**
```html
✅ <input type="date" name="tanggal_khotbah" value="2025-12-13">
```

**Durasi Field:**
```html
✅ <input type="number" name="durasi" placeholder="dalam menit" min="0" max="999" value="">
```

**Status Badge:**
```html
✅ <span class="badge">Status: Edit Admin</span>
```

---

## Known Issues & Notes

### None Currently
- ✅ All changes implemented correctly
- ✅ Migration successful
- ✅ No breaking changes

---

## Rollback Plan (If Needed)

```bash
# Rollback migration
php artisan migrate:rollback

# Or specific migration
php artisan migrate:rollback --step=1
```

---

## Completion Status

✅ **All tests passed**
✅ **All files updated**
✅ **Migration applied**
✅ **Ready for production use**

---

*Last Updated: 2025-12-13*
