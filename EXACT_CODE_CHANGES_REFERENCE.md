# 🔧 EXACT CODE CHANGES - COPY/PASTE REFERENCE

This document shows the EXACT changes made to each file for quick reference.

---

## FILE 1: `resources/views/admin/khotbah/show.blade.php`

### CHANGE 1: Remove JavaScript Polling (Lines 1290-1405)

**REMOVED:**
```php
@push('scripts')
<script>
// Bootstrap fallback check
(function loadBootstrapFallback() {
    if (typeof window.bootstrap === 'undefined') {
        console.warn('Bootstrap tidak terdeteksi, memuat dari CDN...');
        const cdnCss = document.createElement('link');
        cdnCss.rel = 'stylesheet';
        cdnCss.href = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
        document.head.appendChild(cdnCss);

        const cdnJs = document.createElement('script');
        cdnJs.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
        cdnJs.onload = () => console.log('✓ Bootstrap CDN loaded');
        document.head.appendChild(cdnJs);
    } else {
        console.log('✓ Bootstrap loaded - Modal ready');
    }
})();

// Variables
const khotbahId = {{ $khotbah->id_khotbah }};
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

// Auto-refresh ketika transkrip dan ringkasan ready
let autoRefreshTimer;

const updateProgressBar = (progress, status) => {
  const progressBar = document.getElementById('progress-bar');
  const progressPercent = document.getElementById('progress-percent');
  const progressStatus = document.getElementById('progress-status');
  
  if (!progressBar) return;
  
  const safeProgress = Math.min(100, Math.max(0, parseInt(progress) || 0));
  progressBar.style.width = `${safeProgress}%`;
  
  if (progressPercent) {
    progressPercent.textContent = `${safeProgress}%`;
  }
  
  if (progressStatus) {
    if (safeProgress < 30) {
      progressStatus.textContent = 'Deteksi durasi audio...';
    } else if (safeProgress < 60) {
      progressStatus.textContent = 'Speech-to-text sedang berjalan...';
    } else if (safeProgress < 90) {
      progressStatus.textContent = 'Perbaikan transkrip dengan AI...';
    } else if (safeProgress < 100) {
      progressStatus.textContent = 'Ringkasan sedang diproses...';
    } else {
      progressStatus.textContent = 'Selesai! Memperbarui halaman...';
    }
  }
};

const checkProcessingStatus = async () => {
  try {
    const response = await fetch(`/admin/khotbah/${khotbahId}/processing-status`, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrfToken,
      },
      cache: 'no-store',
    });

    if (!response.ok) return;

    const data = await response.json();
    
    // Update progress bar
    updateProgressBar(data.progress || 0, data.status || 'processing');
    
    // Jika transkrip dan ringkasan sudah ada, reload halaman
    if (data.transkrip_awal && data.ringkasan_awal) {
      console.log('✓ Transkrip & Ringkasan siap! Reload halaman...');
      clearInterval(autoRefreshTimer);
      location.reload();
      return;
    }
    
    console.log(`⏳ Progress: ${data.progress || 0}% - Cek lagi dalam 10 detik`);
  } catch (error) {
    console.error('Error checking status:', error);
  }
};

document.addEventListener('DOMContentLoaded', () => {
  // Jika processing card masih visible, mulai polling
  const processingCard = document.querySelector('.processing-info-card');
  if (processingCard) {
    console.log('🔄 Polling untuk auto-refresh (setiap 10 detik)');
    // Cek setiap 10 detik
    autoRefreshTimer = setInterval(checkProcessingStatus, 10000);
    // Cek langsung juga di awal
    checkProcessingStatus();
  }
});

</script>
@endpush
```

**REPLACED WITH:**
```php
@push('scripts')
<script>
// Bootstrap fallback check
(function loadBootstrapFallback() {
    if (typeof window.bootstrap === 'undefined') {
        console.warn('Bootstrap tidak terdeteksi, memuat dari CDN...');
        const cdnCss = document.createElement('link');
        cdnCss.rel = 'stylesheet';
        cdnCss.href = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
        document.head.appendChild(cdnCss);

        const cdnJs = document.createElement('script');
        cdnJs.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
        cdnJs.onload = () => console.log('✓ Bootstrap CDN loaded');
        document.head.appendChild(cdnJs);
    } else {
        console.log('✓ Bootstrap loaded - Modal ready');
    }
})();
</script>
@endpush
```

---

## FILE 2: `resources/views/admin/khotbah/edit.blade.php`

### CHANGE: Add Estimasi Input Field (After Durasi Field)

**LOCATION:** Around line 95-96 after durasi input

**ADDED:**
```php
          <div class="form-item">
            <label class="form-label-edit">Estimasi Durasi Membaca (menit)</label>
            <input type="number" class="form-input-edit @error('estimasi') is-invalid @enderror" 
                   name="estimasi" placeholder="Estimasi waktu membaca" min="1" max="1440" 
                   value="{{ old('estimasi', $khotbah->estimasi ?? '') }}">
            <small class="form-text-muted">Berapa lama estimasi waktu yang diperlukan jemaat untuk membaca ringkasan</small>
            @error('estimasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
```

