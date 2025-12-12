# Gembala Dashboard Fix Summary

## Problem
Admin clicks "Kirim ke Gembala" but khotbahs never appear in gembala dashboard, resulting in:
- "Menunggu Validasi" count always shows 0
- Empty pending khotbah table
- Gembala cannot see transkrip_awal and ringkasan_awal content

## Root Causes
1. **Status ID Mismatch**: `sendToGembala()` was setting status to `SIAP_PUBLISH` (4) instead of `REVISI_GEMBALA` (3)
2. **Wrong Query Filter**: Dashboard queries used old status names (e.g., "Menunggu Gembala") instead of status IDs
3. **Missing Display Fields**: Dashboard view didn't display transkrip_awal and ringkasan_awal for gembala review

## Status Flow (Canonical)
```
1. DRAFT             → Initial creation
2. EDIT_ADMIN        → Admin editing metadata
3. REVISI_GEMBALA    ← Admin sends here (this was broken)
4. SIAP_PUBLISH      → Gembala approves
5. DIPUBLISH         → Published to congregation
```

## Fixes Applied

### 1. Fixed sendToGembala Status ID
**File**: `backend-ukkp/app/Http/Controllers/Admin/AdminKhotbahController.php` (line 320)

**Before**:
```php
$updateData['id_status_khotbah'] = \App\Models\StatusKhotbah::SIAP_PUBLISH;
```

**After**:
```php
$updateData['id_status_khotbah'] = \App\Models\StatusKhotbah::REVISI_GEMBALA;
```

### 2. Updated Gembala Dashboard Queries
**File**: `backend-ukkp/app/Http/Controllers/DashboardController.php` (method: `gembala()`)

**Before**:
```php
$menungguValidasi = Khotbah::whereHas('statusKhotbah', function($q) {
    $q->where('nama_status', 'Menunggu Gembala');
})->count();

$pendingKhotbah = Khotbah::with('statusKhotbah')
    ->whereHas('statusKhotbah', function($q) {
        $q->where('nama_status', 'Menunggu Gembala');
    })
    ->orderByDesc('tanggal_khotbah')
    ->limit(10)
    ->get();
```

**After**:
```php
$menungguValidasi = Khotbah::where('id_status_khotbah', StatusKhotbah::REVISI_GEMBALA)->count();

$pendingKhotbah = Khotbah::with('statusKhotbah')
    ->where('id_status_khotbah', StatusKhotbah::REVISI_GEMBALA)
    ->orderByDesc('tanggal_khotbah')
    ->limit(10)
    ->get();
```

### 3. Enhanced Gembala Dashboard View
**File**: `backend-ukkp/resources/views/gembala/dashboard.blade.php`

**Changes**:
- Added collapsible detail rows showing transkrip_awal and ringkasan_awal
- Added chevron icon for expanding/collapsing details
- Displays both transkrip and ringkasan in expandable section (max-height: 200px with scrolling)
- Updated status label from "Menunggu Gembala" to "Revisi Gembala"
- Added responsive column widths for better layout

**New HTML Structure**:
```blade
<tr>
  <td><button class="btn btn-sm btn-link" data-bs-toggle="collapse">
    <svg>chevron-down icon</svg></button></td>
  <td><strong>{{ $k->judul }}</strong></td>
  <td>{{ $k->nama_pengkhotbah }}</td>
  <td>{{ $k->tanggal_khotbah }}</td>
  <td><button onclick="openValidationModal">Validasi</button></td>
</tr>
<tr class="collapse" id="details-{{ $k->id_khotbah }}">
  <td colspan="5">
    <div class="p-3">
      <div class="row">
        <div class="col-md-6">
          <h6>Transkrip Awal</h6>
          <div class="bg-light p-2 rounded">{{ $k->transkrip_awal }}</div>
        </div>
        <div class="col-md-6">
          <h6>Ringkasan Awal</h6>
          <div class="bg-light p-2 rounded">{{ $k->ringkasan_awal }}</div>
        </div>
      </div>
    </div>
  </td>
</tr>
```

## Expected Behavior After Fix

### Workflow
1. Admin views khotbah in admin dashboard
2. Admin clicks "Kirim ke Gembala"
3. Status changes to `REVISI_GEMBALA` (id_status_khotbah = 3)
4. Gembala refreshes dashboard
5. "Menunggu Validasi" counter increments
6. Khotbah appears in pending list with transkrip_awal and ringkasan_awal
7. Gembala can expand row to review content
8. Gembala clicks "Validasi" to approve or request edits

### KPI Updates
- **"Menunggu Validasi" counter**: Now shows actual count of status=3 khotbahs
- **"Khotbah Menunggu Validasi" table**: Now populated with correct status filter
- **Content visibility**: Gembala can see transkrip_awal and ringkasan_awal before validating

## Testing Checklist
- [ ] Admin sends khotbah to gembala (button click)
- [ ] Check database: khotbah.id_status_khotbah = 3
- [ ] Refresh gembala dashboard
- [ ] Verify "Menunggu Validasi" counter increased
- [ ] Verify khotbah appears in pending list
- [ ] Click chevron to expand and see transkrip/ringkasan
- [ ] Click "Validasi" button to open validation modal

## Database References
- **StatusKhotbah model**: `backend-ukkp/app/Models/StatusKhotbah.php`
  - Constants: DRAFT=1, EDIT_ADMIN=2, REVISI_GEMBALA=3, SIAP_PUBLISH=4, DIPUBLISH=5
  - Timestamps disabled: `public $timestamps = false;`

- **Khotbah model**: `backend-ukkp/app/Models/Khotbah.php`
  - Foreign key: `id_status_khotbah` references status_khotbahs.id_status_khotbah

## Files Modified
1. ✅ backend-ukkp/app/Http/Controllers/Admin/AdminKhotbahController.php
2. ✅ backend-ukkp/app/Http/Controllers/DashboardController.php
3. ✅ backend-ukkp/resources/views/gembala/dashboard.blade.php
