# Gembala Khotbah Validation Feature - Implementation Summary

## Overview
Implemented a comprehensive Gembala (shepherd/pastor) role feature for reviewing and editing khotbah (sermon) transcripts and summaries before publication.

## Files Created/Modified

### 1. **New Gembala Khotbah Controller**
**File**: `backend-ukkp/app/Http/Controllers/Gembala/KhotbahController.php`

**Methods**:
- **`show(Khotbah $khotbah)`**: Display khotbah detail page for Gembala validation
  - Loads khotbah with relationships (ayat referensi, status, topics)
  - Generates signed GCS URL for audio playback
  - Prepares kitab, pasal, and ayat lists for cascading selects
  - Returns view with all necessary data

- **`update(Request $request, Khotbah $khotbah)`**: Save Gembala edits
  - **CRITICAL**: Only updates `transkrip_final` and `ringkasan_final`
  - **NEVER modifies** `id_status_khotbah` (status remains unchanged)
  - Syncs ayat referensi relationships
  - Returns JSON for AJAX or redirects to show page
  - Validation: ayat_referensi must exist in database

- **`getPasal($kitab)`**: API endpoint for cascade select
  - Returns list of pasal (chapter) for selected kitab
  - Used by JavaScript to populate pasal dropdown

- **`getAyat($kitab, $pasal)`**: API endpoint for cascade select
  - Returns list of ayat (verses) for selected kitab and pasal
  - Includes verse text (firman) for reference

### 2. **New Gembala Khotbah View**
**File**: `backend-ukkp/resources/views/gembala/khotbah/show.blade.php`

**Key Features**:
- **Header**: Title, "Kembali ke Dashboard" button
- **Information Card** (Read-only):
  - Judul (title)
  - Nama pengkhotbah (speaker name)
  - Tanggal khotbah (sermon date)
  - Durasi estimasi (estimated duration)
  - Status badge (color-coded)
  - Audio player with controls

- **Transkrip Section**:
  - Left column: Transkrip Awal (read-only) from admin
  - Right column: Transkrip Final (editable textarea) - Gembala edits here
  - Both show full height scrollable content

- **Ringkasan Section**:
  - Left column: Ringkasan Awal (read-only) from admin
  - Right column: Ringkasan Final (editable textarea) - Gembala edits here
  - Both show full height scrollable content

- **Ayat Referensi Section** (Editable by Gembala):
  - Existing ayat shown in editable rows
  - Cascading dropdowns: Kitab → Pasal → Ayat
  - Add/Remove buttons for managing ayat
  - Each row removable with trash button
  - "Tambah Ayat Referensi" button to add new verses

- **Action Buttons**:
  - "Batal" (Cancel) - returns to dashboard
  - "Simpan Perubahan" (Save Changes) - green button

**JavaScript Features**:
- Axios for async API calls
- Cascading select auto-loading
- Add/Remove ayat row functionality
- CSRF token handling

### 3. **Updated Routes**
**File**: `backend-ukkp/routes/web.php`

**New Routes**:
```php
Route::middleware(['auth', 'roles:gembala'])->prefix('gembala')->name('gembala.')->group(function () {
    // New: Khotbah detail & validation page
    Route::get('/khotbah/{khotbah}', [KhotbahController::class, 'show'])->name('khotbah.show');
    Route::put('/khotbah/{khotbah}', [KhotbahController::class, 'update'])->name('khotbah.update');
    
    // Existing: Modal-based validation (legacy, kept for backward compatibility)
    Route::get('/validate/{khotbah}', [ValidationController::class, 'show'])->name('validate.show');
    Route::post('/validate/{khotbah}', [ValidationController::class, 'store'])->name('validate.store');
    
    // API: Cascade select endpoints
    Route::get('/api/ayat/pasal/{kitab}', [KhotbahController::class, 'getPasal'])->name('api.ayat.pasal');
    Route::get('/api/ayat/ayat/{kitab}/{pasal}', [KhotbahController::class, 'getAyat'])->name('api.ayat.ayat');
});
```

### 4. **Updated Gembala Dashboard**
**File**: `backend-ukkp/resources/views/gembala/dashboard.blade.php`

**Changes**:
- Changed "Validasi" button to "Lihat Khotbah" button
- Button now links to `route('gembala.khotbah.show', $k->id_khotbah)`
- Removed collapsible accordion rows (simplified view)
- Updated table header to remove expand button column
- Table now shows: Judul | Pengkhotbah | Tanggal | Aksi (button)

## Workflow

### Gembala Review & Edit Flow

```
1. Gembala logs in
   ↓
2. Views gembala.dashboard
   - Shows "Khotbah Menunggu Validasi" (status = 3)
   - Lists pending khotbahs
   ↓
3. Clicks "Lihat Khotbah" button
   - Navigates to gembala.khotbah.show(id)
   ↓
4. Reviews khotbah detail page
   - Sees transkrip_awal (read-only from admin)
   - Sees ringkasan_awal (read-only from admin)
   - Can edit transkrip_final (empty or copy of _awal)
   - Can edit ringkasan_final (empty or copy of _awal)
   - Can add/remove/edit ayat referensi
   ↓
5. Clicks "Simpan Perubahan"
   - POST/PUT to gembala.khotbah.update
   - Only transkrip_final, ringkasan_final, ayat_referensi updated
   - Status REMAINS "Revisi Gembala" (id=3)
   ↓
6. Redirects to gembala.khotbah.show with success message
   - Gembala can review saved changes
   - Can go back to dashboard
```

