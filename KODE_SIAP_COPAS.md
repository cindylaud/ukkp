# 🔧 KODE SIAP COPAS - Fitur Interaksi Khotbah

## ✅ Versi Final Production-Ready

### 📁 File: `resources/views/jemaat/khotbah/show.blade.php`

#### **BAGIAN 1: Variable Initialization (Top of @section)**
```blade
@auth
  @php
    $isLiked = auth()->user()->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
    $isBookmarked = auth()->user()->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
    $doneRecord = auth()->user()->doneKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->orderBy('mulai', 'desc')->first();
    $isDone = (bool) $doneRecord;
  @endphp
@endauth

@guest
  @php
    $isLiked = false;
    $isBookmarked = false;
    $isDone = false;
  @endphp
@endguest
```

#### **BAGIAN 2: Action Buttons (Inside @auth)**
```blade
@auth
  <div class="action-bar mt-3">
    <button type="button" class="action-btn" data-action="like" data-khotbah-id="{{ $khotbah->id_khotbah }}"
      data-active="{{ $isLiked ? 'true' : 'false' }}">
      <i class="bi bi-heart{{ $isLiked ? '-fill' : '' }}"></i>
      <span>Suka</span>
    </button>

    <button type="button" class="action-btn" data-action="bookmark" data-khotbah-id="{{ $khotbah->id_khotbah }}"
      data-active="{{ $isBookmarked ? 'true' : 'false' }}">
      <i class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }}"></i>
      <span>Simpan</span>
    </button>

    <button type="button" class="action-btn" data-action="done" data-khotbah-id="{{ $khotbah->id_khotbah }}"
      data-active="{{ $isDone ? 'true' : 'false' }}">
      <i class="bi bi-check-circle{{ $isDone ? '-fill' : '' }}"></i>
      <span>Selesai</span>
    </button>

    <button type="button" class="action-btn" id="shareBtn">
      <i class="bi bi-share"></i>
      <span>Bagikan</span>
    </button>
  </div>
@endauth
```

#### **BAGIAN 3: CSS Styles (In @push('styles'))**
```css
/* ================= ACTION BUTTONS ================= */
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

/* ================= TOAST NOTIFICATION ================= */
.toast-container {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999;
  max-width: 400px;
}

@media (max-width: 768px) {
  .toast-container {
    top: 10px;
    right: 10px;
    left: 10px;
    max-width: none;
  }
}

.toast {
  background: #fff;
  border-radius: 12px;
  padding: 16px 20px;
  margin-bottom: 10px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  display: flex;
  align-items: center;
  gap: 12px;
  animation: slideInRight 0.3s ease-out;
  border-left: 4px solid #4ECDC4;
}

.toast.success {
  border-left-color: #4ECDC4;
}

.toast.error {
  border-left-color: #FF6B6B;
}

.toast.warning {
  border-left-color: #FFD93D;
}

.toast-icon {
  font-size: 1.5rem;
  flex-shrink: 0;
}

.toast-content {
  flex: 1;
  font-size: 0.9rem;
  color: #374151;
  line-height: 1.4;
}

.toast-close {
  background: none;
  border: none;
  color: #999;
  cursor: pointer;
  font-size: 1.2rem;
  padding: 0;
  flex-shrink: 0;
}

.toast-close:hover {
  color: #374151;
}

@keyframes slideInRight {
  from {
    transform: translateX(400px);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes slideOutRight {
  from {
    transform: translateX(0);
    opacity: 1;
  }
  to {
    transform: translateX(400px);
    opacity: 0;
  }
}

.toast.hide {
  animation: slideOutRight 0.3s ease-in;
}

/* ================= MODAL ================= */
.modal-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 9998;
  animation: fadeIn 0.2s ease-out;
}

.modal-overlay.active {
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal {
  background: #fff;
  border-radius: 16px;
  padding: 24px;
  max-width: 400px;
  width: 90%;
  box-shadow: 0 12px 48px rgba(0, 0, 0, 0.2);
  animation: slideUp 0.3s ease-out;
}

.modal-header {
  font-weight: 700;
  font-size: 1.1rem;
  margin-bottom: 16px;
  color: #2D3436;
}

.modal-body {
  display: flex;
  gap: 8px;
  margin-bottom: 16px;
}

.modal-input {
  flex: 1;
  border: 1px solid #E5E7EB;
  border-radius: 8px;
  padding: 10px 12px;
  font-size: 0.85rem;
  background: #f9f9f9;
  color: #374151;
}

.modal-input:focus {
  outline: none;
  border-color: #4ECDC4;
  background: #fff;
}

.modal-button {
  background: linear-gradient(135deg, #4ECDC4, #44A08D);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 10px 16px;
  font-weight: 600;
  font-size: 0.85rem;
  cursor: pointer;
  transition: 0.2s;
}

.modal-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(78, 205, 196, 0.3);
}

.modal-close {
  background: none;
  border: none;
  color: #999;
  font-size: 1.5rem;
  cursor: pointer;
  float: right;
  padding: 0;
  margin-top: -8px;
}

.modal-close:hover {
  color: #374151;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

@keyframes slideUp {
  from {
    transform: translateY(20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}
```

