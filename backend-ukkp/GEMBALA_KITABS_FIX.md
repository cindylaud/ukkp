# Fix: Gembala Khotbah Show - Undefined Variable $kitabs

## 🐛 Problem
- **Error:** Undefined variable `$kitabs` in `resources/views/gembala/khotbah/show.blade.php` line ~178
- **Root Cause:** Tables `kitabs`, `pasals`, `ayats` were DELETED; all data now sourced from `ayat_referensis`
- **Impact:** Gembala couldn't access khotbah detail page to review/validate sermons

## ✅ Solution Implemented

### 1. Controller Update: `app/Http/Controllers/Gembala/KhotbahController.php`

**A. Updated `show()` method:**
- Builds `$kitabOptions` from `ayat_referensis` table
- Orders kitab by canonical Bible order (PL → PB) using `config/alkitab.php` mapping
- Returns array with `nama` (code) and `nama_lengkap` (full name)

```php
// Get unique kitab list from ayat_referensis for dropdown
$kitabOrder = array_keys($kitabMapping);
$kitabsRaw = AyatReferensi::select('kitab')
    ->distinct()
    ->get()
    ->pluck('kitab')
    ->toArray();

// Sort by canonical order
usort($kitabsRaw, function($a, $b) use ($kitabOrder) {
    $posA = array_search($a, $kitabOrder);
    $posB = array_search($b, $kitabOrder);
    if ($posA === false) $posA = 9999;
    if ($posB === false) $posB = 9999;
    return $posA - $posB;
});

// Build kitabOptions with code and full name
$kitabOptions = collect($kitabsRaw)->map(function($kitabCode) use ($kitabMapping) {
    return [
        'nama' => $kitabCode,  // e.g., "Yoh"
        'nama_lengkap' => $kitabMapping[$kitabCode] ?? $kitabCode  // e.g., "Yohanes"
    ];
});
```

**B. Added AJAX Endpoints:**
- `getPasal($kitab)` - Returns list of pasal (chapters) for selected kitab
- `getAyat($kitab, $pasal)` - Returns list of ayat (verses) for selected kitab & pasal

```php
public function getPasal($kitab)
{
    $pasalList = AyatReferensi::where('kitab', $kitab)
        ->distinct()
        ->pluck('pasal')
        ->sort()
        ->values();
    return response()->json($pasalList);
}

public function getAyat($kitab, $pasal)
{
    $ayatList = AyatReferensi::where('kitab', $kitab)
        ->where('pasal', $pasal)
        ->orderBy('ayat')
        ->get(['id_ayat_referensi', 'ayat', 'firman']);
    return response()->json($ayatList);
}
```

### 2. View Update: `resources/views/gembala/khotbah/show.blade.php`

**Changed:**
```blade
{{-- OLD: BROKEN --}}
@foreach($kitabs as $kitab)
    <option value="{{ $kitab->nama }}">{{ $kitab->nama_lengkap }}</option>
@endforeach

{{-- NEW: WORKING --}}
@if(isset($kitabOptions) && $kitabOptions->count() > 0)
    @foreach($kitabOptions as $kitab)
        <option value="{{ $kitab['nama'] }}">{{ $kitab['nama_lengkap'] }}</option>
    @endforeach
@else
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> 
        Data ayat referensi belum tersedia. Silakan hubungi administrator.
    </div>
@endif
```

### 3. Routes (Already Configured)

Routes in `routes/web.php` correctly point to `Gembala\KhotbahController`:

```php
Route::get('/api/ayat/pasal/{kitab}', 
    [\App\Http\Controllers\Gembala\KhotbahController::class, 'getPasal'])
    ->name('api.ayat.pasal');

Route::get('/api/ayat/ayat/{kitab}/{pasal}', 
    [\App\Http\Controllers\Gembala\KhotbahController::class, 'getAyat'])
    ->name('api.ayat.ayat');
```

**Note:** JavaScript also uses `/api/alkitab/pasal` and `/api/alkitab/ayat` from `Api\AlkitabController`, which correctly uses `AyatReferensi` model.

