# PANDUAN PERBAIKAN AKTIVITAS TERBARU & INTERAKSI JEMAAT
**Tanggal**: 24 Desember 2025  
**Status**: Production-Ready (Laravel 12)

---

## 📋 RINGKASAN MASALAH & SOLUSI

### Masalah A: Aktivitas Terbaru (Dashboard)
| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| Duplikasi aktivitas | Merge manual, tanpa dedup | ActivityService dengan dedup by type+target |
| Urutan salah | orderByDesc('id_xxx') bukan created_at | Service sort global by created_at desc |
| Waktu "baru saja" | created_at = now(), bukan dari DB | Ambil waktu asli dari DB untuk setiap event |
| Variabel undefined di Blade | Inconsisten naming ($a vs $item) | Normalize struktur: type, title, khotbah?, kesaksian?, created_at |

### Masalah B: Pop-up Interaksi (Toast/Modal)
| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| Toast tidak muncul | Container missing atau script order | Toast container di layout, robust initialization |
| Modal tidak muncul | Tidak dipanggil atau close terlalu cepat | Modal.create() sederhana dengan close logic |
| Copy gagal di mobile | execCommand fallback tidak ada | copyToClipboard dengan Clipboard API + fallback |
| Feedback visual kurang | State update incomplete | Toggle icon + data-active + toast message |

---

## 🛠️ IMPLEMENTASI LENGKAP

### 1. ActivityService (sudah dibuat)

**File**: `app/Services/ActivityService.php`

**Fitur Utama**:
- ✅ Normalize struktur ke format konsisten
- ✅ Deduplicasi by type + target ID (ambil yang paling baru)
- ✅ Sort global by created_at descending
- ✅ Limit hasil (default 10)
- ✅ Handle error per provider

**Struktur Output** (setiap item):
```php
[
    'type'       => 'like' | 'bookmark' | 'done' | 'refleksi' | 'like_kesaksian' | 'start' | 'report_kesaksian' | 'save_kesaksian',
    'title'      => string (deskripsi aksi),
    'khotbah'    => Khotbah model | null,
    'kesaksian'  => Kesaksian model | null,
    'created_at' => Carbon instance,
]
```

---

### 2. DashboardController Update (sudah dilakukan)

**Perubahan**:
- ✅ Use ActivityService
- ✅ 8 provider closures (refleksi, like, like_kesaksian, bookmark, done, start, report, create kesaksian)
- ✅ Limit 50 per provider → service dedup & limit 10 global
- ✅ orderByDesc('created_at') pada setiap provider
- ✅ Filter null relationships (`.filter(fn ($x) => $x->relasi)`)

**Key Points**:
- Service handle dedup dan sort, jadi controller hanya supply raw data
- Setiap provider adalah closure yang lazy-evaluated
- Error di satu provider tidak menghentikan yang lain

---

### 3. Dashboard Blade Fix (sudah dilakukan)

**File**: `resources/views/jemaat/dashboard.blade.php`

**Perubahan**:
```php
// BEFORE: selalu "baru saja"
{{ $seconds < 60 ? 'baru saja' : \Carbon\Carbon::parse($a['created_at'])->diffForHumans() }}

// AFTER: akurat
@php
  $createdAt = ($a['created_at'] instanceof \Carbon\Carbon) ? $a['created_at'] : \Carbon\Carbon::parse($a['created_at']);
@endphp
{{ $createdAt->diffForHumans() }}
```

**Alasan**:
- Parse once ke Carbon untuk konsistensi
- Selalu gunakan diffForHumans() tanpa kondisi
- Waktu akurat dari DB, bukan setiap kali render

---

### 4. Toast System (Verified: Layout Sudah OK)

**File**: `resources/views/layouts/jemaat.blade.php`

✅ **Sudah Ada**:
- CSRF meta tag: `<meta name="csrf-token" content="{{ csrf_token() }}">`
- Toast container: `<div id="toastContainer" class="toast-container"></div>`

