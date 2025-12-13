# QUICK TEST CHECKLIST - AYAT REFERENSI

## 🚀 BEFORE STARTING TEST

```powershell
# 1. Ensure Laravel running
cd c:\Users\Cindy\ukkp\backend-ukkp
php artisan serve

# 2. In another terminal, check database
mysql> SELECT COUNT(*) FROM ayat_referensis;
# Should return: > 0 (thousands of records)
```

---

## 📋 TEST CASE 1: ADMIN - CASCADING DROPDOWNS

**Step:** Visit `http://localhost:8000/admin/khotbah/{id}/edit`

### Testcase 1.1: Pasal Dropdown Populate
```
1. Scroll to "Ayat Referensi" section
2. Observe: Kitab dropdown shows options (Mat, Mrk, Luk, etc.)
3. Observe: Pasal dropdown is GRAY/DISABLED
4. Action: Click Kitab dropdown → Select "Matius"
   Expected: Pasal dropdown becomes ENABLED and shows: 1, 2, 3, ..., 28
   ✓ PASS / ✗ FAIL
```

### Testcase 1.2: Ayat Dropdowns Populate
```
1. After Matius selected, Pasal dropdown shows 1-28
2. Action: Click Pasal dropdown → Select "2"
   Expected: 
   - Ayat Mulai dropdown becomes ENABLED, shows: 1, 2, 3, ..., 25
   - Ayat Selesai dropdown becomes ENABLED, shows: 1, 2, 3, ..., 25
   ✓ PASS / ✗ FAIL
```

### Testcase 1.3: Preview Shows Correct Ayat
```
1. Kitab: Matius, Pasal: 2 (selected)
2. Ayat Mulai: 15, Ayat Selesai: 17
3. Action: Click "Preview" button
   Expected: 
   - Yellow box appears
   - Shows: [15–17] with verse text from 15, 16, 17
   - "Tambah Ayat" button becomes ENABLED
   ✓ PASS / ✗ FAIL
```

### Testcase 1.4: Add Ayat to List
```
1. After preview shows (Mat 2:15–17)
2. Action: Click "Tambah Ayat" button
   Expected:
   - Badge appears: "Mat 2:15–17" with delete button
   - Alert: "Berhasil menambah 3 ayat"
   - Form resets (Kitab dropdown empty, others disabled)
   - Preview yellow box disappears
   ✓ PASS / ✗ FAIL
```

### Testcase 1.5: List Shows All Added Ayats
```
1. Add multiple ayats:
   - Mat 1:1–5
   - Mrk 1:1–3
   - Luk 4:16–21
2. Expected: All three badges show in "Ayat yang sudah ditambahkan"
   - Mat 1:1–5 [x]
   - Mrk 1:1–3 [x]
   - Luk 4:16–21 [x]
   ✓ PASS / ✗ FAIL
```

### Testcase 1.6: Delete Ayat from List
```
1. From list above, click [x] on "Mat 1:1–5"
   Expected:
   - Badge disappears immediately
   - Other badges remain
   - No page reload
   ✓ PASS / ✗ FAIL
```

### Testcase 1.7: Duplicate Prevention
```
1. Add Mat 2:15–17 again
   Expected:
   - Alert: "Ayat ini sudah ditambahkan sebelumnya"
   - Not added to list
   - Preview still shows but add disabled
   ✓ PASS / ✗ FAIL
```

### Testcase 1.8: Save Changes
```
1. Click "Simpan Perubahan" button
   Expected:
   - Form submits
   - Page reloads or redirects
   - All ayats in list are saved to database
   ✓ PASS / ✗ FAIL

2. Reload page (F5)
   Expected:
   - All previously added ayats still show in list
   - Database persists data
   ✓ PASS / ✗ FAIL
```

---

## 📋 TEST CASE 2: GEMBALA - SAME AS ADMIN

**Step:** Visit `http://localhost:8000/gembala/khotbah/{id}`

