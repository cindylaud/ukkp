# Ayat Referensi Range Implementation - Complete Guide

## Overview
This document explains the comprehensive Ayat Referensi feature implementation that supports:
- **Range selection**: Select ayat mulai-selesai (e.g., 1 Yohanes 2:15-17)
- **Cascading dropdowns**: Kitab → Pasal → Ayat (numbers only)
- **Firman preview**: Separate text field showing concatenated verses
- **Duplicate prevention**: Prevent adding same range twice
- **Admin & Gembala**: Consistent UI for both roles
- **Database-driven**: No hardcoded kitab list

---

## Architecture

### 1. API Endpoints
All endpoints in `routes/web.php` under `/api/alkitab` prefix:

#### GET `/api/alkitab/pasal?kitab=Mat`
Returns distinct pasal numbers for kitab
```json
["1", "2", "3", "4", "5", ...]
```

#### GET `/api/alkitab/ayat?kitab=Mat&pasal=1`
Returns distinct ayat numbers ONLY (no firman text)
```json
["1", "2", "3", "4", "5", ...]
```

#### GET `/api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=1&ayat_selesai=5`
Returns concatenated firman for range with formatting
```json
{
  "firman": "[1] Pada mulanya adalah Firman...\n\n[2] Firman itu ada bersama-sama dengan Allah...",
  "range": "1–5",
  "count": 5
}
```

**Location**: `app/Http/Controllers/Api/AlkitabController.php`

---

### 2. Service Layer
`App\Services\AyatReferensiService` provides high-level operations:

#### `addRange(Khotbah $khotbah, string $kitab, int $pasal, int $ayat_mulai, int $ayat_selesai = null)`
- Loops through range (ayat_mulai to ayat_selesai)
- For each ayat:
  - Checks if exists in `ayat_referensis` table
  - Checks for duplicates in `ayat_referensi_khotbahs` pivot
  - Inserts to pivot with created_at/updated_at
- Returns:
  ```php
  [
    'success' => bool,
    'message' => "Berhasil menyimpan X ayat (Y duplikat diabaikan) (Z ayat tidak ditemukan)",
    'count' => int,
    'duplicates' => int,
    'notFound' => int,
  ]
  ```

#### `remove(Khotbah $khotbah, string $kitab, int $pasal, int $ayat)`
- Removes single ayat from pivot table
- Returns: `bool` (success/fail)

#### `getForKhotbah(Khotbah $khotbah)`
- Returns grouped ayats: `[$kitab => [$pasal => [ayats]]]`
- Used for displaying existing ayats on page load

**Location**: `app/Services/AyatReferensiService.php`

---

### 3. Controller Methods

#### AdminKhotbahController
**New/Updated methods:**

- `addAyatRange(Request $request, Khotbah $khotbah)` - POST endpoint for AJAX
  - Validates: kitab, pasal, ayat_mulai, ayat_selesai
  - Calls `AyatReferensiService::addRange()`
  - Returns JSON response

- `removeAyat(Request $request, Khotbah $khotbah)` - DELETE endpoint for AJAX
  - Removes single ayat via service

- `getAyatList(Khotbah $khotbah)` - GET endpoint for AJAX
  - Returns grouped existing ayats for current khotbah

- `sendToGembala(Request $request, Khotbah $khotbah)` - Updated
  - Now handles both legacy format and new range format
  - Validates ayat_range.kitab, pasal, ayat_mulai, ayat_selesai
  - Calls service to add range if provided

#### GembalKhotbahController
Same methods added for gembala role (show page uses same form)

---

### 4. Routes

#### Admin Routes (`admin/` prefix)
```php
POST   /admin/khotbah/{khotbah}/ayat-range    → addAyatRange()
DELETE /admin/khotbah/{khotbah}/ayat          → removeAyat()
GET    /admin/khotbah/{khotbah}/ayat-list     → getAyatList()
POST   /admin/khotbah/{khotbah}/send-to-gembala → sendToGembala()
```

#### Gembala Routes (`gembala/` prefix)
```php
POST   /gembala/khotbah/{khotbah}/ayat-range    → addAyatRange()
DELETE /gembala/khotbah/{khotbah}/ayat          → removeAyat()
GET    /gembala/khotbah/{khotbah}/ayat-list     → getAyatList()
```

