# Durasi Removal - Before & After Reference

## 1. Model: Khotbah.php

### BEFORE
```php
protected $fillable = [
    'judul',
    'nama_pengkhotbah',
    'tanggal_khotbah',
    'audio_file',
    'transkrip_awal',
    'transkrip_final',
    'ringkasan_awal',
    'ringkasan_final',
    'pesan_utama',
    'id_status_khotbah',
    'estimasi',
    'durasi',  // ❌ REMOVED
    'status_highlight',
    'summary_status'
];
```

### AFTER
```php
protected $fillable = [
    'judul',
    'nama_pengkhotbah',
    'tanggal_khotbah',
    'audio_file',
    'transkrip_awal',
    'transkrip_final',
    'ringkasan_awal',
    'ringkasan_final',
    'pesan_utama',
    'id_status_khotbah',
    'estimasi',
    'status_highlight',
    'summary_status'
];
```

---

## 2. Job: ProcessKhotbahJob.php

### BEFORE
```php
// === STEP 1: DETECT AUDIO DURATION (Progress: 5-10%) ===
$this->updateProgress(5, 'processing');
Log::info("ProcessKhotbahJob: Mendeteksi durasi audio...");

$durationSeconds = $this->detectAudioDuration($khotbah->audio_file);
if ($durationSeconds > 0) {
    $durationMinutes = (int) ceil($durationSeconds / 60);
    $khotbah->update(['durasi' => $durationMinutes]);
    Cache::put($this->durationKey(), $durationMinutes, now()->addHours(24));
    Log::info("ProcessKhotbahJob: Durasi terdeteksi: {$durationSeconds}s = {$durationMinutes} menit");
}

$this->updateProgress(10, 'processing');

// === STEP 2: SPEECH TO TEXT (Progress: 10-70%) ===
// ...

private function detectAudioDuration($audioPath)
{
    // ... getID3 / ffprobe logic ...
}

private function durationKey()
{
    return "khotbah_duration_{$this->khotbahId}";
}
```

### AFTER
```php
$this->updateProgress(10, 'processing');

// === STEP 1: SPEECH TO TEXT (Progress: 10-70%) ===
// ...

// detectAudioDuration() method removed
// durationKey() method removed
```

---

## 3. Controller: AdminKhotbahController.php

### Store Method - BEFORE
```php
$khotbah = Khotbah::create([
    'audio_file' => $localPath,
    'estimasi' => $validated['estimasi'] ?? null,
    'id_status_khotbah' => StatusKhotbah::DRAFT,
    'transkrip_awal' => null,
    'ringkasan_awal' => null,
    'durasi' => null,  // ❌ REMOVED - Will be detected by Job
]);
```

### Store Method - AFTER
```php
$khotbah = Khotbah::create([
    'audio_file' => $localPath,
    'estimasi' => $validated['estimasi'] ?? null,
    'id_status_khotbah' => StatusKhotbah::DRAFT,
    'transkrip_awal' => null,
    'ringkasan_awal' => null,
]);
```

### Update Method Validation - BEFORE
```php
$validated = $request->validate([
    'judul' => 'required|string|max:200',
    'nama_pengkhotbah' => 'required|string|max:100',
    'tanggal_khotbah' => 'required|date',
    'durasi' => 'nullable|integer|min:0|max:999',  // ❌ REMOVED
    'transkrip_awal' => 'nullable|string',
    // ...
]);
```

### Update Method Validation - AFTER
```php
$validated = $request->validate([
    'judul' => 'required|string|max:200',
    'nama_pengkhotbah' => 'required|string|max:100',
    'tanggal_khotbah' => 'required|date',
    'transkrip_awal' => 'nullable|string',
    // ...
]);
```

### Update Method Assignment - BEFORE
```php
$khotbah->update([
    'judul' => $validated['judul'],
    'nama_pengkhotbah' => $validated['nama_pengkhotbah'],
    'tanggal_khotbah' => $validated['tanggal_khotbah'],
    'durasi' => $validated['durasi'] ?? null,  // ❌ REMOVED
    'estimasi' => $validated['estimasi'] ?? $khotbah->estimasi,
    // ...
]);
```

### Update Method Assignment - AFTER
```php
$khotbah->update([
    'judul' => $validated['judul'],
    'nama_pengkhotbah' => $validated['nama_pengkhotbah'],
    'tanggal_khotbah' => $validated['tanggal_khotbah'],
    'estimasi' => $validated['estimasi'] ?? $khotbah->estimasi,
    // ...
]);
```

### processingStatus() Endpoint - BEFORE
```php
$durationKey = "khotbah_duration_{$khotbahId}";
// ...
$duration = \Cache::get($durationKey);

// Fallback to database
if (!$duration && $khotbah->durasi) {
    $duration = $khotbah->durasi;
}

return response()->json([
    'progress' => (int) $progress,
    'status' => $status,
    'transkrip_awal' => $transcript,
    'ringkasan_awal' => $summary,
    'duration' => $duration,  // ❌ REMOVED
    'audio_url' => $audioUrl,
    'done' => $status === 'done',
]);
```

### processingStatus() Endpoint - AFTER
```php
return response()->json([
    'progress' => (int) $progress,
    'status' => $status,
    'transkrip_awal' => $transcript,
    'ringkasan_awal' => $summary,
    'audio_url' => $audioUrl,
    'done' => $status === 'done',
]);
```

---

## 4. Gembala Controller: KhotbahController.php

### saveDraft() Validation - BEFORE
```php
$validated = $request->validate([
    'transkrip_final' => 'nullable|string',
    'ringkasan_final' => 'nullable|string',
    'durasi' => 'nullable|numeric|min:0',  // ❌ REMOVED
    'ayat_referensi' => 'nullable|array',
]);
```

