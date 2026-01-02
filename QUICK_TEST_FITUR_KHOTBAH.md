# 🧪 QUICK TEST GUIDE - FITUR KHOTBAH SIMPLIFIKASI

## Apa yang Berubah?

| Aspek | Sebelum | Sekarang |
|-------|---------|---------|
| Progress Bar | ✅ Ada, realtime | ❌ DIHAPUS |
| Polling/Auto-refresh | ✅ Ada, 10 detik | ❌ DIHAPUS |
| Durasi Display | Format MM:SS | "X menit (berdasarkan audio)" |
| Estimasi Display | Generic label | "Estimasi Durasi Membaca: ± X menit membaca" |
| Estimasi Input | Create page | **Edit page** (BARU) |
| Processing Card | Complex dengan progress | Simple message saja |

---

## 📋 MINIMAL TEST CHECKLIST

### ✅ Test 1: Create Khotbah (5 min)
```
STEPS:
1. Go: Admin > Khotbah > Create
2. Fill: Judul, Pengkhotbah, Tanggal
3. Upload: Audio file
4. Submit form

EXPECTED:
- Form accept file upload
- No "Estimasi" field di create form ✓ (It's on edit page)
- Redirect ke show page
```

### ✅ Test 2: Check Auto-Detect Durasi (2 min)
```
STEPS:
1. In show page, check "Durasi Audio" section
2. Wait ~30 seconds for processing

EXPECTED:
- Show: "X menit (berdasarkan audio)" format
- X = detected minutes from audio file
- No progress bar on screen ✓
- No "Auto-refresh..." message ✓
```

### ✅ Test 3: Edit & Set Estimasi (3 min)
```
STEPS:
1. Click: Edit button on show page
2. Scroll: Find "Estimasi Durasi Membaca" field
3. Input: Any number 1-1440 (e.g., "7")
4. Save: Click Simpan button

EXPECTED:
- Field appears below "Durasi Khotbah" ✓
- Helper text: "Berapa lama estimasi waktu..."
- Can input numbers only
- Saves successfully
```

### ✅ Test 4: Verify Display (2 min)
```
STEPS:
1. Go back to show page (after edit)
2. Check both sections:
   - Durasi Audio
   - Estimasi Durasi Membaca

EXPECTED:
- Durasi: "28 menit (berdasarkan audio)" [clock icon]
- Estimasi: "± 7 menit membaca" [book icon]
- NO progress bar ✓
- NO progress percentage ✓
- NO "Auto-refresh in 5s..." ✓
```

### ✅ Test 5: Processing Card (No Polling) (2 min)
```
STEPS:
1. Create NEW khotbah with audio
2. Go to show page immediately (before processing done)
3. Check processing card area

EXPECTED:
- Card shows: "Memproses Audio Khotbah"
- Message: "Sistem sedang memproses audio..."
- NO progress bar ✓
- NO progress percentage ✓
- NO auto-refresh timer ✓
```

---

## 🔍 WHAT TO LOOK FOR (Visual Checklist)

### ON SHOW PAGE - Durasi Section
```
✅ Shows: "Durasi Audio" label
✅ Shows: Clock icon (bi-clock)
✅ Shows: "X menit (berdasarkan audio)" text
❌ Does NOT show: MM:SS format
❌ Does NOT show: Progress bar
```

### ON SHOW PAGE - Estimasi Section
```
✅ Shows: "Estimasi Durasi Membaca" label
✅ Shows: Book icon (bi-book)
✅ Shows: "± X menit membaca" text
❌ Does NOT show: Lightbulb icon
❌ Does NOT show: "Belum diisi" if admin filled it
```

### ON SHOW PAGE - Processing Card
```
✅ Shows: "Memproses Audio Khotbah" title
✅ Shows: Hourglass icon (bi-hourglass-split)
✅ Shows: "Sistem sedang memproses..." message
❌ Does NOT show: Progress bar
❌ Does NOT show: Percentage number
❌ Does NOT show: Status text like "Speech-to-text..."
```

### ON EDIT PAGE - Form Fields
```
✅ Shows: Durasi field (number input)
✅ Shows: Estimasi field (number input) ← NEW
✅ Estimasi has: min=1, max=1440
✅ Estimasi has: helper text
❌ Does NOT show: Estimasi on CREATE form
```

---

## 🐛 IF YOU FIND ISSUES

| Issue | What to Check |
|-------|---------------|
| Progress bar still visible | Check `show.blade.php` lines 40-75, 595-660, 1290-1405 |
| Polling still happening | Check browser DevTools > Network, should see NO `/processing-status` calls |
| Estimasi field not on edit | Check `edit.blade.php` lines 95-115 |
| Estimasi not saving | Check controller `update()` method, line 685 |
| Old estimate showing | Clear browser cache, refresh page |

---

## 💡 KEY DIFFERENCES

### Before vs After

**BEFORE: Complex Progress Tracking**
```
Show page:
├── Processing Info Card
│   ├── Progress Bar [####--] 45%
│   ├── Status: "Speech-to-text sedang berjalan..."
│   └── Auto-refresh every 10 seconds
└── JavaScript polling in background
```

**AFTER: Simple Information Display**
```
Show page:
├── Processing Info Card
│   └── "Sistem sedang memproses audio..."
├── Durasi Audio: "28 menit (berdasarkan audio)" [no changes]
├── Estimasi Durasi Membaca: "± 7 menit membaca"
└── No polling, no auto-refresh
```

---

## ✅ FINAL SIGN-OFF

All changes complete. Ready to test in browser.

**Files Modified:** 3
- `show.blade.php` - 4 replacements
- `edit.blade.php` - 1 addition  
- `AdminKhotbahController.php` - 1 fix

**Lines Changed:** ~80 net reduction (removed polling, added estimasi field)

**Zero Breaking Changes** - Existing data preserved, just UI simplified.

---

**Time to Test:** ~15 minutes for full QA
