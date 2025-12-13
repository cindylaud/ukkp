# FITUR AYAT REFERENSI - IMPLEMENTASI LENGKAP
## Admin & Gembala Edition

Status: ✅ **SIAP TESTING**

---

## 📋 RINGKASAN FITUR

### Apa yang Ada:
Fitur **Ayat Referensi** untuk Admin dan Gembala dengan:
- ✅ Cascading dropdown selects (Kitab → Pasal → Ayat Mulai/Selesai)
- ✅ Preview otomatis sebelum menambah
- ✅ Tambah ayat dengan AJAX (real-time)
- ✅ Hapus ayat dengan AJAX (real-time)
- ✅ Cegah duplikasi
- ✅ Daftar ayat yang sudah ditambahkan
- ✅ Konsisten antara Admin & Gembala

### User Journey:
```
Admin/Gembala buka edit khotbah
         ↓
[Ayat Referensi section]
         ↓
1. Pilih Kitab dari dropdown
2. Pasal dropdown langsung populate
3. Pilih Pasal
4. Ayat Mulai & Selesai dropdown populate
5. Pilih range ayat
6. Klik "Preview" → Teks firman muncul di yellow box
7. Klik "Tambah Ayat" → Masuk ke daftar
8. Repeat atau lanjut halaman
9. Klik "Simpan/Validasi" → Semua ayat tersimpan
```

---

## 🔧 IMPLEMENTASI TEKNIS

### Database Tables:

#### 1. `ayat_referensis`
```sql
- id_ayat_referensi (PK)
- kitab (VARCHAR) → Singkatan: Mat, Mrk, Luk, Yoh, dll
- pasal (VARCHAR) → Nomor pasal: 1, 2, 3, ..., 28
- ayat (VARCHAR) → Nomor ayat: 1, 2, 3, ..., 50
- firman (LONGTEXT) → Teks firman lengkap
```

#### 2. `ayat_referensi_khotbahs` (Pivot)
```sql
- id_ayat_referensi_khotbah (PK)
- id_khotbah (FK) → Khotbah ID
- id_ayat_referensi (FK) → Ayat Referensi ID
- created_at, updated_at
```

#### 3. `alkitabs` (Master Kitab)
```sql
- id (PK)
- nama (VARCHAR) → Mat, Mrk, Luk, Yoh, 1Pe, dll
- nama_lengkap (VARCHAR) → Matius, Markus, Lukas, Yohanes, 1 Petrus, dll
- urutan (INT) → 1-66 (canonical order)
```

#### 4. `pasals` (Master Pasal)
```sql
- id (PK)
- kitab_id (FK)
- nomor (INT) → 1-28 untuk Matius, 1-16 untuk Markus, dll
```

#### 5. `ayats` (Master Ayat)
```sql
- id (PK)
- pasal_id (FK)
- ayat (INT) → 1-25 untuk Mat 1, 1-58 untuk Yoh 1, dll
```

---

## 🛣️ ROUTES

### Web Routes (Blade/Form):
```php
// ADMIN
Route::post('admin/khotbah/{khotbah}/ayat-range', 'AdminKhotbahController@addAyatRange')
Route::delete('admin/khotbah/{khotbah}/ayat', 'AdminKhotbahController@removeAyat')
Route::get('admin/khotbah/{khotbah}/ayat-list', 'AdminKhotbahController@getAyatList')

// GEMBALA
Route::post('gembala/khotbah/{khotbah}/ayat-range', 'Gembala\KhotbahController@addAyatRange')
Route::delete('gembala/khotbah/{khotbah}/ayat', 'Gembala\KhotbahController@removeAyat')
Route::get('gembala/khotbah/{khotbah}/ayat-list', 'Gembala\KhotbahController@getAyatList')
```

### API Routes (Shared):
```php
// Public API untuk dropdown cascading
Route::get('/api/alkitab/pasal', 'Api\AlkitabController@getPasal')
Route::get('/api/alkitab/ayat', 'Api\AlkitabController@getAyat')
Route::get('/api/alkitab/firman', 'Api\AlkitabController@getFirman')
```