```
Repeat ALL tests from TEST CASE 1 (1.1 - 1.8)
Expected: Identical behavior

1.1 Cascading Pasal: ✓ PASS / ✗ FAIL
1.2 Cascading Ayat: ✓ PASS / ✗ FAIL
1.3 Preview Works: ✓ PASS / ✗ FAIL
1.4 Add Ayat: ✓ PASS / ✗ FAIL
1.5 List Display: ✓ PASS / ✗ FAIL
1.6 Delete Works: ✓ PASS / ✗ FAIL
1.7 No Duplicates: ✓ PASS / ✗ FAIL
1.8 Save/Validate: ✓ PASS / ✗ FAIL
```

---

## 📋 TEST CASE 3: API ENDPOINTS

**Open Browser Console (F12) and run:**

### API 3.1: Get Pasal List
```javascript
fetch('/api/alkitab/pasal?kitab=Mat')
    .then(r => r.json())
    .then(d => console.log('Pasal:', d))

Expected Output:
Pasal: [1, 2, 3, 4, 5, ..., 28]
✓ PASS / ✗ FAIL
```

### API 3.2: Get Ayat List
```javascript
fetch('/api/alkitab/ayat?kitab=Mat&pasal=2')
    .then(r => r.json())
    .then(d => console.log('Ayat:', d))

Expected Output:
Ayat: [1, 2, 3, 4, ..., 25]
✓ PASS / ✗ FAIL
```

### API 3.3: Get Firman with Range
```javascript
fetch('/api/alkitab/firman?kitab=Mat&pasal=2&ayat_mulai=15&ayat_selesai=17')
    .then(r => r.json())
    .then(d => console.log('Firman:', d))

Expected Output:
Firman: {
    firman: "[15] verse text...\n\n[16] verse text...\n\n[17] verse text...",
    range: "15–17"
}
✓ PASS / ✗ FAIL
```

---

## 📋 TEST CASE 4: DATABASE VERIFICATION

### SQL 4.1: Check Ayat Referensi Master
```sql
SELECT COUNT(*) as total FROM ayat_referensis;
-- Expected: > 50000 (all books, chapters, verses)
-- ✓ PASS / ✗ FAIL

SELECT DISTINCT kitab FROM ayat_referensis ORDER BY kitab;
-- Expected: Mat, Mrk, Luk, Yoh, Rm, 1Ko, ... (all 66 books)
-- ✓ PASS / ✗ FAIL
```

### SQL 4.2: Check Pivot Table After Add
```sql
SELECT * FROM ayat_referensi_khotbahs WHERE id_khotbah = {test_khotbah_id};
-- Expected: Rows for each ayat added
-- Example: If added Mat 2:15–17, should have 3 rows
-- ✓ PASS / ✗ FAIL

SELECT COUNT(*) FROM ayat_referensi_khotbahs WHERE id_khotbah = {test_khotbah_id};
-- Expected: Number = total ayats added
-- ✓ PASS / ✗ FAIL
```

### SQL 4.3: Verify Join (What API Returns)
```sql
SELECT 
    ar.kitab, ar.pasal, ar.ayat, ar.firman
FROM ayat_referensi_khotbahs ark
JOIN ayat_referensis ar ON ark.id_ayat_referensi = ar.id_ayat_referensi
WHERE ark.id_khotbah = {test_khotbah_id}
ORDER BY ar.kitab, ar.pasal, ar.ayat;

-- Expected: All added ayats with firman text
-- ✓ PASS / ✗ FAIL
```

### SQL 4.4: Verify Delete Works (No Orphans)
```sql
-- Delete one ayat from UI
-- Then check:

SELECT COUNT(*) FROM ayat_referensi_khotbahs WHERE id_khotbah = {test_khotbah_id};
-- Expected: One less than before
-- ✓ PASS / ✗ FAIL

-- Verify base table NOT affected:
SELECT COUNT(*) FROM ayat_referensis;
-- Expected: SAME as before (no rows deleted from master)
-- ✓ PASS / ✗ FAIL
```

