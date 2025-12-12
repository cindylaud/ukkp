# Gembala Validation Feature - Code Changes Summary

## Files Created (New)

### 1. Controller: Gembala/KhotbahController.php
**Path**: `backend-ukkp/app/Http/Controllers/Gembala/KhotbahController.php`
**Status**: ✅ CREATED (NEW FILE)
**Size**: ~220 lines
**Key Methods**:
- `show(Khotbah $khotbah)` - Lines 14-58
- `update(Request $request, Khotbah $khotbah)` - Lines 65-103
- `getPasal($kitab)` - Lines 110-118
- `getAyat($kitab, $pasal)` - Lines 126-132

### 2. View: gembala/khotbah/show.blade.php
**Path**: `backend-ukkp/resources/views/gembala/khotbah/show.blade.php`
**Status**: ✅ CREATED (NEW FILE)
**Size**: ~350 lines
**Sections**:
- Header & navigation (lines 1-12)
- Error/success alerts (lines 14-30)
- Informasi khotbah card (lines 32-95)
- Transkrip section (lines 97-126)
- Ringkasan section (lines 128-157)
- Ayat referensi section (lines 159-217)
- Action buttons (lines 219-226)
- Styles (push styles) (lines 228-235)
- JavaScript (push scripts) (lines 237-350)

## Files Modified (Updated)

### 1. Routes: routes/web.php
**Path**: `backend-ukkp/routes/web.php`
**Status**: ✅ UPDATED
**Changes**:
- Lines 130-143: Updated Gembala routes group
- Added: `gembala.khotbah.show` route (GET)
- Added: `gembala.khotbah.update` route (PUT)
- Added: API routes for cascade select
- Kept: Legacy validation routes for backward compatibility

**Diff Preview**:
```diff
  // Gembala Routes
  Route::middleware(['auth', 'roles:gembala'])->prefix('gembala')->name('gembala.')->group(function () {
      Route::get('/dashboard', [DashboardController::class, 'gembala'])->name('dashboard');
      
+     // Khotbah detail & validation (for gembala to review and edit final versions)
+     Route::get('/khotbah/{khotbah}', [KhotbahController::class, 'show'])->name('khotbah.show');
+     Route::put('/khotbah/{khotbah}', [KhotbahController::class, 'update'])->name('khotbah.update');
+     
+     // Legacy: Validasi khotbah (modal-based)
-     // Validasi khotbah
      Route::get('/validate/{khotbah}', [ValidationController::class, 'show'])->name('validate.show');
      Route::post('/validate/{khotbah}', [ValidationController::class, 'store'])->name('validate.store');
      
+     // API untuk ayat referensi (used by both ValidationController and KhotbahController)
-     // API untuk ayat referensi
-     Route::get('/api/ayat/pasal/{kitab}', [ValidationController::class, 'getPasal'])->name('api.ayat.pasal');
-     Route::get('/api/ayat/ayat/{kitab}/{pasal}', [ValidationController::class, 'getAyat'])->name('api.ayat.ayat');
+     Route::get('/api/ayat/pasal/{kitab}', [KhotbahController::class, 'getPasal'])->name('api.ayat.pasal');
+     Route::get('/api/ayat/ayat/{kitab}/{pasal}', [KhotbahController::class, 'getAyat'])->name('api.ayat.ayat');
  });
```

### 2. Dashboard: resources/views/gembala/dashboard.blade.php
**Path**: `backend-ukkp/resources/views/gembala/dashboard.blade.php`
**Status**: ✅ UPDATED
**Changes**:
- Lines 70-83: Updated table header
  - Removed: 1st column for expand button (was width:5%)
  - Updated: Table header widths (30% | 25% | 20% | 25%)
- Lines 84-104: Updated table body
  - Removed: Expand button and collapse icon
  - Changed: "Validasi" button → "Lihat Khotbah" link button
  - Updated: Link to `route('gembala.khotbah.show', $k->id_khotbah)`
  - Removed: Collapsible accordion rows (previously showed transkrip/ringkasan inline)