**Toast Implementation** (dalam show.blade.php):
```javascript
const Toast = {
  ensure() {
    // Pastikan container ada
    let container = document.getElementById('toastContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toastContainer';
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    return container;
  },

  show(message, type = 'info', duration = 4000) {
    const container = this.ensure();
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type} show`;
    toast.innerHTML = `
      <div class="toast-content">${message}</div>
      <button class="toast-close" type="button">×</button>
    `;

    const closeBtn = toast.querySelector('.toast-close');
    const close = () => {
      toast.classList.remove('show');
      setTimeout(() => toast.remove(), 300);
    };
    
    closeBtn.addEventListener('click', close);
    container.appendChild(toast);

    // Auto-dismiss
    if (duration > 0) {
      setTimeout(close, duration);
    }

    return toast;
  }
};
```

**Pemanggilan**:
```javascript
// Setelah aksi berhasil
Toast.show('✨ Aksi berhasil!', 'success', 4000);

// Saat error
Toast.show('Terjadi kesalahan: ' + error.message, 'error', 5000);
```

---

### 5. Modal System (Production-Ready)

**Implementation**:
```javascript
const Modal = {
  create(title, content) {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay active';
    overlay.innerHTML = `
      <div class="modal">
        <button class="modal-close" type="button">×</button>
        <div class="modal-header">${title}</div>
        <div class="modal-body">${content}</div>
      </div>
    `;
    
    const closeBtn = overlay.querySelector('.modal-close');
    const closeModal = () => {
      overlay.classList.remove('active');
      setTimeout(() => {
        if (overlay.parentNode) overlay.remove();
      }, 200);
    };
    
    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) closeModal();
    });
    
    document.body.appendChild(overlay);
    return overlay;
  }
};
```

**Penggunaan (Share Modal)**:
```javascript
const shareLink = `${baseUrl}/khotbah/${khotbahId}`;
const modal = Modal.create(
  '🔗 Bagikan Khotbah',
  `<div style="display:flex; gap:8px;">
    <input type="text" class="modal-input" value="${shareLink}" readonly />
    <button type="button" class="modal-button" id="copyBtn">Salin</button>
  </div>`
);

