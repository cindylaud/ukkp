@extends('layouts.jemaat')

@section('title', $khotbah->judul)

@section('content')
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

  <!-- ================= HERO ================= -->
  <div class="khotbah-hero mb-4">

    @if($khotbah->topiks->count())
      <div class="khotbah-topik mb-2">
        @foreach($khotbah->topiks->take(3) as $t)
          <span class="topic-pill">{{ $t->nama_topik }}</span>
        @endforeach
        @if($khotbah->topiks->count() > 3)
          <span class="topic-pill muted">+{{ $khotbah->topiks->count() - 3 }}</span>
        @endif
      </div>
    @endif

    <h3 class="fw-bold mb-2">{{ $khotbah->judul }}</h3>

    <div class="khotbah-meta">
      <span><i class="bi bi-person"></i> {{ $khotbah->nama_pengkhotbah }}</span>
      <span><i class="bi bi-calendar3"></i> {{ optional($khotbah->tanggal_khotbah)->format('d M Y') }}</span>
    </div>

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

  </div>

  <!-- ================= CONTENT ================= -->
  <div class="row g-3">
    <div class="col-lg-8">

      <!-- PESAN UTAMA -->
      <div class="content-card">
        <div class="section-header pesan">
          <div class="icon">
            <i class="bi bi-lightbulb"></i>
          </div>
          <span>Pesan Utama</span>
        </div>

        <div class="content-text">
          {!! nl2br(e($khotbah->ringkasan_final ?? $khotbah->ringkasan_awal ?? 'Belum ada ringkasan.')) !!}
        </div>
      </div>

      <!-- FIRMAN -->
      <div class="content-card">
        <div class="section-header firman">
          <div class="icon">
            <i class="bi bi-book"></i>
          </div>
          <span>Firman Tuhan</span>
        </div>

        <div class="content-text">
          {!! nl2br(e($khotbah->transkrip_final ?? $khotbah->transkrip_awal ?? 'Belum ada transkrip.')) !!}
        </div>
      </div>

      <!-- AYAT REFERENSI (MOBILE) -->
      @include('jemaat.khotbah.partials.ayat', [
        'ayatReferensis' => $khotbah->ayatReferensis,
        'extraClasses' => 'd-block d-lg-none mb-3'
      ])

      <!-- REFLEKSI -->
      @auth
        <div class="content-card">
          <div class="section-header refleksi">
            <div class="icon">
              <i class="bi bi-pen"></i>
            </div>
            <span>Tulis Refleksi</span>
          </div>

          <form id="refleksiForm" method="POST" action="{{ route('khotbah.refleksi.store', $khotbah->id_khotbah) }}">
            @csrf
            <textarea id="refleksiText" name="isi_refleksi" class="form-control mb-3" rows="4"
              placeholder="Apa yang Tuhan ajarkan melalui Firman ini?" required></textarea>
            <button class="btn btn-ukkp" id="submitRefleksi">
              <span class="spinner-border spinner-border-sm d-none"></span>
              <span class="btn-text">Simpan Refleksi</span>
            </button>
          </form>
        </div>
      @endauth

    </div>

    <!-- AYAT -->
    <div class="col-lg-4 d-none d-lg-block">
      @include('jemaat.khotbah.partials.ayat', [
        'ayatReferensis' => $khotbah->ayatReferensis,
        'extraClasses' => 'sticky-top',
        'style' => 'top:20px'
      ])
    </div>
  </div>
@endsection