#### Public API Routes (`api/alkitab/` prefix)
```php
GET /api/alkitab/pasal   → getPasal()
GET /api/alkitab/ayat    → getAyat()
GET /api/alkitab/firman  → getFirman()
```

---

### 5. Blade Template (`resources/views/admin/khotbah/edit.blade.php`)

#### Form Structure
```html
<!-- Kitab dropdown -->
<select id="newAyatKitab">
  <option value="">-- Pilih Kitab --</option>
  @foreach($kitabs as $kitab)
    <option value="{{ $kitab->nama }}">{{ $kitab->nama_lengkap }}</option>
  @endforeach
</select>

<!-- Pasal input (number) -->
<input id="newAyatPasal" type="number" placeholder="e.g. 1">

<!-- Ayat Mulai input (number) -->
<input id="newAyatMulai" type="number" placeholder="e.g. 1">

<!-- Ayat Selesai input (optional, number) -->
<input id="newAyatSelesai" type="number" placeholder="e.g. 5">

<!-- Preview button -->
<button id="btnPreviewAyat">Preview</button>

<!-- Preview section (hidden until Preview clicked) -->
<div id="previewSection" style="display:none;">
  <div id="previewFirman"></div>
  <button id="btnAddAyat" disabled>Tambah Ayat</button>
</div>

<!-- Existing ayats list -->
<div id="existingAyatList"></div>
```

#### JavaScript Flow
1. **Load page**: Call `loadExistingAyats()` to display current ayats
2. **User fills form**: Kitab, Pasal, Ayat Mulai, (optionally) Ayat Selesai
3. **Click "Preview"**: 
   - Validate inputs
   - Fetch `/api/alkitab/firman?kitab=X&pasal=Y&ayat_mulai=Z&ayat_selesai=W`
   - Display preview in yellow section
   - Enable "Tambah Ayat" button
4. **Click "Tambah Ayat"**:
   - Check for duplicates in `existingAyats` array
   - POST to `admin/khotbah/{id}/ayat-range` with JSON body
   - If success: add to list, clear form, hide preview
   - If error: show alert
5. **Delete from list**:
   - DELETE to `admin/khotbah/{id}/ayat` with kitab/pasal/ayat
   - Remove from DOM and `existingAyats` array

---

## Data Flow

### Adding Ayat Range

```
User fills form (Kitab: Mat, Pasal: 1, Ayat: 15-17)
    ↓
Click "Preview"
    ↓
Fetch /api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=15&ayat_selesai=17
    ↓
AlkitabController::getFirman() returns:
{
  "firman": "[15] Teks ayat 15...\n\n[16] Teks ayat 16...\n\n[17] Teks ayat 17...",
  "range": "15–17",
  "count": 3
}
    ↓
Display in preview section
    ↓
User clicks "Tambah Ayat"
    ↓
POST to /admin/khotbah/{id}/ayat-range with JSON:
{
  "kitab": "Mat",
  "pasal": 1,
  "ayat_mulai": 15,
  "ayat_selesai": 17,
  "firman": "[15] Teks ayat 15...\n\n[16] Teks ayat 16...\n\n[17] Teks ayat 17...",
  "range": "15–17"
}
    ↓
AdminKhotbahController::addAyatRange() calls AyatReferensiService::addRange()
    ↓
Service loops ayat 15→16→17:
  - For each ayat:
    - Find in ayat_referensis table (where kitab='Mat', pasal=1, ayat='15')
    - Check duplicate in ayat_referensi_khotbahs pivot
    - Insert if not duplicate
    ↓
Return: { "success": true, "message": "Berhasil menyimpan 3 ayat", "count": 3 }
    ↓
Frontend adds to list, shows badge: "Mat 1:15–17"
```

### When Submitting Form

When user clicks "Kirim ke Gembala", the form POST to `sendToGembala()`:
- Ayats are already saved via AJAX above
- Method just validates text fields and updates status
- No additional ayat processing needed

---

## Key Features

