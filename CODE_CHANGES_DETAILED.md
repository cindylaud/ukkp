# Ayat Referensi Range - Code Changes Summary

## 📁 New Files Created

### 1. `app/Services/AyatReferensiService.php`
**Purpose**: Business logic service for ayat range operations

**Key Methods**:
```php
public static function addRange(
    Khotbah $khotbah, 
    string $kitab, 
    int $pasal, 
    int $ayat_mulai, 
    int $ayat_selesai = null
): array

public static function remove(
    Khotbah $khotbah,
    string $kitab,
    int $pasal,
    int $ayat
): bool

public static function getForKhotbah(Khotbah $khotbah): Collection
```

---

## 🔄 Modified Files

### 1. `app/Http/Controllers/Api/AlkitabController.php`
**Status**: Already existed, used as-is
**Purpose**: Provides API endpoints for alkitab data

**Endpoints**:
- `GET /api/alkitab/pasal` - Returns pasal numbers
- `GET /api/alkitab/ayat` - Returns ayat numbers only
- `GET /api/alkitab/firman` - Returns concatenated firman

---

### 2. `app/Http/Controllers/Admin/AdminKhotbahController.php`
**Changes**: Added 3 new methods, updated 1 existing method

**New Methods Added**:
```php
public function addAyatRange(Request $request, Khotbah $khotbah): JsonResponse
// POST /admin/khotbah/{khotbah}/ayat-range
// Validates: kitab, pasal, ayat_mulai, ayat_selesai
// Calls: AyatReferensiService::addRange()
// Returns: JSON response with success/message/count

public function removeAyat(Request $request, Khotbah $khotbah): JsonResponse
// DELETE /admin/khotbah/{khotbah}/ayat
// Validates: kitab, pasal, ayat
// Calls: AyatReferensiService::remove()
// Returns: JSON response with success/message

public function getAyatList(Khotbah $khotbah): JsonResponse
// GET /admin/khotbah/{khotbah}/ayat-list
// Calls: AyatReferensiService::getForKhotbah()
// Returns: JSON response with grouped ayats
```

**Modified Method**:
```php
public function sendToGembala(Request $request, Khotbah $khotbah): JsonResponse|RedirectResponse
// ADDED: Validation for ayat_range.* fields
// ADDED: Call to AyatReferensiService::addRange() if range provided
// KEPT: Original validation and topik/ayat_referensi sync logic
```

**Validation Rules Added**:
```php
'ayat_range' => 'nullable|array',
'ayat_range.kitab' => 'nullable|string',
'ayat_range.pasal' => 'nullable|integer|min:1',
'ayat_range.ayat_mulai' => 'nullable|integer|min:1',
'ayat_range.ayat_selesai' => 'nullable|integer|min:1',
```

---

### 3. `app/Http/Controllers/Gembala/KhotbahController.php`
**Changes**: Added 3 new methods (identical to Admin)

**New Methods**:
```php
public function addAyatRange(Request $request, Khotbah $khotbah): JsonResponse
public function removeAyat(Request $request, Khotbah $khotbah): JsonResponse
public function getAyatList(Khotbah $khotbah): JsonResponse
```

---

### 4. `routes/web.php`
**Changes**: Added routes for new endpoints

**Admin Routes Added** (under `admin.` prefix):
```php
POST   /khotbah/{khotbah}/ayat-range     → AdminKhotbahController@addAyatRange
DELETE /khotbah/{khotbah}/ayat           → AdminKhotbahController@removeAyat
GET    /khotbah/{khotbah}/ayat-list      → AdminKhotbahController@getAyatList
```

**Gembala Routes Added** (under `gembala.` prefix):
```php
POST   /khotbah/{khotbah}/ayat-range     → GembalKhotbahController@addAyatRange
DELETE /khotbah/{khotbah}/ayat           → GembalKhotbahController@removeAyat
GET    /khotbah/{khotbah}/ayat-list      → GembalKhotbahController@getAyatList
```

**Note**: `/api/alkitab/*` routes already existed

---

### 5. `resources/views/admin/khotbah/edit.blade.php`
**Changes**: Major update to Ayat Referensi section

**Old Structure** (Removed):
- Container-based ayat rows
- Cascading dropdowns (Kitab → Pasal → Ayat)
- Ayat dropdown showing firman text
- Multiple rows management

**New Structure** (Added):
```html
<!-- Form inputs: Kitab, Pasal, Ayat Mulai, Ayat Selesai -->
<!-- Preview button -->
<!-- Preview section (yellow, hidden initially) -->
  <!-- Firman preview textarea -->
  <!-- Tambah Ayat button -->
<!-- Existing ayats list section -->
  <!-- Badges with delete buttons -->
<!-- Empty message when no ayats -->
```