## 📊 Data Flow

### Kitab Dropdown Population:
1. Controller queries: `AyatReferensi::select('kitab')->distinct()`
2. Sorts by canonical order using `config/alkitab.php` mapping
3. Maps to `['nama' => 'Yoh', 'nama_lengkap' => 'Yohanes']`
4. Passes `$kitabOptions` to view
5. View loops and displays: `<option value="Yoh">Yohanes</option>`

### Cascading Dropdowns (AJAX):
1. User selects Kitab → JS calls `/api/alkitab/pasal?kitab=Yoh`
2. Returns: `[1, 2, 3, ..., 21]`
3. User selects Pasal → JS calls `/api/alkitab/ayat?kitab=Yoh&pasal=3`
4. Returns: `[1, 2, 3, ..., 36]`
5. User previews → JS calls `/api/alkitab/firman?kitab=Yoh&pasal=3&ayat_mulai=16&ayat_selesai=16`
6. Returns full verse text for display

## 🎯 Features

✅ **Single Source of Truth:** All data from `ayat_referensis` table
✅ **Canonical Ordering:** Kejadian → Maleakhi → Matius → Wahyu
✅ **Full Names:** Displays "1 Yohanes" instead of "1Yo"
✅ **Fallback Message:** Shows alert if `ayat_referensis` is empty
✅ **No Breaking Changes:** Existing AJAX endpoints still work

## 📁 Files Modified

1. `app/Http/Controllers/Gembala/KhotbahController.php`
   - Updated `show()` method (lines 22-80)
   - Added `getPasal()` method
   - Added `getAyat()` method

2. `resources/views/gembala/khotbah/show.blade.php`
   - Replaced `$kitabs` with `$kitabOptions` (line ~178)
   - Added `@if` check and fallback alert (line ~213)

## 🧪 Testing Checklist

```bash
# 1. Access gembala khotbah detail page
# URL: http://localhost:8000/gembala/khotbah/{id}
✓ Page loads without "Undefined variable $kitabs" error
✓ Kitab dropdown shows full names (e.g., "Yohanes", not "Yoh")
✓ Kitab list ordered: Kejadian → Wahyu

# 2. Test cascading dropdowns
✓ Select kitab → Pasal dropdown populates
✓ Select pasal → Ayat Mulai dropdown populates
✓ Select ayat range → Preview button enabled
✓ Click Preview → Verse text displays

# 3. Test fallback
✓ If ayat_referensis empty → Shows warning alert
✓ Alert text: "Data ayat referensi belum tersedia. Silakan hubungi administrator."
```

## 🔧 Config Reference

**Kitab Mapping:** `config/alkitab.php`
- Maps short codes to full names: `'Yoh' => 'Yohanes'`
- Defines canonical order (PL then PB)
- Used for:
  - Sorting dropdown
  - Display labels
  - Ayat reference formatting

## 🚀 Next Steps

1. **Test on actual data:**
   - Ensure `ayat_referensis` table has data
   - Verify kitab codes match `config/alkitab.php` mapping

2. **Check admin views:**
   - Search for any remaining `$kitabs` references
   - Update if found (though grep shows none)

3. **Performance optimization (optional):**
   - Cache `$kitabOptions` if dropdown data is static
   - Add index on `ayat_referensis.kitab` column

## 📝 Notes

- **No new tables created:** Uses existing `ayat_referensis`
- **No breaking changes:** Existing AJAX endpoints still work
- **Backward compatible:** Old route names preserved
- **Mobile responsive:** Bootstrap dropdown works on all devices

## 🎓 Why This Works

Before: View expected `$kitabs` collection from deleted `kitabs` table
- Controller didn't pass any kitab data
- View crashed with "Undefined variable"

After: Controller builds `$kitabOptions` from `ayat_referensis`
- Queries single source of truth
- Orders by canonical Bible sequence  
- View receives proper data structure
- Dropdown displays full kitab names

**Result:** Gembala can now access khotbah detail page and add ayat references! ✅