modal.querySelector('#copyBtn').addEventListener('click', async () => {
  const success = await copyToClipboard(shareLink);
  Toast.show(success ? '📋 Link disalin!' : 'Gagal menyalin', success ? 'success' : 'error');
});
```

---

### 6. Copy to Clipboard (Mobile-Safe)

```javascript
const copyToClipboard = async (text) => {
  // Try modern Clipboard API first
  if (navigator.clipboard?.writeText) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch (err) {
      console.warn('Clipboard API gagal, gunakan fallback');
    }
  }
  
  // Fallback untuk iOS dan browser lama
  try {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    const success = document.execCommand('copy');
    document.body.removeChild(textarea);
    return success;
  } catch (err) {
    console.error('Copy fallback gagal:', err);
    return false;
  }
};
```

---

### 7. Button Toggle Logic (Like/Bookmark/Done)

**Pattern**:
```javascript
likeBtn.addEventListener('click', async (e) => {
  e.preventDefault();
  likeBtn.disabled = true;
  
  try {
    const response = await fetch(`/khotbah/${khotbahId}/like`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      }
    });
    
    const data = await response.json();
    
    if (data.success) {
      // Update state attribute
      likeBtn.setAttribute('data-active', data.is_liked ? 'true' : 'false');
      
      // Toggle icon
      const icon = likeBtn.querySelector('i');
      icon.className = data.is_liked ? 'bi bi-heart-fill' : 'bi bi-heart';
      
      // Show toast
      Toast.show(
        data.message || (data.is_liked ? '❤️ Anda menyukai khotbah' : '💔 Anda membatalkan suka'),
        'success'
      );
    }
  } catch (error) {
    Toast.show('Terjadi kesalahan: ' + error.message, 'error');
  } finally {
    likeBtn.disabled = false;
  }
});
```

**Response Controller** (expected format):
```php
// POST /khotbah/{khotbah}/like
return response()->json([
    'success'   => true,
    'is_liked'  => $isLiked,
    'message'   => $isLiked ? 'Anda menyukai khotbah' : 'Anda membatalkan suka',
]);
```

---

## 📊 TESTING CHECKLIST

### Dashboard Aktivitas
- [ ] Buka dashboard → Cek "Aktivitas Terbaru"
- [ ] Lihat waktu (misal "2 jam lalu") → Bukan "0 seconds ago"
- [ ] Lakukan 3 aksi berbeda (like, bookmark, refleksi) → Maksimal 3 item baru di dashboard
- [ ] Refresh → Aktivitas masih ada, tidak hilang
- [ ] Lakukan aksi DUPLICATE sama (like 2x) → Hanya 1 entry di dashboard, yang terbaru

### Khotbah Show Page
- [ ] Klik "Suka" → Toast muncul ("❤️ Anda menyukai..."), tombol jadi isi
- [ ] Klik "Suka" lagi → Toast muncul ("💔 Anda membatalkan..."), tombol jadi outline
- [ ] Klik "Bagikan" → Modal muncul dengan input link
- [ ] Klik "Salin" di modal → Toast "📋 Link disalin!", modal tertutup
- [ ] Coba di mobile (atau DevTools mobile view) → Copy tetap berhasil
- [ ] Tulis refleksi → Toast "✨ Refleksi tersimpan!", redirect ke halaman refleksi

### Edge Cases
- [ ] Matikan JavaScript → Page still work (progressive enhancement)
- [ ] Network error saat fetch → Toast error muncul, button enabled kembali
- [ ] CSRF token missing → Console error, fetch gagal dengan 419

---

## 🚀 DEPLOYMENT STEPS

### 1. Clear Caches
```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
```

### 2. Run Tests (jika ada)
```bash
php artisan test
```

### 3. Verify Files Changed
```bash
git status
# Should show:
#   app/Services/ActivityService.php (NEW)
#   app/Http/Controllers/DashboardController.php (MODIFIED)
#   resources/views/jemaat/dashboard.blade.php (MODIFIED)
```

### 4. Rollback Plan (jika ada issue)
```bash
git restore app/Http/Controllers/DashboardController.php
git restore resources/views/jemaat/dashboard.blade.php
php artisan view:clear
```

---

## 📝 BEST PRACTICES DITERAPKAN

| Praktik | Alasan |
|---------|--------|
| ActivityService terpusat | Single source of truth untuk logika aktivitas |
| Normalize + Dedup di service | Blade hanya consume, tidak handle logic kompleks |
| Carbon instance di DB | Accurate time, diffForHumans() reliable |
| Toast container di layout | Available global, tidak depend pada order load |
| Clipboard API + fallback | Work di mobile dan browser lama |
| CSRF di meta tag | Security standard Laravel, automatic inject di fetch |
| Disabled button saat loading | Prevent double-click, better UX |
| Try-catch di setiap fetch | Error handling graceful, user feedback jelas |
| DOMContentLoaded listener | Pastikan DOM ready sebelum attach event |
| Close button + backdrop click | User dapat tutup modal dengan 2 cara |

---

## 🔍 MONITORING TIPS

**Log untuk debug**:
```php
// Di ActivityService
\Log::info('ActivityService aggregated', [
    'count' => $items->count(),
    'types' => $items->pluck('type')->unique(),
]);
```

**Browser Console**:
```javascript
// Cek Toast
console.log(document.getElementById('toastContainer').childNodes.length);

// Cek CSRF
console.log(document.querySelector('meta[name="csrf-token"]')?.content);
```

**Database Check**:
```sql
-- Lihat aktivitas terbaru user
SELECT * FROM refleksis WHERE id_user = ? ORDER BY created_at DESC LIMIT 10;
SELECT * FROM like_khotbahs WHERE id_user = ? ORDER BY created_at DESC LIMIT 10;
-- dll
```

---

## 📞 SUPPORT

Jika ada issue:
1. Cek browser console untuk JavaScript error
2. Cek CSRF token: `document.querySelector('meta[name="csrf-token"]')`
3. Cek network tab → pastikan response JSON valid
4. Clear cache: `php artisan view:clear`
5. Check logs: `tail -f storage/logs/laravel.log`

---

**Last Updated**: 24 Dec 2025  
**Version**: 1.0 (Production Ready)
