# AYAT REFERENSI - VISUAL GUIDE

## 🎯 USER INTERFACE

### ADMIN SIDE: `/admin/khotbah/{id}/edit`

```
┌──────────────────────────────────────────────────────────────┐
│ AYAT REFERENSI                                               │
├──────────────────────────────────────────────────────────────┤
│                                                               │
│ Tambahkan ayat dengan cara: 1) Pilih Kitab 2) Pilih Pasal   │
│ 3) Pilih Ayat Mulai & Ayat Selesai 4) Preview 5) Tambah     │
│                                                               │
│ ┌─────────────────────────────────────────────────────────┐  │
│ │ Kitab          Pasal        Ayat Mulai    Ayat Selesai   │  │
│ │ ┌──────────┐  ┌──────────┐ ┌──────────┐  ┌────────────┐ │  │
│ │ │ -- Pilih │  │ -- Pilih │ │ -- Pilih │  │ -- Opsional│ │  │
│ │ │ Matius ✓ │ │ 1        │ │ 1-25     │  │ 1-25       │ │  │
│ │ │ Markus   │ │ 2 ✓      │ │ 15 ✓     │  │ 17 ✓       │ │  │
│ │ │ Lukas    │ │ 3        │ │ 16       │  │ 18         │ │  │
│ │ │ Yohanes  │ │ ...      │ │ 17       │  │ ...        │ │  │
│ │ └──────────┘  └──────────┘ └──────────┘  └────────────┘ │  │
│ │                                 [🔍 Preview]             │  │
│ └─────────────────────────────────────────────────────────┘  │
│                                                               │
│ ┌─────────────────────────────────────────────────────────┐  │
│ │ Teks Firman:                                            │  │
│ │ [15–17]                                                 │  │
│ │                                                          │  │
│ │ [15] Janganlah kamu membenci saudara-saudaramu...      │  │
│ │                                                          │  │
│ │ [16] Dari sini kami mengerti kasih Allah...            │  │
│ │                                                          │  │
│ │ [17] Jika ada orang yang berkata: Aku mengasihi...     │  │
│ │                              [✓ Tambah Ayat]           │  │
│ └─────────────────────────────────────────────────────────┘  │
│                                                               │
│ Ayat yang sudah ditambahkan:                                 │
│ ┌────────────────┐      ┌────────────────┐                  │
│ │ Mat 1:1–5   [x]│      │ Mrk 1:1–3   [x]│                 │
│ └────────────────┘      └────────────────┘                  │
│ ┌────────────────┐                                           │
│ │ Luk 4:16–21 [x]│                                          │
│ └────────────────┘                                           │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

### GEMBALA SIDE: `/gembala/khotbah/{id}`

```
Same as ADMIN (identical layout & functionality)
```

---

## 📊 INTERACTION FLOW

### 1️⃣ INITIAL STATE
```
[Kitab dropdown - enabled]      [Pasal dropdown - DISABLED (gray)]
[Ayat Mulai - DISABLED (gray)]  [Ayat Selesai - DISABLED (gray)]
[Preview button - enabled]      [Yellow box - hidden]
[Add/Delete buttons - hidden]
[List - "Belum ada ayat ditambahkan"]
```

### 2️⃣ KITAB SELECTED
```
[Kitab dropdown ✓] → Trigger API: /api/alkitab/pasal?kitab=Mat

[Pasal dropdown - NOW ENABLED, populated with 1-28]
[Ayat Mulai - still DISABLED]
[Ayat Selesai - still DISABLED]
```

### 3️⃣ PASAL SELECTED
```
[Pasal dropdown ✓] → Trigger API: /api/alkitab/ayat?kitab=Mat&pasal=2

[Ayat Mulai - NOW ENABLED, populated with 1-25]
[Ayat Selesai - NOW ENABLED, populated with 1-25]
[Preview button - still enabled]
```

### 4️⃣ AYAT SELECTED + PREVIEW
```
[User selects Ayat Mulai=15, Ayat Selesai=17]
[User clicks Preview] → Trigger API: /api/alkitab/firman?...

[Yellow box APPEARS with firman text]
[Tambah Ayat button - NOW ENABLED]
```

### 5️⃣ TAMBAH AYAT CLICKED
```
[User clicks "Tambah Ayat"] → POST /khotbah/{id}/ayat-range

[Badge appears in list: "Mat 2:15–17 [x]"]
[Alert: "Berhasil menambah 3 ayat"]
[Form RESETS to step 1]
[Yellow box DISAPPEARS]
[Preview button - still enabled (ready for next)]
```

### 6️⃣ HAPUS AYAT CLICKED
```
[User clicks [x] on badge] → DELETE /khotbah/{id}/ayat

[Badge DISAPPEARS immediately (no reload)]
[Other badges remain]
```

### 7️⃣ SAVE CHANGES
```
[User clicks "Simpan Perubahan" (Admin)]
[User clicks "Validasi & Kirim" (Gembala)]

