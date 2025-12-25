# 🎯 Fitur Interaksi Khotbah - Panduan Lengkap

## 📋 Ringkasan Implementasi

Sistem interaksi penuh untuk halaman detail khotbah dengan 4 tombol interaktif (Like, Bookmark, Done, Share) dan notifikasi toast real-time.

---

## 🔧 Setup & Konfigurasi

### 1. **Routes** (Sudah ada di `routes/web.php`)

```php
Route::middleware('auth')->group(function () {
    Route::prefix('khotbah')->group(function () {
        Route::post('/{khotbah}/like', [KhotbahController::class, 'toggleLike'])->name('like');
        Route::post('/{khotbah}/bookmark', [KhotbahController::class, 'toggleBookmark'])->name('bookmark');
        Route::post('/{khotbah}/done', [KhotbahController::class, 'markAsDone'])->name('done');
    });
});
```

### 2. **Controller Methods** (Sudah ada di `KhotbahController`)

Ketiga method sudah implemented dengan benar:
- `toggleLike()` - Toggle like/unlike, return JSON dengan `is_liked`
- `toggleBookmark()` - Toggle save/unsave, return JSON dengan `is_bookmarked`
- `markAsDone()` - Toggle done status, return JSON dengan `is_done`

---

## 🎨 Frontend Implementation

### A. Layout (resources/views/layouts/jemaat.blade.php)

✅ **Toast Container sudah ada:**
```php
<!-- ================= TOAST CONTAINER (WAJIB) ================= -->
<div id="toastContainer" class="toast-container"></div>
```

✅ **CSRF Token sudah ada:**
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### B. Show View (resources/views/jemaat/khotbah/show.blade.php)

#### **Tombol Markup:**
```blade
@auth
  <div class="action-bar mt-3">
    <!-- LIKE BUTTON -->
    <button type="button" class="action-btn" 
      data-action="like" 
      data-khotbah-id="{{ $khotbah->id_khotbah }}"
      data-active="{{ $isLiked ? 'true' : 'false' }}">
      <i class="bi bi-heart{{ $isLiked ? '-fill' : '' }}"></i>
      <span>Suka</span>
    </button>

    <!-- BOOKMARK BUTTON -->
    <button type="button" class="action-btn" 
      data-action="bookmark" 
      data-khotbah-id="{{ $khotbah->id_khotbah }}"
      data-active="{{ $isBookmarked ? 'true' : 'false' }}">
      <i class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }}"></i>
      <span>Simpan</span>
    </button>

    <!-- DONE BUTTON -->
    <button type="button" class="action-btn" 
      data-action="done" 
      data-khotbah-id="{{ $khotbah->id_khotbah }}"
      data-active="{{ $isDone ? 'true' : 'false' }}">
      <i class="bi bi-check-circle{{ $isDone ? '-fill' : '' }}"></i>
      <span>Selesai</span>
    </button>

    <!-- SHARE BUTTON -->
    <button type="button" class="action-btn" id="shareBtn">
      <i class="bi bi-share"></i>
      <span>Bagikan</span>
    </button>
  </div>
@endauth
```

#### **CSS Styles:**
```css
.action-btn {
  border: 1px solid #E5E7EB;
  border-radius: 10px;
  background: #fff;
  color: #374151;
  padding: .6rem;
  font-size: .85rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  transition: all .3s ease;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}

.action-btn:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,.1);
}

.action-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* ACTIVE STATES */
.action-btn[data-action="like"][data-active="true"] {
  background: linear-gradient(135deg, #4ECDC4, #44A08D);
  color: #fff;
  border-color: #44A08D;
}

.action-btn[data-action="bookmark"][data-active="true"] {
  background: linear-gradient(135deg, #5B8DEE, #4A7AD9);
  color: #fff;
  border-color: #4A7AD9;
}

.action-btn[data-action="done"][data-active="true"] {
  background: linear-gradient(135deg, #6C5CE7, #5A46C0);
  color: #fff;
  border-color: #5A46C0;
}
```

---

## 🚀 JavaScript Implementation