### saveDraft() Validation - AFTER
```php
$validated = $request->validate([
    'transkrip_final' => 'nullable|string',
    'ringkasan_final' => 'nullable|string',
    'ayat_referensi' => 'nullable|array',
]);
```

### saveDraft() Logic - BEFORE
```php
if (!empty($validated['transkrip_final'])) {
    $updateData['transkrip_final'] = $validated['transkrip_final'];
}
if (!empty($validated['ringkasan_final'])) {
    $updateData['ringkasan_final'] = $validated['ringkasan_final'];
}
if (!empty($validated['durasi'])) {  // ❌ REMOVED
    $updateData['durasi'] = $validated['durasi'];
}
```

### saveDraft() Logic - AFTER
```php
if (!empty($validated['transkrip_final'])) {
    $updateData['transkrip_final'] = $validated['transkrip_final'];
}
if (!empty($validated['ringkasan_final'])) {
    $updateData['ringkasan_final'] = $validated['ringkasan_final'];
}
```

### Success Message - BEFORE
```php
->with('success', 'Perubahan transkrip, ringkasan, dan durasi berhasil disimpan.');
```

### Success Message - AFTER
```php
->with('success', 'Perubahan transkrip dan ringkasan berhasil disimpan.');
```

---

## 5. Blade: admin/khotbah/show.blade.php

### UI Section - BEFORE
```blade
<div class="info-item">
  <label class="info-label">Durasi Audio</label>  {{-- ❌ REMOVED --}}
  <div class="info-value">
    @if($khotbah->durasi)
      <span class="duration-badge">
        <i class="bi bi-clock"></i> {{ $khotbah->durasi }} menit (berdasarkan audio)
      </span>
    @else
      <span class="text-muted-custom">Terdeteksi otomatis saat upload</span>
    @endif
  </div>
</div>

<div class="info-item">
  <label class="info-label">Estimasi Durasi Membaca</label>
  <!-- ... (KEPT - ini adalah estimasi, bukan durasi audio) -->
```

### UI Section - AFTER
```blade
<div class="info-item">
  <label class="info-label">Estimasi Durasi Membaca</label>
  <!-- ... (KEPT) -->
```

### JavaScript Polling - BEFORE
```javascript
// ===== POLLING FOR AUTO-UPDATE DURASI, AUDIO, TRANSKRIP, RINGKASAN =====

const pollStatus = async () => {
    // ...
    
    // Update durasi if available and not yet filled  ❌ REMOVED
    if (data.duration && !document.querySelector('[data-durasi-filled="true"]')) {
        const durasiItems = document.querySelectorAll('.info-item');
        let durasiElement = null;
        
        for (let item of durasiItems) {
            const label = item.querySelector('.info-label');
            if (label && label.textContent.includes('Durasi Audio')) {
                durasiElement = item;
                break;
            }
        }
        
        if (durasiElement) {
            const valueDiv = durasiElement.querySelector('.info-value');
            valueDiv.innerHTML = `
                <span class="duration-badge">
                    <i class="bi bi-clock"></i> ${data.duration} menit (berdasarkan audio)
                </span>
            `;
            durasiElement.setAttribute('data-durasi-filled', 'true');
            console.log('✅ Durasi updated:', data.duration, 'menit');
        }
    }
    
    // Update audio player...
```

### JavaScript Polling - AFTER
```javascript
// ===== POLLING FOR AUTO-UPDATE AUDIO, TRANSKRIP, RINGKASAN =====

const pollStatus = async () => {
    // ...
    
    // Update audio player...
    if (data.audio_url) {
        // ... audio injection logic ...
    }
```

---

## 6. Blade: admin/khotbah/edit.blade.php

### BEFORE
```blade
<div class="form-item">
  <label class="form-label-edit">Durasi Khotbah (menit)</label>  {{-- ❌ REMOVED --}}
  <input type="number" class="form-input-edit @error('durasi') is-invalid @enderror" 
         name="durasi" placeholder="Durasi dalam menit" min="0" max="999" 
         value="{{ old('durasi', $khotbah->durasi ?? '') }}">
  @error('durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-item">
  <label class="form-label-edit">Estimasi Durasi Membaca (menit)</label>
  <!-- ... (KEPT) -->
```

### AFTER
```blade
<div class="form-item">
  <label class="form-label-edit">Estimasi Durasi Membaca (menit)</label>
  <!-- ... (KEPT) -->
```

---

## Summary of Changes

| Component | Lines Removed | Status |
|-----------|---------------|--------|
| Model (Khotbah) | 1 | ✅ |
| Job (ProcessKhotbahJob) | 56 | ✅ |
| Admin Controller | 5 | ✅ |
| Gembala Controller | 3 | ✅ |
| Show Blade | 33 | ✅ |
| Edit Blade | 5 | ✅ |
| **Total** | **~103** | ✅ |

## What Stayed ✅
- ✅ `estimasi` column (reading time estimation) - DIFFERENT CONCEPT
- ✅ Audio file upload and processing
- ✅ Transkrip workflow
- ✅ Ringkasan workflow
- ✅ Audio player injection
- ✅ Real-time polling
- ✅ All validation rules (except durasi)
- ✅ Job queue processing

## What Was Removed ❌
- ❌ `durasi` column reference from Khotbah model
- ❌ Audio duration detection logic
- ❌ Duration calculation (seconds to minutes)
- ❌ Duration storage (database + cache)
- ❌ Durasi field from create/edit forms
- ❌ Durasi display in show page
- ❌ Durasi polling in JavaScript
- ❌ Durasi validation rules