---

## 📱 API ENDPOINTS

### 1. GET /api/alkitab/pasal?kitab=Mat
**Response:**
```json
[1, 2, 3, 4, 5, ..., 28]
```

### 2. GET /api/alkitab/ayat?kitab=Mat&pasal=2
**Response:**
```json
[1, 2, 3, 4, ..., 25]
```

### 3. GET /api/alkitab/firman?kitab=Mat&pasal=2&ayat_mulai=15&ayat_selesai=17
**Response:**
```json
{
    "firman": "[15] Verse 15 text...\n\n[16] Verse 16 text...\n\n[17] Verse 17 text...",
    "range": "15–17"
}
```

### 4. POST /khotbah/{id}/ayat-referensi (Admin/Gembala)
**Body:**
```json
{
    "kitab": "Mat",
    "pasal": 2,
    "ayat_mulai": 15,
    "ayat_selesai": 17,
    "firman": "teks firman...",
    "range": "15–17"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Berhasil menyimpan 3 ayat",
    "count": 3,
    "duplicates": 0,
    "notFound": 0
}
```

### 5. DELETE /khotbah/{id}/ayat (Admin/Gembala)
**Body:**
```json
{
    "kitab": "Mat",
    "pasal": 2,
    "ayat": 15
}
```

**Response:**
```json
{
    "success": true,
    "message": "Ayat berhasil dihapus."
}
```

### 6. GET /khotbah/{id}/ayat-list (Admin/Gembala)
**Response:**
```json
{
    "success": true,
    "data": {
        "Mat": {
            "1": [
                { "id_ayat_referensi": 1, "ayat": "15", "firman": "..." },
                { "id_ayat_referensi": 2, "ayat": "16", "firman": "..." }
            ]
        }
    }
}
```

---

## 💾 CONTROLLER METHODS

### AdminKhotbahController:

#### `addAyatRange(Request $request, Khotbah $khotbah)`
```php
// Validasi input
// Loop dari ayat_mulai → ayat_selesai
// Insert ke ayat_referensi_khotbahs
// Return success/error count
```

#### `removeAyat(Request $request, Khotbah $khotbah)`
```php
// Validasi input
// Delete dari ayat_referensi_khotbahs
// Return success/error
```

#### `getAyatList(Khotbah $khotbah)`
```php
// Query ayat_referensi_khotbahs JOIN ayat_referensis
// Group by kitab → pasal → ayat
// Sort by nomor ASC
// Return JSON
```

### Gembala\KhotbahController:

Sama seperti Admin (identical methods)

---

## 🎨 FRONTEND (Blade Template)

### HTML Structure:

#### Untuk Admin:
[resources/views/admin/khotbah/edit.blade.php](resources/views/admin/khotbah/edit.blade.php#L137)

#### Untuk Gembala:
[resources/views/gembala/khotbah/show.blade.php](resources/views/gembala/khotbah/show.blade.php#L171)

### Form Layout:
```
┌─────────────────────────────────────────────┐
│  AYAT REFERENSI                             │
├─────────────────────────────────────────────┤
│  Row 1: [Kitab dropdown] [Pasal dropdown]   │
│         [Ayat Mulai dropdown] [Ayat Selesai]│
│         [Preview button]                     │
│                                              │
│  (Yellow box dengan firman - jika preview)   │
│         [Tambah Ayat button]                │
│                                              │
│  Row 2: List badge ayat yang sudah ada     │
│         Mat 2:15 [x] Mat 2:16 [x] ...      │
└─────────────────────────────────────────────┘
```

### JavaScript Logic:

```javascript
// 1. Kitab select change
kitabSelect.addEventListener('change', async function() {
    // Fetch /api/alkitab/pasal?kitab=...
    // Populate pasalSelect
})

// 2. Pasal select change
pasalSelect.addEventListener('change', async function() {
    // Fetch /api/alkitab/ayat?kitab=...&pasal=...
    // Populate ayatMulaiSelect & ayatSelesaiSelect
})

// 3. Preview button
btnPreview.addEventListener('click', async function() {
    // Fetch /api/alkitab/firman?kitab=...&pasal=...&ayat_mulai=...&ayat_selesai=...
    // Show preview in yellow box
    // Enable "Tambah Ayat" button
})

// 4. Tambah Ayat button
btnAdd.addEventListener('click', async function() {
    // POST /khotbah/{id}/ayat-range
    // Add to list display
    // Clear form
    // Disable button
})

// 5. Hapus Ayat button (per row)
removeBtn.addEventListener('click', async function() {
    // DELETE /khotbah/{id}/ayat
    // Remove from display
    // Update list
})

// 6. Load existing ayats on page load
loadExistingAyats()
```

---

## ✅ TEST CHECKLIST

### ADMIN SIDE:

#### Halaman: `/admin/khotbah/{id}/edit`

- [ ] **Cascading Dropdowns**
  - [ ] Kitab dropdown menampilkan semua kitab
  - [ ] Pasal dropdown disabled sampai kitab dipilih
  - [ ] Pasal dropdown populate dengan benar saat kitab dipilih
  - [ ] Ayat Mulai/Selesai disabled sampai pasal dipilih
  - [ ] Ayat Mulai/Selesai populate dengan benar saat pasal dipilih

- [ ] **Preview Functionality**
  - [ ] Click "Preview" tanpa lengkap → Alert error
  - [ ] Click "Preview" dengan lengkap → Firman muncul di yellow box
  - [ ] Range 1-1 → Label "[1]"
  - [ ] Range 15-17 → Label "[15–17]"
  - [ ] Teks firman format: "[15] Text...[16] Text..." (correct)

- [ ] **Tambah Ayat**
  - [ ] Tombol "Tambah" disabled sampai preview berhasil
  - [ ] Click "Tambah" → Ayat masuk daftar
  - [ ] Daftar menampilkan badge: "Mat 2:15–17"
  - [ ] Badge punya button hapus (x icon)
  - [ ] Form reset setelah tambah (dropdown kosong)
  - [ ] Alert success: "Berhasil menambah 3 ayat"

- [ ] **Duplikasi Prevention**
  - [ ] Tambah ayat yang sama 2x → Alert: "Ayat ini sudah ditambahkan"
  - [ ] Duplikasi tidak masuk ke list

- [ ] **Hapus Ayat**
  - [ ] Click (x) di badge → Ayat hilang dari list
  - [ ] Daftar update realtime
  - [ ] Jika semua dihapus → "Belum ada ayat ditambahkan" tampil

- [ ] **Simpan Perubahan**
  - [ ] Click "Simpan Perubahan" → Form submit
  - [ ] Semua ayat yang ditambah tersimpan ke database
  - [ ] Refresh halaman → Ayat masih ada

### GEMBALA SIDE:

#### Halaman: `/gembala/khotbah/{id}`

- [ ] **Cascading Dropdowns**
  - [ ] Same as Admin

- [ ] **Preview Functionality**
  - [ ] Same as Admin

- [ ] **Tambah/Hapus Ayat**
  - [ ] Same as Admin

- [ ] **Simpan/Validasi**
  - [ ] Click "Simpan Perubahan" → Ayat tersimpan
  - [ ] Click "Validasi & Kirim" → Ayat ikut terkirim

### DATABASE VERIFICATION:

- [ ] **ayat_referensi_khotbahs**
  - [ ] Insert benar (1 row per ayat)
  - [ ] DELETE benar (hanya hapus pivot, bukan base record)
  - [ ] Tidak ada duplikasi

- [ ] **ayat_referensis** (Master)
  - [ ] Tidak berubah saat add/delete
  - [ ] Data konsisten

### API TESTING (Browser Console):

```javascript
// Test pasal API
fetch('/api/alkitab/pasal?kitab=Mat')
    .then(r => r.json())
    .then(d => console.log(d))
// Expected: [1, 2, 3, ..., 28]

// Test ayat API
fetch('/api/alkitab/ayat?kitab=Mat&pasal=2')
    .then(r => r.json())
    .then(d => console.log(d))
// Expected: [1, 2, 3, ..., 25]

// Test firman API
fetch('/api/alkitab/firman?kitab=Mat&pasal=2&ayat_mulai=15&ayat_selesai=17')
    .then(r => r.json())
    .then(d => console.log(d))
// Expected: {firman: "...", range: "15–17"}
```

---

## 🐛 DEBUGGING

### Jika Pasal tidak populate:
1. Check: `/api/alkitab/pasal?kitab=Mat` di browser
2. Verify: `ayat_referensis` table punya entries untuk Mat
3. Check console: Error messages di F12 → Console tab

### Jika Ayat tidak populate:
1. Check: `/api/alkitab/ayat?kitab=Mat&pasal=2` di browser
2. Verify: Database punya ayat untuk Mat pasal 2
3. Check network tab: Response format correct?

### Jika Preview tidak muncul:
1. Check: `/api/alkitab/firman?...` response
2. Verify: Ayat sudah exist di database
3. Check F12 → Console untuk error

### Jika AJAX request gagal:
1. Check CSRF token: `meta[name="csrf-token"]`
2. Check route exists: `route("admin.khotbah.ayat-range", $khotbah)`
3. Check method in controller: `addAyatRange()`
4. Verify body format: `Content-Type: application/json`

---

## 📝 FILE CHANGES

### Modified Files:
1. [resources/views/admin/khotbah/edit.blade.php](resources/views/admin/khotbah/edit.blade.php#L137)
   - Form HTML: Cascading dropdowns
   - JavaScript: AJAX logic for add/remove

2. [resources/views/gembala/khotbah/show.blade.php](resources/views/gembala/khotbah/show.blade.php#L171)
   - Form HTML: Cascading dropdowns (same as Admin)
   - JavaScript: AJAX logic (same as Admin)

### Existing Files (No changes needed):
- ✅ [app/Http/Controllers/Admin/AdminKhotbahController.php](app/Http/Controllers/Admin/AdminKhotbahController.php)
- ✅ [app/Http/Controllers/Gembala/KhotbahController.php](app/Http/Controllers/Gembala/KhotbahController.php)
- ✅ [app/Services/AyatReferensiService.php](app/Services/AyatReferensiService.php)
- ✅ [app/Http/Controllers/Api/AlkitabController.php](app/Http/Controllers/Api/AlkitabController.php)
- ✅ [routes/web.php](routes/web.php)

---

## 🚀 NEXT STEPS

1. ✅ **Database check** - Ensure ayat_referensis punya banyak data
2. ✅ **Routes verify** - All routes sudah configured
3. ✅ **Controllers check** - All methods exist
4. ✅ **Views update** - Admin & Gembala updated dengan cascading dropdowns
5. 🔄 **Testing** - Use checklist di atas
6. 📊 **Monitoring** - Watch browser console untuk errors

---

## 📞 SUPPORT

### Common Issues:

**Q: "Pasal dropdown kosong"**
A: Check `/api/alkitab/pasal?kitab=Mat` - verify database punya data

**Q: "Ayat tidak bisa ditambah"**
A: Check route exists, CSRF token valid, controller method ada

**Q: "Duplikat tersimpan"**
A: Check AyatReferensiService::addRange() duplicate logic

**Q: "Gembala tidak bisa hapus"**
A: Check route DELETE gembala.khotbah.ayat-remove aktif

---

## ✨ SUMMARY

✅ **Fitur Lengkap:** Cascading dropdowns, preview, add, delete, list
✅ **Kedua Role:** Admin & Gembala sama-sama bisa
✅ **Real-time:** AJAX tanpa page reload
✅ **Validasi:** Duplikasi prevention, range validation
✅ **UX:** Intuitif, dropdown-based, preview sebelum save

**Status: SIAP TESTING DAN DEPLOYMENT** 🎉