#### **BAGIAN 4: JavaScript (In @push('scripts'))**

```javascript
@push('scripts')
  <script>
    // ============================================================
    // TOAST NOTIFICATION SYSTEM (PRODUCTION-READY)
    // ============================================================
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

    // ============================================================
    // COPY TO CLIPBOARD (FALLBACK UNTUK MOBILE)
    // ============================================================
    const copyToClipboard = async (text) => {
      if (navigator.clipboard && window.isSecureContext) {
        try {
          await navigator.clipboard.writeText(text);
          return true;
        } catch (err) {
          console.warn('Clipboard API gagal, gunakan fallback');
        }
      }
      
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

    // ============================================================
    // MODAL HELPER
    // ============================================================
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

    // ============================================================
    // MAIN - DOM READY
    // ============================================================
    document.addEventListener('DOMContentLoaded', () => {
      const khotbahId = '{{ $khotbah->id_khotbah }}';
      const khotbahTitle = '{{ str_replace("'", "\\'", $khotbah->judul) }}';
      const baseUrl = window.location.origin;
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
      
      if (!csrfToken) {
        console.error('CSRF token tidak ditemukan');
      }

      // ========== LIKE BUTTON ==========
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
            
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            
            const data = await response.json();
            
            if (data.success) {
              likeBtn.setAttribute('data-active', data.is_liked ? 'true' : 'false');
              const icon = likeBtn.querySelector('i');
              icon.className = data.is_liked ? 'bi bi-heart-fill' : 'bi bi-heart';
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

      // ========== BOOKMARK BUTTON ==========
      const bookmarkBtn = document.querySelector('[data-action="bookmark"]');
      if (bookmarkBtn) {
        bookmarkBtn.addEventListener('click', async (e) => {
          e.preventDefault();
          e.stopPropagation();
          bookmarkBtn.disabled = true;
          
          try {
            const response = await fetch(`/khotbah/${khotbahId}/bookmark`, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
              }
            });
            
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            
            const data = await response.json();
            
            if (data.success) {
              bookmarkBtn.setAttribute('data-active', data.is_bookmarked ? 'true' : 'false');
              const icon = bookmarkBtn.querySelector('i');
              icon.className = data.is_bookmarked ? 'bi bi-bookmark-fill' : 'bi bi-bookmark';
              Toast.show(data.message || (data.is_bookmarked ? '🔖 Khotbah disimpan' : '📂 Dihapus dari simpanan'), 'success');
            } else {
              Toast.show(data.message || 'Aksi gagal', 'error');
            }
          } catch (error) {
            console.error('Bookmark error:', error);
            Toast.show('Terjadi kesalahan: ' + error.message, 'error');
          } finally {
            bookmarkBtn.disabled = false;
          }
        });
      }

      // ========== DONE BUTTON ==========
      const doneBtn = document.querySelector('[data-action="done"]');
      if (doneBtn) {
        doneBtn.addEventListener('click', async (e) => {
          e.preventDefault();
          e.stopPropagation();
          doneBtn.disabled = true;
          
          try {
            const response = await fetch(`/khotbah/${khotbahId}/done`, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
              }
            });
            
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            
            const data = await response.json();
            
            if (data.success) {
              doneBtn.setAttribute('data-active', data.is_done ? 'true' : 'false');
              const icon = doneBtn.querySelector('i');
              icon.className = data.is_done ? 'bi bi-check-circle-fill' : 'bi bi-check-circle';
              Toast.show(data.message || (data.is_done ? '✅ Ditandai selesai' : '⭕ Ditandai belum selesai'), 'success', 5000);
            } else {
              Toast.show(data.message || 'Aksi gagal', 'error');
            }
          } catch (error) {
            console.error('Done error:', error);
            Toast.show('Terjadi kesalahan: ' + error.message, 'error');
          } finally {
            doneBtn.disabled = false;
          }
        });
      }

      // ========== SHARE BUTTON ==========
      const shareBtn = document.getElementById('shareBtn');
      if (shareBtn) {
        shareBtn.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          
          const shareLink = `${baseUrl}/khotbah/${khotbahId}`;
          
          const modal = Modal.create(
            '🔗 Bagikan Khotbah',
            `
            <div style="display:flex; gap:8px; margin-bottom:12px;">
              <input type="text" class="modal-input" value="${shareLink}" readonly id="shareLink" />
              <button type="button" class="modal-button" id="copyLinkBtn">Salin</button>
            </div>
            <small style="color:#999; display:block;">Tekan Salin untuk menyalin tautan ke clipboard</small>
            `
          );
          
          const copyBtn = modal.querySelector('#copyLinkBtn');
          const input = modal.querySelector('#shareLink');
          
          copyBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const success = await copyToClipboard(shareLink);
            
            if (success) {
              Toast.show('📋 Link berhasil disalin ke clipboard!', 'success', 3000);
              input.style.background = '#E8F8F5';
              setTimeout(() => { input.style.background = '#f9f9f9'; }, 300);
              setTimeout(() => {
                modal.classList.remove('active');
                setTimeout(() => modal.remove(), 200);
              }, 1000);
            } else {
              Toast.show('Gagal menyalin. Coba pilih teks dan copy manual.', 'error');
              input.select();
            }
          });
        });
      }

      // ========== REFLEKSI FORM ==========
      const form = document.getElementById('refleksiForm');
      const textarea = document.getElementById('refleksiText');
      const button = document.getElementById('submitRefleksi');

      if (form && textarea && button) {
        const spinner = button.querySelector('.spinner-border');
        const btnText = button.querySelector('.btn-text');

        form.addEventListener('submit', async (event) => {
          event.preventDefault();

          const content = textarea.value.trim();
          if (!content) {
            Toast.show('Refleksi tidak boleh kosong', 'warning');
            return;
          }

          button.disabled = true;
          spinner?.classList.remove('d-none');
          if (btnText) btnText.textContent = 'Menyimpan...';

          const formData = new FormData(form);
          formData.set('isi_refleksi', content);

          try {
            const response = await fetch(form.getAttribute('action'), {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
              },
              body: formData,
            });

            const data = await response.json().catch(() => null);

            if (!response.ok) {
              throw new Error(data?.message || 'Gagal menyimpan refleksi.');
            }

            textarea.value = '';
            Toast.show('✨ Refleksi tersimpan! Membuka halaman Refleksi Saya...', 'success', 2000);
            
            setTimeout(() => {
              window.location.href = '{{ route('jemaat.refleksi.index') }}';
            }, 2000);
          } catch (error) {
            Toast.show(error?.message || 'Terjadi kesalahan. Coba lagi.', 'error');
          } finally {
            button.disabled = false;
            spinner?.classList.add('d-none');
            if (btnText) btnText.textContent = 'Simpan Refleksi';
          }
        });
      }
    });
  </script>
@endpush
```