**JavaScript Changes**:
```javascript
// NEW: loadExistingAyats()
// Calls GET /admin/khotbah/{id}/ayat-list on page load
// Populates existingAyats array
// Creates badges for each ayat

// NEW: Preview functionality
// Validates inputs (kitab, pasal, ayat_mulai required)
// Calls GET /api/alkitab/firman
// Displays preview section
// Enables Tambah Ayat button

// NEW: Add ayat functionality
// Checks duplicates in existingAyats array
// POST to /admin/khotbah/{id}/ayat-range
// Adds badge to list
// Clears form
// Hides preview

// NEW: Delete ayat functionality
// DELETE to /admin/khotbah/{id}/ayat
// Removes from DOM
// Removes from existingAyats array

// REMOVED: Old row-based management
// REMOVED: Old cascading dropdown logic
```

**HTML Structure**:
- Section with class "card"
- Form inputs with proper labels
- Preview button (type="button")
- Preview section (id="previewSection", display:none)
- Existing list section (id="existingAyatList")
- Badge elements for each ayat

---

## 🔌 API Endpoints Reference

### Endpoint 1: Get Pasal
```
GET /api/alkitab/pasal?kitab=Mat

Response:
["1", "2", "3", "4", "5", "6", ...]

Implementation: app/Http/Controllers/Api/AlkitabController::getPasal()
```

### Endpoint 2: Get Ayat
```
GET /api/alkitab/ayat?kitab=Mat&pasal=1

Response:
["1", "2", "3", "4", "5", "6", ...]

Implementation: app/Http/Controllers/Api/AlkitabController::getAyat()
Note: Returns ONLY numbers, no firman text
```

### Endpoint 3: Get Firman
```
GET /api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=15&ayat_selesai=17

Response:
{
  "firman": "[15] Sebab sedemikian besar kasih Allah...\n\n[16] Sebab Allah mengutus...\n\n[17] Barangsiapa percaya...",
  "range": "15–17",
  "count": 3
}

Implementation: app/Http/Controllers/Api/AlkitabController::getFirman()
```

### Endpoint 4: Add Ayat Range (Admin)
```
POST /admin/khotbah/{khotbah}/ayat-range

Request Body:
{
  "kitab": "Mat",
  "pasal": 1,
  "ayat_mulai": 15,
  "ayat_selesai": 17
}

Response:
{
  "success": true,
  "message": "Berhasil menyimpan 3 ayat",
  "count": 3,
  "duplicates": 0,
  "notFound": 0
}

Implementation: app/Http/Controllers/Admin/AdminKhotbahController::addAyatRange()
```

### Endpoint 5: Remove Ayat (Admin)
```
DELETE /admin/khotbah/{khotbah}/ayat

Request Body:
{
  "kitab": "Mat",
  "pasal": 1,
  "ayat": 15
}

Response:
{
  "success": true,
  "message": "Ayat berhasil dihapus."
}

Implementation: app/Http/Controllers/Admin/AdminKhotbahController::removeAyat()
```

### Endpoint 6: Get Ayat List (Admin)
```
GET /admin/khotbah/{khotbah}/ayat-list

Response:
{
  "success": true,
  "data": {
    "Mat": {
      "1": [
        {"ayat": "15", "firman": "..."},
        {"ayat": "16", "firman": "..."},
        {"ayat": "17", "firman": "..."}
      ]
    }
  }
}

Implementation: app/Http/Controllers/Admin/AdminKhotbahController::getAyatList()
```

### Gembala Endpoints
Same as Admin, but with `/gembala/` prefix instead of `/admin/`

---

## 🔐 Request Validation

### addAyatRange Validation
```php
'kitab' => 'required|string',           // e.g., "Mat", "1Yo"
'pasal' => 'required|integer|min:1',    // e.g., 1, 2, 3
'ayat_mulai' => 'required|integer|min:1', // e.g., 15
'ayat_selesai' => 'nullable|integer|min:1' // e.g., 17 (optional)
```

### removeAyat Validation
```php
'kitab' => 'required|string',           // e.g., "Mat"
'pasal' => 'required|integer',          // e.g., 1
'ayat' => 'required|integer'            // e.g., 15
```

### sendToGembala Validation (additions)
```php
'ayat_range' => 'nullable|array',
'ayat_range.kitab' => 'nullable|string',
'ayat_range.pasal' => 'nullable|integer|min:1',
'ayat_range.ayat_mulai' => 'nullable|integer|min:1',
'ayat_range.ayat_selesai' => 'nullable|integer|min:1'
```

---

## 🗄️ Database Operations

### Inserting Ayat Range
**Operation**: Loop and insert multiple pivot records

