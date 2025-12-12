# Gembala Validation Feature - Quick Reference

## File Overview

### 1. **Controller** 
📁 `backend-ukkp/app/Http/Controllers/Gembala/KhotbahController.php`

**Key Methods**:
- `show($khotbah)` - Display detail page with read-only originals + editable finals
- `update($request, $khotbah)` - Save transkrip_final, ringkasan_final, ayat_referensi ONLY
- `getPasal($kitab)` - API for cascade select (kitab → pasal)
- `getAyat($kitab, $pasal)` - API for cascade select (pasal → ayat)

**Critical Rule**: NO `id_status_khotbah` modification in update()

### 2. **Gembala Detail View**
📁 `backend-ukkp/resources/views/gembala/khotbah/show.blade.php`

**Layout**:
```
Header: Validasi Khotbah | [Kembali]
├─ Info Card (read-only)
│  ├─ Judul, Pengkhotbah, Tanggal, Durasi, Status, Audio
├─ Transkrip Section (2 columns)
│  ├─ Left: Transkrip Awal (read-only)
│  └─ Right: Transkrip Final (editable textarea)
├─ Ringkasan Section (2 columns)
│  ├─ Left: Ringkasan Awal (read-only)
│  └─ Right: Ringkasan Final (editable textarea)
├─ Ayat Referensi Section
│  ├─ Existing ayat rows (with remove buttons)
│  ├─ Cascading dropdowns: Kitab → Pasal → Ayat
│  └─ [+ Tambah Ayat Referensi]
└─ [Batal] [Simpan Perubahan]
```

### 3. **Updated Dashboard**
📁 `backend-ukkp/resources/views/gembala/dashboard.blade.php`

**Changes**:
- ❌ Removed: Collapsible accordion rows (chevron button)
- ❌ Removed: Inline transkrip_awal/ringkasan_awal display
- ✅ Added: "Lihat Khotbah" button → `route('gembala.khotbah.show')`
- ✅ Simplified table: Judul | Pengkhotbah | Tanggal | [Lihat Khotbah]

### 4. **Updated Routes**
📁 `backend-ukkp/routes/web.php`

**New Routes**:
```php
Route::middleware(['auth', 'roles:gembala'])->prefix('gembala')->name('gembala.')->group(function () {
    // New routes
    Route::get('/khotbah/{khotbah}', [KhotbahController::class, 'show'])->name('khotbah.show');
    Route::put('/khotbah/{khotbah}', [KhotbahController::class, 'update'])->name('khotbah.update');
    
    // API
    Route::get('/api/ayat/pasal/{kitab}', [KhotbahController::class, 'getPasal'])->name('api.ayat.pasal');
    Route::get('/api/ayat/ayat/{kitab}/{pasal}', [KhotbahController::class, 'getAyat'])->name('api.ayat.ayat');
    
    // Legacy (kept for backward compatibility)
    Route::get('/validate/{khotbah}', [ValidationController::class, 'show'])->name('validate.show');
    Route::post('/validate/{khotbah}', [ValidationController::class, 'store'])->name('validate.store');
});
```

## Data Flow Diagram

```
┌─────────────────────────────────────────────────────────┐
│              Gembala Dashboard                          │
│  Shows: Khotbah dengan status = 3 (REVISI_GEMBALA)    │
│  Button: "Lihat Khotbah" → gembala.khotbah.show(id)   │
└─────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────┐
│         Gembala Detail Page: show.blade.php             │
│  - Display: transkrip_awal (read-only)                 │
│  - Edit: transkrip_final (textarea)                    │
│  - Display: ringkasan_awal (read-only)                │
│  - Edit: ringkasan_final (textarea)                   │
│  - Edit: ayat_referensi (cascading select + add/del)  │
│  Button: "Simpan Perubahan" → PUT /gembala/khotbah/{id}
└─────────────────────────────────────────────────────────┘
                          ↓ PUT Request
┌─────────────────────────────────────────────────────────┐
│      KhotbahController::update($request, $khotbah)     │
│  1. Validate: transkrip_final, ringkasan_final, ayat   │
│  2. Update ONLY: transkrip_final, ringkasan_final      │
│  3. Sync: ayat_referensi relationship                  │
│  4. ❌ DO NOT touch id_status_khotbah                  │
│  5. Redirect: gembala.khotbah.show with success       │
└─────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────┐
│              Database Updated                           │
│  khotbahs table:                                        │
│  - transkrip_final = gembala's version                 │
│  - ringkasan_final = gembala's version                 │
│  - id_status_khotbah = 3 (UNCHANGED)                   │
│                                                         │
│  khotbah_ayat_referensi pivot:                         │
│  - synced with gembala's selections                    │
└─────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────┐
│           Admin Detail Page (show.blade.php)            │
│  - Left: transkrip_awal (from admin)                   │
│  - Right: transkrip_final (NOW HAS GEMBALA VERSION!)  │
│  - Left: ringkasan_awal (from admin)                  │
│  - Right: ringkasan_final (NOW HAS GEMBALA VERSION!)  │
│  - Can compare and decide: accept or request revision  │
│  Buttons:                                               │
│  - "Edit" → admin.khotbah.edit (if need to change)    │
│  - "Terima Revisi" → status = 4 (SIAP_PUBLISH)        │
│  - "Publikasikan" → status = 5 (DIPUBLISH)            │
└─────────────────────────────────────────────────────────┘
```