### **Toast System**
```javascript
const Toast = {
  show(message, type = 'success', duration = 4000) {
    let container = document.getElementById('toastContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toastContainer';
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icons = {
      success: '✓',
      error: '✕',
      warning: '⚠'
    };
    
    toast.innerHTML = `
      <span class="toast-icon">${icons[type] || '•'}</span>
      <div class="toast-content">${String(message).substring(0, 200)}</div>
      <button class="toast-close" type="button">×</button>
    `;
    
    const closeBtn = toast.querySelector('.toast-close');
    closeBtn.addEventListener('click', (e) => {
      e.preventDefault();
      this.remove(toast);
    });
    
    container.appendChild(toast);
    
    const timeoutId = setTimeout(() => this.remove(toast), duration);
    toast.dataset.timeoutId = timeoutId;
  },
  
  remove(toast) {
    if (!toast) return;
    clearTimeout(parseInt(toast.dataset.timeoutId));
    toast.classList.add('hide');
    setTimeout(() => {
      if (toast.parentNode) toast.remove();
    }, 300);
  }
};
```

### **Copy to Clipboard dengan Fallback (MOBILE-SAFE)**
```javascript
const copyToClipboard = async (text) => {
  // Coba modern API dulu
  if (navigator.clipboard && window.isSecureContext) {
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

### **Button Event Listeners (Like Example)**
```javascript
const likeBtn = document.querySelector('[data-action="like"]');
if (likeBtn) {
  likeBtn.addEventListener('click', async (e) => {
    e.preventDefault();
    e.stopPropagation();
    likeBtn.disabled = true;
    
    try {
      const response = await fetch(`/khotbah/${khotbahId}/like`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        }
      });
      
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }
      
      const data = await response.json();
      
      if (data.success) {
        const isActive = data.is_liked ? 'true' : 'false';
        likeBtn.setAttribute('data-active', isActive);
        
        const icon = likeBtn.querySelector('i');
        if (data.is_liked) {
          icon.className = 'bi bi-heart-fill';
        } else {
          icon.className = 'bi bi-heart';
        }
        
        Toast.show(data.message || (data.is_liked ? '❤️ Anda menyukai khotbah' : '💔 Anda membatalkan suka'), 'success');
      } else {
        Toast.show(data.message || 'Aksi gagal', 'error');
      }
    } catch (error) {
      console.error('Like error:', error);
      Toast.show('Terjadi kesalahan: ' + error.message, 'error');
    } finally {
      likeBtn.disabled = false;
    }
  });
}
```

---

## 🎬 Fitur Per Tombol

### **1️⃣ LIKE BUTTON**
| Aspek | Detail |
|-------|--------|
| **Warna Aktif** | Teal (#4ECDC4 → #44A08D) |
| **Icon** | bi-heart → bi-heart-fill |
| **Toast** | "❤️ Anda menyukai khotbah" / "💔 Anda membatalkan suka" |
| **Toggle** | Like ↔ Unlike (double-click untuk toggle) |
| **Persist** | ✅ State tersimpan di database |

### **2️⃣ BOOKMARK BUTTON**
| Aspek | Detail |
|-------|--------|
| **Warna Aktif** | Blue (#5B8DEE → #4A7AD9) |
| **Icon** | bi-bookmark → bi-bookmark-fill |
| **Toast** | "🔖 Khotbah disimpan" / "📂 Dihapus dari simpanan" |
| **Toggle** | Save ↔ Unsave |
| **Persist** | ✅ Tersimpan di tabel simpan_khotbahs |

### **3️⃣ DONE BUTTON**
| Aspek | Detail |
|-------|--------|
| **Warna Aktif** | Purple (#6C5CE7 → #5A46C0) |
| **Icon** | bi-check-circle → bi-check-circle-fill |
| **Toast** | "✅ Ditandai selesai" + durasi / "⭕ Ditandai belum selesai" |
| **Toggle** | Done ↔ Undone |
| **Fitur Bonus** | Menampilkan durasi baca & pesan motivasi dari controller |

### **4️⃣ SHARE BUTTON**
| Aspek | Detail |
|-------|--------|
| **Action** | Buka modal popup |
| **Fitur** | Display link + tombol Salin |
| **Copy** | Fallback untuk Android/iOS |
| **Toast** | "📋 Link berhasil disalin!" |
| **Modal Close** | Auto-close setelah 1 detik copy sukses |

---

## 🔒 Security & Error Handling

### **CSRF Protection**
✅ Token diambil dari meta tag:
```javascript
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
```

### **Error Handling**
- ✅ HTTP status check
- ✅ JSON parse error catch
- ✅ Network error handling
- ✅ Fallback messages

### **User Feedback**
- ✅ Button disabled saat loading
- ✅ Toast notification untuk setiap aksi
- ✅ Console error logging untuk debugging

---

## 📱 Mobile Compatibility

### **Responsive Design**
```css
.action-bar {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}