### Admin Review Flow

```
1. Admin logs in
2. Views admin.khotbah.show(id)
   - Left: transkrip_awal (from admin)
   - Right: transkrip_final (NOW POPULATED with gembala edits!)
   - Left: ringkasan_awal (from admin)
   - Right: ringkasan_final (NOW POPULATED with gembala edits!)
   ↓
3. Reviews gembala's work
   - Can see original vs. final side-by-side
   - Can edit metadata if needed (admin.khotbah.edit)
   ↓
4. Accepts and publishes
   - Clicks "Terima Revisi" → sets status to 4 (SIAP_PUBLISH)
   - Clicks "Publikasikan" → sets status to 5 (DIPUBLISH)
```

## Status IDs Reference

| ID | Name | Description | Role |
|---|---|---|---|
| 1 | DRAFT | Initial creation | Admin |
| 2 | EDIT_ADMIN | Admin editing metadata | Admin |
| 3 | REVISI_GEMBALA | Sent to gembala for validation | Gembala reviews here |
| 4 | SIAP_PUBLISH | Approved, ready to publish | Admin publishes |
| 5 | DIPUBLISH | Published to congregation | Jemaat can read |

## Key Design Decisions

### 1. **No Status Changes by Gembala**
- Gembala cannot change `id_status_khotbah`
- Status remains 3 (REVISI_GEMBALA) throughout validation
- Only Admin can advance status via publish buttons

### 2. **Separate from ValidationController**
- Created new `KhotbahController` in Gembala namespace
- Keeps full-page editing flow separate from modal-based validation
- Both can coexist; new flow is recommended

### 3. **Read-only Original Content**
- Transkrip_awal and ringkasan_awal are read-only
- Shows what admin submitted
- Gembala cannot accidentally lose original

### 4. **Ayat Referensi Editing**
- Gembala can add, remove, or change ayat referensi
- Uses same cascading API as admin page
- Changes sync to database via PUT request

### 5. **Simplified Dashboard**
- Removed accordion collapsible rows
- Direct "Lihat Khotbah" button takes to detail page
- Cleaner UX for navigation

## Permissions & Authorization

- Routes protected by `middleware(['auth', 'roles:gembala'])`
- Only Gembala users can access `/gembala/*` routes
- Update method could add check to prevent other users from editing others' khotbahs (optional enhancement)

## Data Flow

### Update Request Payload
```json
{
  "transkrip_final": "Isi transkrip yang sudah diedit gembala...",
  "ringkasan_final": "Ringkasan final yang sudah diedit gembala...",
  "ayat_referensi": [2, 5, 8]
}
```

### Database Changes
```sql
-- After gembala saves:
UPDATE khotbahs 
SET 
  transkrip_final = '...',
  ringkasan_final = '...',
  -- id_status_khotbah NOT CHANGED (remains 3)
WHERE id_khotbah = 123;

-- Ayat referensi synced (pivot table updated)
```

## Admin View Integration

**Admin already sees gembala edits** in `resources/views/admin/khotbah/show.blade.php`:
- Card header: "Transkrip Final (Gembala)" - shows `$khotbah->transkrip_final`
- Card header: "Ringkasan Final (Gembala)" - shows `$khotbah->ringkasan_final`
- Side-by-side comparison with admin versions
- Admin can accept/reject/publish from this page

## Testing Checklist

- [ ] Gembala login works
- [ ] Dashboard shows khotbahs with status=3
- [ ] "Lihat Khotbah" button navigates to show page
- [ ] Show page displays audio player correctly
- [ ] Transkrip awal/ringkasan awal are read-only
- [ ] Transkrip final/ringkasan final textareas are editable
- [ ] Can add new ayat referensi with cascading dropdowns
- [ ] Can remove ayat referensi with trash button
- [ ] "Simpan Perubahan" saves data and redirects
- [ ] Admin sees gembala's final edits on detail page
- [ ] Status remains 3 after gembala edits
- [ ] Admin can publish after reviewing

## API Endpoints

### For Cascade Selects
- `GET /gembala/api/ayat/pasal/{kitab}` - Get pasal list
- `GET /gembala/api/ayat/ayat/{kitab}/{pasal}` - Get ayat list

### Endpoint Response Examples

**GET /gembala/api/ayat/pasal/Matius**
```json
["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28"]
```

**GET /gembala/api/ayat/ayat/Matius/1**
```json
[
  {"id_ayat_referensi": 1, "ayat": "1", "firman": "Inilah silsilah Yesus Kristus, anak Daud..."},
  {"id_ayat_referensi": 2, "ayat": "2", "firman": "Abraham menjadi bapa Ishak..."},
  ...
]
```

## Future Enhancements

1. **Approval/Rejection Workflow**
   - Add decision buttons (Setuju/Tolak) separate from save
   - Track approval state in riwayat_validasi

2. **Comments/Notes**
   - Allow gembala to leave notes for admin
   - Track feedback history

3. **Parallel Editing**
   - Lock mechanism to prevent simultaneous edits
   - Version history for track changes

4. **Email Notifications**
   - Notify admin when gembala saves
   - Notify gembala when admin publishes

5. **Audit Trail**
   - Log all changes by timestamp and user
   - Show who changed what and when