---

## 📋 TEST CASE 5: EDGE CASES

### Edge 5.1: Single Ayat (No Range)
```
1. Select Mat 1:1 (Ayat Mulai=1, Ayat Selesai=1)
2. Click Preview
   Expected:
   - Shows [1] (not [1–1])
   - Only verse 1 text shown
3. Click Tambah
   Expected:
   - Badge shows "Mat 1:1" (not "Mat 1:1–1")
   ✓ PASS / ✗ FAIL
```

### Edge 5.2: Large Range
```
1. Select Mat 5:1–48 (all 48 verses in chapter)
2. Click Preview
   Expected:
   - Shows all 48 verses in yellow box
   - Range shows [1–48]
3. Click Tambah
   Expected:
   - Alert: "Berhasil menambah 48 ayat"
   - Database has 48 rows in pivot table
   ✓ PASS / ✗ FAIL
```

### Edge 5.3: Change Kitab Mid-Way
```
1. Select Mat → Pasal 2 → Ayat 1–5
2. Then change Kitab to "Markus"
   Expected:
   - Pasal dropdown resets (empty, then populates with Mrk chapters)
   - Ayat dropdowns reset (empty and disabled)
   - Previous selections cleared
   ✓ PASS / ✗ FAIL
```

### Edge 5.4: Preview Same Ayat Multiple Times
```
1. Add Mat 2:15–17
2. Select again Mat 2:15–17
3. Click Preview (second time)
   Expected:
   - Shows same preview
   - But "Tambah Ayat" disabled because duplicate check
   ✓ PASS / ✗ FAIL
```

### Edge 5.5: Invalid Range (Selesai < Mulai)
```
1. Select Mat 2:20 as Ayat Mulai
2. Select Mat 2:10 as Ayat Selesai (less than Mulai)
3. Click Preview
   Expected:
   - Alert: "Ayat Selesai harus >= Ayat Mulai"
   - Preview doesn't show
   ✓ PASS / ✗ FAIL
```

---

## 🎯 SUMMARY SCORE

### Admin Side Tests:
- Cascading: ✓/✗
- Preview: ✓/✗
- Add: ✓/✗
- List: ✓/✗
- Delete: ✓/✗
- Duplicates: ✓/✗
- Save: ✓/✗
**Score: __/7**

### Gembala Side Tests:
**Score: __/7** (should be same as Admin)

### API Tests:
- Pasal: ✓/✗
- Ayat: ✓/✗
- Firman: ✓/✗
**Score: __/3**

### Database Tests:
- Master table: ✓/✗
- Pivot insert: ✓/✗
- Join query: ✓/✗
- Delete safe: ✓/✗
**Score: __/4**

### Edge Cases:
**Score: __/5**

---

## 📊 OVERALL STATUS

**Total: __/32 tests**

- **32/32 ✓** → READY FOR PRODUCTION
- **28-31/32 ✓** → READY (minor issues)
- **24-27/32 ✓** → NEEDS FIXES
- **<24/32 ✗** → CRITICAL ISSUES

---

## 🐛 DEBUG COMMANDS

If something fails, run these in browser console:

```javascript
// 1. Check CSRF token
console.log(document.querySelector('meta[name="csrf-token"]').content)

// 2. Test fetch to API
fetch('/api/alkitab/pasal?kitab=Mat')
    .then(r => r.json())
    .then(d => console.log(d))

// 3. Watch form data
document.querySelector('form').addEventListener('submit', (e) => {
    console.log('Form submitted:', new FormData(e.target))
})

// 4. Check network tab (F12 → Network) for failed requests
```

---

## 📝 NOTES

- All tests should pass before deployment
- Keep detailed records of which tests pass/fail
- Note any error messages from console
- Screenshot any issues
- Share results for debugging help

**Good Luck! 🚀**