[All added ayats → database: ayat_referensi_khotbahs]
[Form submits normally]
[Page redirects or shows success]
```

---

## 🔄 STATE MACHINE

```
┌─────────────────────────────────────────────────────────────────┐
│                     AYAT REFERENSI FORM STATE MACHINE            │
└─────────────────────────────────────────────────────────────────┘

START
  │
  ├─→ KITAB_UNSELECTED
  │     ├─ Pasal: disabled, empty
  │     ├─ Ayat Mulai: disabled, empty
  │     ├─ Ayat Selesai: disabled, empty
  │     └─ Preview: enabled
  │
  ├─ User selects Kitab
  │     │
  │     └─→ KITAB_SELECTED
  │         ├─ Trigger: fetch /api/alkitab/pasal?kitab=...
  │         ├─ Pasal: enabled, populated with [1, 2, 3, ...]
  │         ├─ Ayat Mulai: disabled, empty
  │         ├─ Ayat Selesai: disabled, empty
  │         └─ Preview: enabled
  │
  │         ├─ User selects Pasal
  │         │     │
  │         │     └─→ PASAL_SELECTED
  │         │         ├─ Trigger: fetch /api/alkitab/ayat?kitab=...&pasal=...
  │         │         ├─ Ayat Mulai: enabled, populated with [1, 2, 3, ...]
  │         │         ├─ Ayat Selesai: enabled, populated with [1, 2, 3, ...]
  │         │         └─ Preview: enabled
  │         │
  │         │         ├─ User selects Ayat Mulai & Selesai
  │         │         │     │
  │         │         │     └─→ AYAT_SELECTED
  │         │         │         └─ Preview: enabled (ready to click)
  │         │         │
  │         │         ├─ User clicks Preview
  │         │         │     │
  │         │         │     ├─ Trigger: fetch /api/alkitab/firman?...
  │         │         │     │
  │         │         │     └─→ PREVIEW_SHOWN
  │         │         │         ├─ Yellow box: shows firman text
  │         │         │         ├─ Tambah Ayat: enabled
  │         │         │         │
  │         │         │         ├─ User clicks "Tambah Ayat"
  │         │         │         │     │
  │         │         │         │     ├─ Trigger: POST /khotbah/{id}/ayat-range
  │         │         │         │     │
  │         │         │         │     ├─ Check: Duplicate?
  │         │         │         │     │  YES → Alert, stop
  │         │         │         │     │  NO  → Continue
  │         │         │         │     │
  │         │         │         │     ├─ Response: success?
  │         │         │         │     │  YES → Continue
  │         │         │         │     │  NO  → Alert error, stop
  │         │         │         │     │
  │         │         │         │     └─→ AYAT_ADDED
  │         │         │         │         ├─ Badge added to list
  │         │         │         │         ├─ Form resets (KITAB_UNSELECTED)
  │         │         │         │         ├─ Yellow box hidden
  │         │         │         │         ├─ Alert: "Berhasil menambah X ayat"
  │         │         │         │         └─ Ready for next ayat (loop back)
  │         │         │         │
  │         │         │         ├─ User clicks [x] on badge
  │         │         │         │     │
  │         │         │         │     ├─ Trigger: DELETE /khotbah/{id}/ayat
  │         │         │         │     │
  │         │         │         │     └─→ AYAT_DELETED
  │         │         │         │         ├─ Badge removed
  │         │         │         │         ├─ List refreshed
  │         │         │         │         └─ Ready to add more or submit
  │         │         │
  │         │         ├─ User clicks "Simpan/Validasi"
  │         │         │     │
  │         │         │     └─→ FORM_SUBMITTED
  │         │         │         ├─ All ayats saved
  │         │         │         └─ Redirect or success
  │
  └─ END
```

---

## 🔀 API CALL SEQUENCE

```
USER ACTION                          API ENDPOINT                 RESPONSE
─────────────────────────────────────────────────────────────────────────────

Select Kitab "Mat"        →    GET /api/alkitab/pasal?kitab=Mat
                                                      ↓
                                                  [1,2,3,...,28]
                                                      ↓
                          (Populate Pasal dropdown)


Select Pasal "2"          →    GET /api/alkitab/ayat?kitab=Mat&pasal=2
                                                      ↓
                                                  [1,2,3,...,25]
                                                      ↓
                          (Populate Ayat dropdowns)


Click Preview             →    GET /api/alkitab/firman?...
                                                      ↓
                              {firman: "...", range: "15–17"}
                                                      ↓
                          (Show yellow box)


Click "Tambah Ayat"       →    POST /khotbah/{id}/ayat-range
                            Body: {kitab, pasal, ayat_mulai, ayat_selesai}
                                                      ↓
                              {success: true, count: 3, message: "..."}
                                                      ↓
                          (Add badge, reset form)


Click [x] on badge        →    DELETE /khotbah/{id}/ayat
                            Body: {kitab, pasal, ayat}
                                                      ↓
                              {success: true, message: "Ayat berhasil dihapus"}
                                                      ↓
                          (Remove badge)