**Diff Preview**:
```diff
  <div class="card mt-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Khotbah Menunggu Validasi</h5>
      <small class="text-muted">Status: Revisi Gembala</small>
    </div>
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead>
          <tr>
-           <th style="width:5%"></th>
-           <th style="width:25%">Judul</th>
-           <th style="width:20%">Pengkhotbah</th>
-           <th style="width:15%">Tanggal</th>
-           <th style="width:35%">Aksi</th>
+           <th style="width:30%">Judul</th>
+           <th style="width:25%">Pengkhotbah</th>
+           <th style="width:20%">Tanggal</th>
+           <th style="width:25%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse(($pendingKhotbah ?? []) as $k)
            <tr>
-             <td>
-               <button class="btn btn-sm btn-link" type="button" data-bs-toggle="collapse" ...>
-                 <svg>chevron-down icon</svg>
-               </button>
-             </td>
              <td><strong>{{ $k->judul }}</strong></td>
              <td class="text-muted">{{ $k->nama_pengkhotbah }}</td>
              <td class="text-muted">{{ optional($k->tanggal_khotbah)->format('d M Y') }}</td>
              <td>
-               <button class="btn btn-sm btn-primary" onclick="openValidationModal({{ $k->id_khotbah }})">Validasi</button>
+               <a href="{{ route('gembala.khotbah.show', $k->id_khotbah) }}" class="btn btn-sm btn-primary">
+                 <i class="fas fa-eye"></i> Lihat Khotbah
+               </a>
              </td>
            </tr>
-           <tr class="collapse" id="details-{{ $k->id_khotbah }}">
-             ... accordion content ...
-           </tr>
          @empty
-           <td colspan="5" class="text-muted">Tidak ada khotbah yang menunggu validasi.</td>
+           <td colspan="4" class="text-muted">Tidak ada khotbah yang menunggu validasi.</td>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
```

## Files NOT Modified (But Relevant)

### 1. Admin Detail View: resources/views/admin/khotbah/show.blade.php
**Status**: ℹ️ NOT MODIFIED (Already shows transkrip_final and ringkasan_final)
**Lines 149-176**: Displays both transkrip versions (awal + final)
**Lines 181-206**: Displays both ringkasan versions (awal + final)
**Why**: Admin page already had the UI to display gembala's edits

### 2. Admin Edit View: resources/views/admin/khotbah/edit.blade.php
**Status**: ℹ️ NOT MODIFIED (No changes needed)
**Why**: Admin still edits transkrip_awal/ringkasan_awal, not the final versions

### 3. Dashboard Controller: app/Http/Controllers/DashboardController.php
**Status**: ℹ️ NOT MODIFIED (Query already correct from previous fix)
**Lines 31-50**: Already queries by status ID 3 (REVISI_GEMBALA)
**Why**: Fixed in previous gembala dashboard visibility issue

### 4. Validation Controller: app/Http/Controllers/Gembala/ValidationController.php
**Status**: ℹ️ NOT MODIFIED (Kept for backward compatibility)
**Why**: Legacy modal-based validation still exists, new page flow preferred

## Code Snippets Reference

### Controller: show() Method
```php
public function show(Khotbah $khotbah)
{
    $khotbah->load(['ayatReferensis', 'statusKhotbah', 'topiks']);
    
    // Generate signed URL for GCS audio
    $audioUrl = null;
    try {
        if (!empty($khotbah->audio_file)) {
            if (str_starts_with($khotbah->audio_file, 'gs://')) {
                // GCS logic...
            }
        }
    } catch (\Throwable $e) {
        \Log::warning('GCS signed URL error: ' . $e->getMessage());
    }

    // Prepare cascade select data
    $kitabs = AyatReferensi::select('kitab')->distinct()->orderBy('kitab')->pluck('kitab');
    
    $pasalList = [];
    foreach ($kitabs as $kitab) {
        $pasalList[$kitab] = AyatReferensi::where('kitab', $kitab)
            ->distinct()
            ->orderByRaw('CAST(pasal AS UNSIGNED)')
            ->pluck('pasal');
    }

    return view('gembala.khotbah.show', compact(
        'khotbah', 'audioUrl', 'kitabs', 'pasalList', 'ayatList'
    ));
}
```

### Controller: update() Method
```php
public function update(Request $request, Khotbah $khotbah)
{
    $validated = $request->validate([
        'transkrip_final' => 'nullable|string',
        'ringkasan_final' => 'nullable|string',
        'ayat_referensi' => 'nullable|array',
        'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi'
    ]);

    // ONLY update final versions
    $updateData = [];
    if (!empty($validated['transkrip_final'])) {
        $updateData['transkrip_final'] = $validated['transkrip_final'];
    }
    if (!empty($validated['ringkasan_final'])) {
        $updateData['ringkasan_final'] = $validated['ringkasan_final'];
    }

    if (!empty($updateData)) {
        $khotbah->update($updateData); // Does NOT include id_status_khotbah
    }

    // Sync ayat referensi
    if (isset($validated['ayat_referensi'])) {
        $khotbah->ayatReferensis()->sync($validated['ayat_referensi']);
    }

    return $request->wantsJson() 
        ? response()->json(['success' => true, 'message' => 'Perubahan berhasil disimpan.'])
        : redirect()->route('gembala.khotbah.show', $khotbah)->with('success', '...');
}
```

### View: Cascade Select JavaScript
```javascript
// Load pasal when kitab changes
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('kitab-select')) {
        const kitab = e.target.value;
        const rowId = e.target.dataset.rowId;
        
        if (!kitab) {
            pasalSelect.disabled = true;
            return;
        }

        axios.get('{{ route("gembala.api.ayat.pasal", ":kitab") }}'.replace(':kitab', kitab))
            .then(response => {
                const pasals = response.data;
                pasalSelect.innerHTML = '<option value="">Pilih Pasal</option>';
                pasals.forEach(pasal => {
                    const option = document.createElement('option');
                    option.value = pasal;
                    option.textContent = pasal;
                    pasalSelect.appendChild(option);
                });
                pasalSelect.disabled = false;
            });
    }
});
```