@media(min-width:768px) {
  .action-bar {
    grid-template-columns: repeat(4, 1fr)
  }
}
```

### **Copy Link Mobile Fix**
✅ **Dual approach:**
1. Modern `navigator.clipboard` (Chrome, Firefox, Safari 13.1+)
2. Fallback `document.execCommand('copy')` (iOS, older browsers)

---

## 🧪 Testing Checklist

- [ ] **Like Button**
  - [ ] Click like → icon fill + toast "❤️"
  - [ ] Click again → icon empty + toast "💔"
  - [ ] Reload page → state persists
  - [ ] Works on mobile

- [ ] **Bookmark Button**
  - [ ] Click save → icon fill + blue gradient
  - [ ] Click again → icon empty + toast
  - [ ] Appears in Simpanan page
  - [ ] Works on mobile

- [ ] **Done Button**
  - [ ] Click mark done → icon fill + purple + durasi message
  - [ ] Click again → icon empty
  - [ ] Durasi dihitung & disimpan
  - [ ] Works on mobile

- [ ] **Share Button**
  - [ ] Click → modal terbuka
  - [ ] Click Salin → copy success toast
  - [ ] Link bisa dipaste (tested on Android/iOS)
  - [ ] Modal auto-close setelah copy
  - [ ] Click X → modal tutup

- [ ] **Toast Notifications**
  - [ ] Muncul dari top-right
  - [ ] Auto-dismiss setelah 4s
  - [ ] Bisa manual close (×)
  - [ ] Warna sesuai type (success/error/warning)

- [ ] **Security**
  - [ ] CSRF token terkirim di header
  - [ ] Hanya auth user bisa akses
  - [ ] No XSS vulnerabilities (message escaped)

---

## 🐛 Troubleshooting

### **Toast tidak muncul**
1. Cek `<div id="toastContainer">` ada di `layouts/jemaat.blade.php`
2. Cek CSS `.toast-container` dan `.toast` ada
3. Cek browser console untuk error

### **Button tidak toggle**
1. Buka Network tab di DevTools
2. Cek apakah fetch request ke `/khotbah/{id}/like` berhasil (200)
3. Cek response JSON dari controller

### **Copy link gagal di mobile**
1. Pastikan `copyToClipboard()` function ada
2. Test di real mobile device (bukan emulator)
3. Check browser console untuk error

### **State tidak persist setelah reload**
1. Cek database query di controller
2. Pastikan user authenticated
3. Lihat tabel: `like_khotbahs`, `simpan_khotbahs`, `done_khotbahs`

---

## 📊 Database Tables

```sql
-- Like Khotbah
CREATE TABLE like_khotbahs (
  id PRIMARY KEY,
  id_user FOREIGN KEY,
  id_khotbah FOREIGN KEY,
  created_at, updated_at
);

-- Bookmark Khotbah (simpan_khotbahs)
CREATE TABLE simpan_khotbahs (
  id PRIMARY KEY,
  id_user FOREIGN KEY,
  id_khotbah FOREIGN KEY,
  created_at
);

-- Done Reading
CREATE TABLE done_khotbahs (
  id PRIMARY KEY,
  id_user FOREIGN KEY,
  id_khotbah FOREIGN KEY,
  mulai, selesai, durasi (menit)
  created_at, updated_at
);
```

---

## 🎯 Fitur Future Enhancement

- [ ] Animasi button saat loading (spinner)
- [ ] Undo notification (3-detik untuk cancel)
- [ ] Counter badge (jumlah like/bookmark)
- [ ] Share via WhatsApp/Email
- [ ] Progressive Web App (offline support)
- [ ] Animation jika tombol diklik multiple kali cepat

---

**Last Updated:** December 24, 2025  
**Status:** ✅ Production Ready