---

## 📁 Layout File: `resources/views/layouts/jemaat.blade.php`

### **MUST HAVE: Di dalam <head>**
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### **MUST HAVE: Sebelum closing </body>**
```html
<!-- ================= TOAST CONTAINER (WAJIB) ================= -->
<div id="toastContainer" class="toast-container"></div>

@stack('scripts')
</body>
```

---

## 📁 Routes: `routes/web.php`

### **SUDAH ADA - Hanya untuk referensi:**
```php
Route::middleware('auth')->group(function () {
    Route::prefix('khotbah')->group(function () {
        Route::post('/{khotbah}/like', [KhotbahController::class, 'toggleLike'])->name('like');
        Route::post('/{khotbah}/bookmark', [KhotbahController::class, 'toggleBookmark'])->name('bookmark');
        Route::post('/{khotbah}/done', [KhotbahController::class, 'markAsDone'])->name('done');
    });
});
```

---

## 🚀 Quick Checklist

- [x] CSRF token di meta tag layout
- [x] Toast container di layout sebelum closing body
- [x] Variable initialization di top view
- [x] Action buttons markup dengan data attributes
- [x] CSS styles (action buttons + toast + modal)
- [x] JavaScript handlers untuk 4 buttons
- [x] Mobile copy fallback
- [x] Error handling & fallback messages
- [x] Database queries persist state

**SIAP PRODUCTION! 🎉**