## Import Statements (New Controller)

```php
<?php

namespace App\Http\Controllers\Gembala;

use App\Http\Controllers\Controller;
use App\Models\Khotbah;
use App\Models\AyatReferensi;
use Illuminate\Http\Request;
use Google\Cloud\Storage\StorageClient;
```

## Route Names Reference

| Method | Route Name | URL | Purpose |
|---|---|---|---|
| GET | `gembala.khotbah.show` | `/gembala/khotbah/{id}` | Display detail page |
| PUT | `gembala.khotbah.update` | `/gembala/khotbah/{id}` | Save changes |
| GET | `gembala.api.ayat.pasal` | `/gembala/api/ayat/pasal/{kitab}` | API for cascade |
| GET | `gembala.api.ayat.ayat` | `/gembala/api/ayat/ayat/{kitab}/{pasal}` | API for cascade |

## Blade Template Variables

### From show() Controller Method:
```php
$khotbah        // Khotbah model with relationships loaded
$audioUrl       // Signed GCS URL or local path
$kitabs         // Collection of kitab names
$pasalList      // Array of pasal grouped by kitab
$ayatList       // Array of ayat grouped by kitab→pasal
```

### In show.blade.php:
```blade
$khotbah->judul
$khotbah->nama_pengkhotbah
$khotbah->tanggal_khotbah
$khotbah->estimasi
$khotbah->statusKhotbah->nama_status
$khotbah->transkrip_awal      // readonly
$khotbah->transkrip_final     // editable
$khotbah->ringkasan_awal      // readonly
$khotbah->ringkasan_final     // editable
$khotbah->ayatReferensis      // foreach loop
$audioUrl                      // player src
```

## HTML Form Data Structure

### Form Submission (PUT to gembala.khotbah.update)
```html
<form method="POST" action="/gembala/khotbah/123">
    @csrf
    @method('PUT')
    
    <textarea name="transkrip_final">...</textarea>
    <textarea name="ringkasan_final">...</textarea>
    
    <select name="ayat_referensi[]" multiple>
        <option value="1">Matius 1:1</option>
        <option value="2" selected>Matius 1:2</option>
        <option value="5" selected>Matius 2:1</option>
    </select>
    
    <button type="submit">Simpan Perubahan</button>
</form>
```

### Request Payload
```json
{
    "transkrip_final": "Transkrip yang sudah diedit...",
    "ringkasan_final": "Ringkasan yang sudah diedit...",
    "ayat_referensi": [1, 2, 5]
}
```

## CSS Classes Used

- `.form-control` - Bootstrap form input
- `.form-select` - Bootstrap dropdown
- `.form-select-sm` - Small dropdown
- `.btn` - Bootstrap button
- `.btn-primary` - Primary button
- `.btn-outline-secondary` - Secondary button
- `.badge` - Status badge
- `.card` - Card container
- `.card-header` - Card header
- `.card-body` - Card body
- `.table` - Table styling
- `.table-sm` - Small table
- `.table-responsive` - Responsive wrapper
- `.collapse` - Collapsible element (now removed)
- `.row`, `.col-md-*` - Bootstrap grid

## JavaScript Libraries Used

- **Axios** - AJAX HTTP client for cascade selects
- **Bootstrap 5** - UI components (modals, dropdowns, alerts)
- **FontAwesome** - Icons (eye icon for button, trash icon for delete)
- **Vanilla JS** - Event listeners for dynamic rows

## Data Validation (Laravel)

**In Controller**:
```php
$request->validate([
    'transkrip_final' => 'nullable|string',
    'ringkasan_final' => 'nullable|string',
    'ayat_referensi' => 'nullable|array',
    'ayat_referensi.*' => 'exists:ayat_referensis,id_ayat_referensi'
]);
```

**In View** (Error Display):
```blade
@error('transkrip_final')
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
```

---

## Summary Statistics

| Metric | Value |
|---|---|
| New Files | 2 (Controller + View) |
| Modified Files | 2 (Routes + Dashboard) |
| Total Lines Added | ~570 lines |
| Total Lines Modified | ~50 lines |
| New Routes | 4 (1 show, 1 update, 2 API) |
| New Methods | 4 (show, update, getPasal, getAyat) |
| JavaScript: Axios calls | 2 (cascade load) |
| Form Submissions | 1 (PUT update) |
| Database Tables Used | 3 (khotbahs, ayat_referensi, khotbah_ayat_referensi) |
| Status IDs Touched | 1 (stay at 3 - REVISI_GEMBALA) |

---

**Created**: 2025-12-12
**Version**: 1.0
**Status**: ✅ Complete