### 1. Cascade Dropdowns
- Kitab changes → Reset pasal, ayat, preview
- Pasal changes → Reload ayat list via `/api/alkitab/ayat`
- Both use AJAX to fetch from API

### 2. Ayat List Shows Numbers Only
- `/api/alkitab/ayat` returns only numbers: `["1", "2", "3", ...]`
- Not showing firman text in dropdown (prevents UI clutter)
- Firman only shown in preview area after clicking Preview button

### 3. Range Support
- `ayat_selesai` is optional
- If empty → defaults to `ayat_mulai` (single ayat)
- Example: `ayat_mulai=15, ayat_selesai=17` → saves ayats 15, 16, 17

### 4. Duplicate Prevention
- Before POST: Check `existingAyats` array on frontend
- In service: Check `ayat_referensi_khotbahs` pivot in database
- Message shows count of duplicates skipped

### 5. Display Format
- Kitab: Full name (e.g., "Matius" not "Mat")
  - Dropdown shows `nama_lengkap` accessor
  - API uses `nama` (singkatan like "Mat")
- Pasal: Number (e.g., "1")
- Ayat: Range format (e.g., "15–17" or "1" if single)
- Badge example: `Mat 1:15–17 [Delete]`

---

## Database Tables

### ayat_referensi (Legacy)
```
id_ayat_referensi | kitab | pasal | ayat | firman
        1         | Mat   |   1   |  1   | "Pada mulanya..."
        2         | Mat   |   1   |  2   | "Firman itu ada..."
```

### ayat_referensi_khotbahs (Pivot)
```
id_khotbah | id_ayat_referensi | created_at
     42    |        1          | 2024-01-15 10:30:00
     42    |        2          | 2024-01-15 10:30:00
     42    |        3          | 2024-01-15 10:30:00
```

When service adds 3 ayats, creates 3 pivot rows

---

## Error Handling

### Frontend
- Missing kitab/pasal/ayat_mulai → Alert user
- Ayat selesai < ayat mulai → Auto-correct to mulai
- Duplicate already exists → Alert user
- API error → Alert with message

### Service
- Ayat not found in ayat_referensis → Skip (count as notFound)
- Duplicate in pivot → Skip (count as duplicates)
- Returns success: true if ANY ayat saved
- Returns success: false if NO ayat saved

### API
- Invalid query params → Return empty/error JSON
- Malformed request → Return 400

---

## Admin Edit Flow (Complete)

1. Click "Edit" on khotbah
2. Page loads, JavaScript calls `loadExistingAyats()` to populate list
3. Admin fills form:
   - Select Kitab (dropdown)
   - Enter Pasal (number)
   - Enter Ayat Mulai (number)
   - Enter Ayat Selesai (optional)
4. Admin clicks "Preview"
   - Form validates inputs
   - AJAX calls `/api/alkitab/firman`
   - Preview section appears with yellow background
5. Admin clicks "Tambah Ayat"
   - Checks duplicates
   - AJAX POST to `ayat-range` endpoint
   - Adds badge to list
   - Clears form
6. Admin can delete ayats by clicking "Hapus" button
   - AJAX DELETE to ayat endpoint
   - Removes from list
7. Admin edits text fields (transkrip, ringkasan)
8. Admin clicks "Kirim ke Gembala"
   - Form POST to `sendToGembala`
   - All ayats already saved, just update text and status
   - Redirect to index

---

## Gembala Show Flow (Same)

Gembala show.blade.php also has identical form:
- Same HTML structure with different form action
- Same JavaScript logic
- Different POST routes (gembala/khotbah instead of admin/khotbah)
- Both show existing ayats on page load

---

## Testing Checklist

- [ ] Kitab dropdown loads all kitabs with nama_lengkap
- [ ] Pasal input accepts any number
- [ ] Ayat Mulai input accepts any number
- [ ] Ayat Selesai is optional (defaults to ayat_mulai)
- [ ] Preview button fetches from /api/alkitab/firman
- [ ] Preview shows formatted text with [ayat] prefix
- [ ] Preview range label shows "15–17" format
- [ ] Tambah Ayat button disabled until Preview clicked
- [ ] Duplicate detection works (second add shows error)
- [ ] List shows badges with "Mat 1:15–17" format
- [ ] Delete button removes from list and database
- [ ] Form cleared after successful add
- [ ] Existing ayats load on page refresh
- [ ] Admin and Gembala forms work identically