Load page / Refresh       →    GET /khotbah/{id}/ayat-list
                                                      ↓
                              {success: true, data: {...}}
                                                      ↓
                          (Populate existing list)
```

---

## 📱 RESPONSIVE DESIGN

### Desktop (≥768px):
```
┌──────────────────────────────────────────────────────────┐
│ Kitab [dropdown]  Pasal [dropdown]  Mulai [dropdown]  S... │
└──────────────────────────────────────────────────────────┘
```

### Tablet (576-767px):
```
┌────────────────────────────────────┐
│ Kitab [dropdown]   Pasal [dropdown] │
│ Mulai [dropdown]   Selesai [dr..]  │
│ [Preview Button]                   │
└────────────────────────────────────┘
```

### Mobile (<576px):
```
┌──────────────────────────────────┐
│ Kitab                            │
│ [dropdown]                       │
│                                  │
│ Pasal                            │
│ [dropdown]                       │
│                                  │
│ Ayat Mulai                       │
│ [dropdown]                       │
│                                  │
│ Ayat Selesai                     │
│ [dropdown]                       │
│                                  │
│ [Full Width Preview Button]      │
└──────────────────────────────────┘
```

---

## 🎨 COLOR SCHEME

```
Normal State:
├─ Dropdown enabled: White bg, black text, blue border
├─ Dropdown disabled: Light gray bg, gray text
├─ Button normal: White/Gray bg
├─ Button enabled: Green (Tambah), Blue (Preview)
└─ Button disabled: Light gray, no click

Preview Box:
├─ Background: #FFF3CD (Light yellow)
├─ Border: #FFC107 (Gold)
├─ Text label: #856404 (Dark brown)
└─ Content bg: White

List Display:
├─ Badge: Light blue (#0DCAF0)
├─ Badge text: Dark text
├─ Delete button: Red outline (#DC3545)
├─ Text when empty: Light gray (#6C757D)
└─ Gap between badges: 8px
```

---

## ⌨️ KEYBOARD NAVIGATION

```
Tab key:
  1. Kitab dropdown
  2. Pasal dropdown (if enabled)
  3. Ayat Mulai (if enabled)
  4. Ayat Selesai (if enabled)
  5. Preview button
  6. Tambah Ayat button (if visible)
  7. First badge delete button
  ...

Enter key:
  - On dropdown: Open options
  - On button: Click button
  - On option: Select option

Escape key:
  - Close open dropdown
  - Close preview (optional)

Arrow keys:
  - Navigate dropdown options
```

---

## 🐛 ERROR HANDLING

```
Error Type                  UI Response
─────────────────────────────────────────────────────────
Missing Kitab             → Alert: "Harap lengkapi: Kitab..."
Missing Pasal             → Alert: "Harap lengkapi: Kitab..."
Missing Ayat Mulai        → Alert: "Harap lengkapi: Kitab..."
Selesai < Mulai           → Alert: "Ayat Selesai harus >= Ayat Mulai"
Ayat not found in DB      → Alert: "Ayat tidak ditemukan..."
Duplicate ayat            → Alert: "Ayat ini sudah ditambahkan"
API error                 → Alert: "Gagal load. Periksa konsol"
Add/Delete failed         → Alert: "Gagal [aksi]. Periksa konsol"
Network error             → Alert: "Gagal [aksi]. Periksa konsol"
```

---

## 📊 PERFORMANCE

```
Timeline:
- Page load: ~500ms (with existing ayats list load)
- Kitab select → Pasal fetch: ~200ms (API call)
- Pasal select → Ayat fetch: ~200ms (API call)
- Click Preview → Firman fetch: ~300ms (API call)
- Click Tambah → Insert: ~500ms (API call + DB insert)
- Click Delete → Remove: ~300ms (API call + DB delete)
- Total for full workflow: ~2-3 seconds

Caching:
- None (fresh data every time)
- Could add localStorage for recent kitabs/pasals
```

---

## ✅ VALIDATION RULES

```
Field              Rule                          Message
────────────────────────────────────────────────────────────
Kitab              Required, not empty           "Harap pilih Kitab"
Pasal              Required, numeric, > 0       "Pasal tidak valid"
Ayat Mulai         Required, numeric, > 0       "Ayat tidak valid"
Ayat Selesai       Optional, numeric, >= Mulai  "Ayat tidak valid"
Duplicate          Check vs existing            "Sudah ditambahkan"
DB Record exists   Query database                "Ayat tidak ditemukan"
```

---

## 🎯 SUCCESS CRITERIA

```
✓ Form appears on page load
✓ Kitab dropdown has options
✓ Pasal dropdown enables after Kitab select
✓ Ayat dropdowns enable after Pasal select
✓ Preview shows correct range label (15–17 or 15)
✓ Preview shows multiple verses separated by \n\n
✓ Tambah button adds to list
✓ Badge shows correct format (Mat 2:15–17)
✓ Delete button removes badge
✓ Form resets after add
✓ Refresh page shows persistent data
✓ No duplicate entries allowed
✓ Admin & Gembala have identical UI
```

---

**Visual Guide Complete! 🎨**