## Key Features Summary

### Gembala Can:
✅ View khotbah details (read-only info)
✅ Read transkrip_awal from admin
✅ Create/Edit transkrip_final  
✅ Read ringkasan_awal from admin
✅ Create/Edit ringkasan_final
✅ Add/Remove/Edit ayat referensi
✅ Save all changes

### Gembala CANNOT:
❌ Modify basic info (judul, pengkhotbah, tanggal)
❌ Change audio file
❌ Change khotbah status
❌ Publish khotbah
❌ Delete khotbah

### Admin Still Can:
✅ See gembala's edits (transkrip_final, ringkasan_final)
✅ Review side-by-side: original vs. final
✅ Edit metadata again if needed (admin.khotbah.edit)
✅ Accept edits and publish
✅ Reject and request new revision

## Database Relationships

```
khotbahs table:
├─ id_khotbah (PK)
├─ judul
├─ nama_pengkhotbah
├─ tanggal_khotbah
├─ audio_file
├─ transkrip_awal (set by admin)
├─ transkrip_final (edited by gembala)
├─ ringkasan_awal (set by admin)
├─ ringkasan_final (edited by gembala)
├─ id_status_khotbah (NEVER changed by gembala!)
└─ ... other fields

khotbah_ayat_referensi pivot table:
├─ id_khotbah
├─ id_ayat_referensi (synced by gembala)
```

## Status Transitions

```
Draft (1)
  ↓ [Admin creates & uploads]
Edit_Admin (2)
  ↓ [Admin sends to gembala]
Revisi_Gembala (3) ← Gembala Works Here
  ↓ [Gembala saves edits, admin accepts]
Siap_Publish (4)
  ↓ [Admin publishes]
Dipublish (5) ← Jemaat can read
```

**Gembala's Role**: Work entirely at status 3 (REVISI_GEMBALA)

## Testing Scenarios

### Scenario 1: Gembala Reviews & Edits
```
1. Gembala dashboard shows 1 khotbah (status=3)
2. Click "Lihat Khotbah"
3. See transkrip_awal + ringkasan_awal (from admin)
4. Edit transkrip_final textarea
5. Edit ringkasan_final textarea
6. Add 2 new ayat referensi via dropdown
7. Click "Simpan Perubahan"
8. ✅ Redirect to show page with success message
9. ✅ Changes saved to database
10. ✅ Status still = 3
```

### Scenario 2: Admin Reviews Gembala's Work
```
1. Admin logs in
2. Views admin.khotbah.show(id)
3. ✅ Left side shows transkrip_awal (original)
4. ✅ Right side shows transkrip_final (gembala's version)
5. ✅ Left side shows ringkasan_awal (original)
6. ✅ Right side shows ringkasan_final (gembala's version)
7. Compares both versions
8. Clicks "Terima Revisi" → status → 4 (SIAP_PUBLISH)
9. Clicks "Publikasikan" → status → 5 (DIPUBLISH)
```

### Scenario 3: Cascade Selects Work
```
1. On Gembala detail page
2. Select Kitab: "Matius"
   - API: GET /gembala/api/ayat/pasal/Matius → [1,2,3,...,28]
   - Pasal dropdown populated
3. Select Pasal: "5"
   - API: GET /gembala/api/ayat/ayat/Matius/5 → [{id,ayat,firman}...]
   - Ayat dropdown populated
4. Select Ayat: "1"
   - Form value set to ayat_referensi[] = 123 (id)
5. Click "Tambah Ayat Referensi"
   - New row appears with empty cascades
6. Fill new row with Matius 6:9
7. Click "Simpan Perubahan"
   - POST: ayat_referensi = [123, 456]
   - Synced: khotbah.ayatReferensis()->sync([123, 456])
```

## Important Notes

1. **Status Immutability**: The `update()` method MUST NOT touch `id_status_khotbah`. It should remain 3 (REVISI_GEMBALA) throughout Gembala's editing phase.

2. **Validation**: Both transkrip_final and ringkasan_final are nullable - Gembala can leave them empty if only editing ayat referensi.

3. **Audio Access**: Signed GCS URL generated on-the-fly for audio playback (1-hour expiry).

4. **Backward Compatibility**: Old validation modal route (`/validate/{khotbah}`) kept for backward compatibility. New full-page flow is preferred.

5. **Admin Visibility**: Admin can see Gembala's edits in the detail page - this is intentional for review workflow.

## Troubleshooting

### Issue: "Lihat Khotbah" button not working
**Check**: Route imported correctly in web.php, Gembala has proper role middleware

### Issue: Cascade dropdowns empty
**Check**: AyatReferensi table has data, API endpoints returning data (use browser DevTools Network tab)

### Issue: Gembala sees "No Khotbah" on dashboard
**Check**: Database has khotbahs with `id_status_khotbah = 3`, DashboardController query correct

### Issue: Admin doesn't see gembala's edits
**Check**: Gembala actually saved changes (check database), transkrip_final/ringkasan_final fields populated

### Issue: Status changed after Gembala save
**Check**: update() method, ensure NOT calling status change code, check for any hooks/observers