---

## Files Modified/Created

### Created
- `app/Services/AyatReferensiService.php` - Service layer for range operations
- `app/Http/Controllers/Api/AlkitabController.php` - API endpoints for alkitab data

### Modified
- `routes/web.php` - Added routes for new endpoints (admin, gembala, api)
- `app/Http/Controllers/Admin/AdminKhotbahController.php`
  - Added: addAyatRange(), removeAyat(), getAyatList()
  - Updated: sendToGembala() to handle range format
- `app/Http/Controllers/Gembala/KhotbahController.php`
  - Added: addAyatRange(), removeAyat(), getAyatList()
- `resources/views/admin/khotbah/edit.blade.php`
  - Replaced old single-ayat form with new range form
  - Added preview section
  - Added JavaScript for cascade, preview, add, delete logic

---

## Notes for Future Maintenance

1. **API always returns minimal data**
   - Pasal endpoint: just numbers
   - Ayat endpoint: just numbers (no firman)
   - Firman endpoint: concatenated with ranges

2. **Service handles ALL database operations**
   - Don't query ayat_referensis directly from controller
   - Always use AyatReferensiService methods

3. **Frontend validation important**
   - Check duplicates in existingAyats array BEFORE POST
   - Prevents unnecessary server calls

4. **Both Admin and Gembala use identical form**
   - Same HTML, same JavaScript
   - Only difference: action routes
   - Keep them in sync when updating

5. **Legacy ayat_referensi table still used**
   - New code doesn't replace old system
   - Works alongside existing single-ayat selection
   - Migration path: let gembala use new system, phase out old dropdowns

---

## Example JSON Payloads

### Preview Request
```
GET /api/alkitab/firman?kitab=Mat&pasal=1&ayat_mulai=15&ayat_selesai=17
```

### Preview Response
```json
{
  "firman": "[15] Sebab sedemikian besar kasih Allah akan dunia ini, sehingga Ia telah mengaruniakan Anak-Nya yang tunggal, supaya setiap orang yang percaya kepada-Nya tidak binasa, melainkan beroleh hidup yang kekal.\n\n[16] Sebab Allah mengutus Anak-Nya ke dalam dunia bukan untuk menghakimi dunia, melainkan supaya dunia diselamatkan oleh Dia.\n\n[17] Barangsiapa percaya kepada Dia, tidak akan dihakimi; barangsiapa tidak percaya, telah dihakimi, karena ia tidak percaya kepada nama Anak Allah yang tunggal.",
  "range": "15–17",
  "count": 3
}
```

### Add Ayat Request
```
POST /admin/khotbah/42/ayat-range
Content-Type: application/json
X-CSRF-TOKEN: ...

{
  "kitab": "Mat",
  "pasal": 1,
  "ayat_mulai": 15,
  "ayat_selesai": 17,
  "firman": "[15] Sebab sedemikian...",
  "range": "15–17"
}
```

### Add Ayat Response
```json
{
  "success": true,
  "message": "Berhasil menyimpan 3 ayat",
  "count": 3,
  "duplicates": 0,
  "notFound": 0
}
```

---

## Troubleshooting

### Preview shows empty
- Check if `/api/alkitab/firman` endpoint is accessible
- Verify kitab name is correct (use singkatan like "Mat", not "Matius")
- Check ayat_referensis table has data for that kitab/pasal/ayat

### Duplicate error appears
- Check ayat_referensi_khotbahs table for existing pivot rows
- Service counts existing rows before inserting

### List doesn't load on page load
- Check `loadExistingAyats()` is being called
- Check `/gembala/khotbah/{id}/ayat-list` endpoint returns correct JSON
- Check browser console for fetch errors

### Kitab dropdown empty
- Check Kitab::orderedCanonically() works in controller
- Check kitabs table exists and has data
- Check nama_lengkap accessor is defined in Kitab model