**Code**:
```php
for ($ayat = $ayat_mulai; $ayat <= $ayat_selesai; $ayat++) {
    // Find in ayat_referensis
    $ayatRef = AyatReferensi::where('kitab', $kitab)
        ->where('pasal', $pasal)
        ->where('ayat', (string) $ayat)
        ->first();
    
    if (!$ayatRef) continue; // Not found
    
    // Check duplicate
    $exists = DB::table('ayat_referensi_khotbahs')
        ->where('id_khotbah', $khotbah->id_khotbah)
        ->where('id_ayat_referensi', $ayatRef->id_ayat_referensi)
        ->exists();
    
    if ($exists) continue; // Duplicate
    
    // Insert to pivot
    DB::table('ayat_referensi_khotbahs')->insert([
        'id_khotbah' => $khotbah->id_khotbah,
        'id_ayat_referensi' => $ayatRef->id_ayat_referensi,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}
```

**Tables Involved**:
- `ayat_referensis` - Source data (read-only)
- `ayat_referensi_khotbahs` - Pivot table (insert/delete)

---

## 📊 Data Transformation Examples

### Example 1: Add Mat 1:15-17
**User Input**:
```
Kitab: "Matius" (displays)
Pasal: 1
Ayat Mulai: 15
Ayat Selesai: 17
```

**Internal Transformation**:
```
Kitab singkatan: "Mat" (API uses singkatan)
Pasal: 1 (integer)
Ayat range: 15, 16, 17 (loop)
```

**Database Result**:
```
INSERT into ayat_referensi_khotbahs:
- id_khotbah: 42, id_ayat_referensi: 1234
- id_khotbah: 42, id_ayat_referensi: 1235
- id_khotbah: 42, id_ayat_referensi: 1236
```

**Frontend Display**:
```
Badge: "Mat 1:15–17" [Delete]
```

---

## 🔄 Request/Response Examples

### Example: Complete Add Flow

**1. User clicks Preview**
```
GET /api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=15&ayat_selesai=17

Response:
{
  "firman": "[15] Sebab sedemikian besar kasih Allah akan dunia ini, sehingga Ia telah mengaruniakan Anak-Nya yang tunggal, supaya setiap orang yang percaya kepada-Nya tidak binasa, melainkan beroleh hidup yang kekal.\n\n[16] Sebab Allah mengutus Anak-Nya ke dalam dunia bukan untuk menghakimi dunia, melainkan supaya dunia diselamatkan oleh Dia.\n\n[17] Barangsiapa percaya kepada Dia, tidak akan dihakimi; barangsiapa tidak percaya, telah dihakimi, karena ia tidak percaya kepada nama Anak Allah yang tunggal.",
  "range": "15–17",
  "count": 3
}
```

**2. User clicks Tambah Ayat**
```
POST /admin/khotbah/42/ayat-range
Content-Type: application/json
X-CSRF-TOKEN: xxxxx

{
  "kitab": "Mat",
  "pasal": 1,
  "ayat_mulai": 15,
  "ayat_selesai": 17
}

Response:
{
  "success": true,
  "message": "Berhasil menyimpan 3 ayat",
  "count": 3,
  "duplicates": 0,
  "notFound": 0
}
```

**3. Page reloads, existing ayats load**
```
GET /admin/khotbah/42/ayat-list

Response:
{
  "success": true,
  "data": {
    "Mat": {
      "1": [
        {
          "ayat": "15",
          "firman": "Sebab sedemikian besar kasih Allah akan dunia ini..."
        },
        {
          "ayat": "16",
          "firman": "Sebab Allah mengutus Anak-Nya ke dalam dunia..."
        },
        {
          "ayat": "17",
          "firman": "Barangsiapa percaya kepada Dia, tidak akan dihakimi..."
        }
      ]
    }
  }
}
```

---

## 🧪 Testing Queries

### Test: Verify API endpoint works
```bash
curl "http://localhost:8000/api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=1&ayat_selesai=3"
```

### Test: Verify service saves correctly
```bash
# After adding ayat 1:1-3, check pivot table:
SELECT * FROM ayat_referensi_khotbahs WHERE id_khotbah = 42;
# Should see 3 rows with id_ayat_referensi values
```

### Test: Verify duplicate prevention
```bash
# Try adding same range twice
# First time: success
# Second time: alert "Ayat ini sudah ditambahkan sebelumnya"
```

---

## 📝 Summary of Changes

| File | Type | Changes |
|------|------|---------|
| `app/Services/AyatReferensiService.php` | New | 3 methods for range operations |
| `app/Http/Controllers/Api/AlkitabController.php` | Existing | No changes (already functional) |
| `app/Http/Controllers/Admin/AdminKhotbahController.php` | Modified | +3 methods, updated 1 method |
| `app/Http/Controllers/Gembala/KhotbahController.php` | Modified | +3 methods |
| `routes/web.php` | Modified | +6 new routes (3 admin, 3 gembala) |
| `resources/views/admin/khotbah/edit.blade.php` | Modified | Completely new ayat section |

**Total Lines Added**: ~600 (service + controllers + routes + view)
**Total Lines Removed**: ~150 (old view code)
**Net Change**: ~450 lines

---

**Version**: 1.0
**Status**: ✅ Complete
**Date**: 2024