**Should be placed BETWEEN:**
```php
          <div class="form-item">
            <label class="form-label-edit">Durasi Khotbah (menit)</label>
            <input type="number" class="form-input-edit @error('durasi') is-invalid @enderror" 
                   name="durasi" placeholder="Durasi dalam menit" min="0" max="999" 
                   value="{{ old('durasi', $khotbah->durasi ?? '') }}">
            @error('durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          ← INSERT HERE ← (new estimasi field)

          {{-- Row 3 --}}
          <div class="form-item">
            <label class="form-label-edit">Status Khotbah</label>
```

---

## FILE 3: `app/Http/Controllers/Admin/AdminKhotbahController.php`

### CHANGE: Fix Estimasi Assignment in Update Method (Line 685)

**LOCATION:** In the `update()` method, within the `$khotbah->update()` array

**CHANGED FROM:**
```php
'estimasi' => $validated['durasi'] ?? $khotbah->estimasi, // Sync estimasi to durasi when set
```

**CHANGED TO:**
```php
'estimasi' => $validated['estimasi'] ?? $khotbah->estimasi, // Use estimasi from form input
```

**Full Context (for verification):**
```php
        // Update metadata + admin edits
        $khotbah->update([
            'judul' => $validated['judul'],
            'nama_pengkhotbah' => $validated['nama_pengkhotbah'],
            'tanggal_khotbah' => $validated['tanggal_khotbah'],
            'durasi' => $validated['durasi'] ?? null,
            'estimasi' => $validated['estimasi'] ?? $khotbah->estimasi, // ← THIS LINE CHANGED
            'transkrip_awal' => $validated['transkrip_awal'] ?? $khotbah->transkrip_awal,
            'ringkasan_awal' => $validated['ringkasan_awal'] ?? $khotbah->ringkasan_awal,
            'id_status_khotbah' => $newStatus,
        ]);
```

---

## SUMMARY OF ALL CHANGES

| File | Type | Lines | Details |
|------|------|-------|---------|
| show.blade.php | DELETE | 1290-1405 | Remove polling JS (~115 lines) |
| edit.blade.php | INSERT | After line 96 | Add estimasi field (~8 lines) |
| AdminKhotbahController.php | MODIFY | Line 685 | Change estimasi assignment (1 word) |

**Total Net Changes:** ~-107 lines (removed 115, added 8)

---

## VALIDATION RULES (For Reference)

In `AdminKhotbahController.php` line 291, estimasi is already validated as:
```php
'estimasi' => 'nullable|integer|min:1|max:1440',  // estimasi in minutes (optional)
```

This validation automatically applies to the new field. No changes needed here.

---

## DATABASE COLUMNS (Already Exist)

```sql
ALTER TABLE khotbahs ADD COLUMN durasi INT NULLABLE;
ALTER TABLE khotbahs ADD COLUMN estimasi INT NULLABLE;
```

These columns already exist. No migration needed.

---

## ICONS USED (Bootstrap Icons)

Make sure these icons are available in your Bootstrap Icons library:

```
bi-clock           → Clock icon (for Durasi Audio)
bi-book            → Book icon (for Estimasi Durasi Membaca)  
bi-hourglass-split → Hourglass icon (for Processing card)
bi-info-circle     → Info icon (for helper text)
```

---

## CSS CLASSES REFERENCED

No new CSS classes added. All classes used are standard Bootstrap:
- `.form-item` - Form field container
- `.form-label-edit` - Label styling
- `.form-input-edit` - Input field styling
- `.invalid-feedback` - Error message styling
- `.form-text-muted` - Helper text styling

---

## IMPORTANT NOTES

### What to Check in show.blade.php

1. **Processing Info Card (Lines 43-61):**
   - Should show simple message
   - NO progress bar HTML elements
   - NO progress percentage span
   - NO status text span

2. **Durasi Display (Lines 98-108):**
   - Should show "Durasi Audio" label
   - Should show clock icon
   - Should show "X menit (berdasarkan audio)" format

3. **Estimasi Display (Lines 110-120):**
   - Should show "Estimasi Durasi Membaca" label
   - Should show book icon
   - Should show "± X menit membaca" format

4. **JavaScript (Lines 1290-1405):**
   - Should only have Bootstrap fallback code
   - NO updateProgressBar function
   - NO checkProcessingStatus function
   - NO polling interval setup

### What to Check in edit.blade.php

1. **Estimasi Field:**
   - Should appear after Durasi field
   - Should have type="number"
   - Should have min="1", max="1440"
   - Should have helper text below

### What to Check in Controller

1. **Update Method:**
   - Line 685 should read `$validated['estimasi']` (not `$validated['durasi']`)
   - Comment should say "Use estimasi from form input"

---

## TESTING THE CHANGES

### Quick Visual Check
```
1. Open show.blade.php → Search for "updateProgressBar" → Should find 0 matches
2. Open edit.blade.php → Search for "Estimasi Durasi Membaca" → Should find 1 match
3. Open AdminKhotbahController.php → Line 685 → Should show $validated['estimasi']
```

### Functional Test
```
1. Create khotbah → estimasi field should NOT appear
2. Edit khotbah → estimasi field should appear ✓
3. Input estimasi → Should save to DB
4. View show page → Should display "± X menit membaca"
```

---

**These are ALL the changes needed. Three files, three simple modifications. No other files need editing.**