@push('styles')
  <style>
    /* ================= SECTION HEADER ================= */
    .section-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
      padding: 10px 14px;
      border-radius: 12px;
      font-weight: 800;
      font-size: .9rem;
      letter-spacing: .2px;
    }

    /* ICON */
    .section-header .icon {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
    }

    /* PESAN UTAMA */
    .section-header.pesan {
      background: linear-gradient(135deg, #FFF4CC, #FFF);
      color: #8F6B00;
    }

    .section-header.pesan .icon {
      background: #FFD93D;
      color: #2D2D2D;
    }

    /* FIRMAN TUHAN */
    .section-header.firman {
      background: linear-gradient(135deg, #E9F5F2, #FFF);
      color: #2F6F62;
    }

    .section-header.firman .icon {
      background: #4ECDC4;
      color: #fff;
    }

    /* REFLEKSI */
    .section-header.refleksi {
      background: linear-gradient(135deg, #F3F0FF, #FFF);
      color: #5B4B8A;
    }

    .section-header.refleksi .icon {
      background: #6C5CE7;
      color: #fff;
    }

    .khotbah-hero {
      padding: 18px;
      border-radius: 18px;
      background: linear-gradient(135deg, #FFF8DB, #FFF);
      border: 1px solid rgba(255, 217, 61, .35);
    }

    .khotbah-topik {
      display: flex;
      gap: 6px;
      flex-wrap: wrap
    }

    .topic-pill {
      background: rgba(108, 92, 231, .12);
      color: #6C5CE7;
      font-size: .65rem;
      font-weight: 600;
      padding: 3px 8px;
      border-radius: 999px;
    }

    .topic-pill.muted {
      background: #ECECEC;
      color: #6B7280
    }

    .khotbah-meta {
      display: flex;
      gap: 14px;
      font-size: .85rem;
      color: #6B7280;
    }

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

    /* ACTIVE STATE - LIKE (Teal) */
    .action-btn[data-action="like"][data-active="true"] {
      background: linear-gradient(135deg, #4ECDC4, #44A08D);
      color: #fff;
      border-color: #44A08D;
    }

    /* ACTIVE STATE - BOOKMARK (Blue) */
    .action-btn[data-action="bookmark"][data-active="true"] {
      background: linear-gradient(135deg, #5B8DEE, #4A7AD9);
      color: #fff;
      border-color: #4A7AD9;
    }

    /* ACTIVE STATE - DONE (Purple) */
    .action-btn[data-action="done"][data-active="true"] {
      background: linear-gradient(135deg, #6C5CE7, #5A46C0);
      color: #fff;
      border-color: #5A46C0;
    }

    .content-card {
      background: #fff;
      border-radius: 18px;
      padding: 18px;
      box-shadow: 0 10px 26px rgba(0, 0, 0, .08);
      margin-bottom: 16px;
    }

    .section-title {
      font-weight: 700;
      font-size: .9rem;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .content-text {
      line-height: 1.8;
      font-size: .95rem;
      color: #374151;
      text-align: justify;
    }

    .ayat-box {
      background: #FAFAFA;
      border-left: 3px solid #F5C542;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 10px;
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

    /* ================= SHARE MODAL ================= */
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
  </style>
@endpush

@push('scripts')
  <script>
    // ============================================================
    // TOAST NOTIFICATION SYSTEM (PRODUCTION-READY)
    // ============================================================
    const Toast = {
      show(message, type = 'success', duration = 4000) {
        // Pastikan container ada di layout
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
        
        // Auto-dismiss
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
    // COPY TO CLIPBOARD (dengan fallback untuk mobile)
    // ============================================================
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
    // MAIN INITIALIZATION
    // ============================================================
    document.addEventListener('DOMContentLoaded', () => {
      const khotbahId = '{{ $khotbah->id_khotbah }}';
      const khotbahTitle = '{{ str_replace("'", "\\'", $khotbah->judul) }}';
      const baseUrl = window.location.origin;
      
      // Ambil CSRF token dari meta tag
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
      
      if (!csrfToken) {
        console.error('CSRF token tidak ditemukan di meta[name="csrf-token"]');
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
            
            if (!response.ok) {
              throw new Error(`HTTP ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
              const isActive = data.is_bookmarked ? 'true' : 'false';
              bookmarkBtn.setAttribute('data-active', isActive);
              
              const icon = bookmarkBtn.querySelector('i');
              if (data.is_bookmarked) {
                icon.className = 'bi bi-bookmark-fill';
              } else {
                icon.className = 'bi bi-bookmark';
              }
              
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
            
            if (!response.ok) {
              throw new Error(`HTTP ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
              const isActive = data.is_done ? 'true' : 'false';
              doneBtn.setAttribute('data-active', isActive);
              
              const icon = doneBtn.querySelector('i');
              if (data.is_done) {
                icon.className = 'bi bi-check-circle-fill';
              } else {
                icon.className = 'bi bi-check-circle';
              }
              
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
              // Highlight input sebentar untuk feedback visual
              input.style.background = '#E8F8F5';
              setTimeout(() => {
                input.style.background = '#f9f9f9';
              }, 300);
              // Tutup modal setelah 1 detik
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