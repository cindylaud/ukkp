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

        <button type="button" class="action-btn" id="shareBtn" data-khotbah-id="{{ $khotbah->id_khotbah }}">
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

  <!-- ================= INTERACTION BUTTONS WITH STATE MANAGEMENT ================= -->
  <script>
    document.addEventListener('DOMContentLoaded', async function() {
      const actionButtons = document.querySelectorAll('.action-btn[data-action]');
      const khotbahId = document.querySelector('[data-khotbah-id]')?.getAttribute('data-khotbah-id');

      if (!khotbahId) return;

      // ========== MODERN TOAST NOTIFICATION SYSTEM ==========
      function showActionToast(message, type = 'success', action = null) {
        // Remove existing toasts
        document.querySelectorAll('.action-toast').forEach(t => t.remove());

        // Action color schemes
        const colorSchemes = {
          like: {
            gradient: 'linear-gradient(135deg, #14B8A6 0%, #0D9488 100%)',
            shadow: 'rgba(20, 184, 166, 0.4)',
            icon: 'bi-heart-fill',
            color: '#ffffff'
          },
          bookmark: {
            gradient: 'linear-gradient(135deg, #3B82F6 0%, #2563EB 100%)',
            shadow: 'rgba(59, 130, 246, 0.4)',
            icon: 'bi-bookmark-fill',
            color: '#ffffff'
          },
          done: {
            gradient: 'linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%)',
            shadow: 'rgba(139, 92, 246, 0.4)',
            icon: 'bi-check-circle-fill',
            color: '#ffffff'
          },
          success: {
            gradient: 'linear-gradient(135deg, #10B981 0%, #059669 100%)',
            shadow: 'rgba(16, 185, 129, 0.4)',
            icon: 'bi-check-circle-fill',
            color: '#ffffff'
          },
          error: {
            gradient: 'linear-gradient(135deg, #EF4444 0%, #DC2626 100%)',
            shadow: 'rgba(239, 68, 68, 0.4)',
            icon: 'bi-x-circle-fill',
            color: '#ffffff'
          }
        };

        const scheme = colorSchemes[action] || colorSchemes[type];

        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'action-toast';
        toast.style.cssText = `
          position: fixed;
          top: 24px;
          right: 24px;
          min-width: 320px;
          max-width: 420px;
          padding: 16px 20px;
          background: ${scheme.gradient};
          color: ${scheme.color};
          border-radius: 12px;
          box-shadow: 0 8px 24px ${scheme.shadow}, 0 2px 8px rgba(0, 0, 0, 0.1);
          font-weight: 600;
          font-size: 14px;
          z-index: 99999;
          display: flex;
          align-items: center;
          gap: 12px;
          animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
          cursor: pointer;
          user-select: none;
        `;

        toast.innerHTML = `
          <i class="bi ${scheme.icon}" style="font-size: 20px; flex-shrink: 0;"></i>
          <span style="flex: 1; line-height: 1.4;">${message}</span>
          <button 
            onclick="this.parentElement.remove()" 
            style="
              background: rgba(255, 255, 255, 0.2);
              border: none;
              width: 24px;
              height: 24px;
              border-radius: 6px;
              cursor: pointer;
              display: flex;
              align-items: center;
              justify-content: center;
              color: white;
              font-size: 16px;
              font-weight: bold;
              flex-shrink: 0;
              transition: all 0.2s ease;
            "
            onmouseover="this.style.background='rgba(255, 255, 255, 0.3)'"
            onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'"
          >×</button>
        `;

        document.body.appendChild(toast);

        // Auto remove after 3 seconds
        setTimeout(() => {
          if (toast.parentElement) {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => toast.remove(), 300);
          }
        }, 3000);

        // Click to dismiss
        toast.addEventListener('click', (e) => {
          if (e.target.tagName !== 'BUTTON') {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => toast.remove(), 300);
          }
        });
      }

      // Add animations CSS
      const toastStyle = document.createElement('style');
      toastStyle.textContent = `
        @keyframes slideInRight {
          from {
            transform: translateX(100%);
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
            transform: translateX(100%);
            opacity: 0;
          }
        }
        .action-toast:hover {
          transform: translateX(-4px);
          box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        }
      `;
      document.head.appendChild(toastStyle);

      // Function to update button UI based on state
      function updateButtonUI(action, isActive) {
        const button = document.querySelector(`.action-btn[data-action="${action}"]`);
        if (!button) return;

        button.setAttribute('data-active', isActive.toString());
        const icon = button.querySelector('i');

        if (action === 'like') {
          icon.className = isActive ? 'bi bi-heart-fill' : 'bi bi-heart';
        } else if (action === 'bookmark') {
          icon.className = isActive ? 'bi bi-bookmark-fill' : 'bi bi-bookmark';
        } else if (action === 'done') {
          icon.className = isActive ? 'bi bi-check-circle-fill' : 'bi bi-check-circle';
        }
      }

      // Fetch initial state on page load
      try {
        const stateResponse = await fetch(`/khotbah/${khotbahId}/state`, {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        if (stateResponse.ok) {
          const stateData = await stateResponse.json();
          if (stateData.success && stateData.state) {
            updateButtonUI('like', stateData.state.liked);
            updateButtonUI('bookmark', stateData.state.saved);
            updateButtonUI('done', stateData.state.finished);
          }
        }
      } catch (error) {
        console.error('Failed to fetch initial state:', error);
      }

      // Handle button clicks
      actionButtons.forEach(button => {
        button.addEventListener('click', async function(e) {
          e.preventDefault();
          
          const action = this.getAttribute('data-action');
          let endpoint = '';

          if (action === 'like') {
            endpoint = `/khotbah/${khotbahId}/like`;
          } else if (action === 'bookmark') {
            endpoint = `/khotbah/${khotbahId}/bookmark`;
          } else if (action === 'done') {
            endpoint = `/khotbah/${khotbahId}/done`;
          }

          try {
            this.disabled = true;

            const response = await fetch(endpoint, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
              }
            });

            const data = await response.json();

            if (response.ok && data.success) {
              // Update UI dari state yang dikembalikan backend
              if (data.state) {
                updateButtonUI('like', data.state.liked);
                updateButtonUI('bookmark', data.state.saved);
                updateButtonUI('done', data.state.finished);
              }

              // Tampilkan toast notification modern dengan warna sesuai aksi
              showActionToast(data.message, 'success', action);
            } else {
              // Tampilkan error toast
              showActionToast(data.message || 'Terjadi kesalahan.', 'error');
            }
          } catch (error) {
            let errorMsg = 'Gagal menghubungi server.';
            
            if (error instanceof SyntaxError) {
              errorMsg = 'Response tidak valid. Periksa console.';
              console.error('JSON Parse Error:', error);
            } else {
              errorMsg = error.message || 'Terjadi kesalahan network';
              console.error('Fetch Error:', error);
            }

            showActionToast(errorMsg, 'error');
          } finally {
            this.disabled = false;
          }
        });
      });
    });
  </script>

  <!-- ================= SHARE BUTTON HANDLER ================= -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const shareBtn = document.getElementById('shareBtn');
      
      if (shareBtn) {
        shareBtn.addEventListener('click', async function(e) {
          e.preventDefault();
          
          const khotbahId = this.getAttribute('data-khotbah-id');
          
          try {
            this.disabled = true;

            const response = await fetch(`/khotbah/${khotbahId}/share`, {
              method: 'GET',
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
              }
            });

            const data = await response.json();

            if (response.ok && data.success) {
              const shareData = data.data;

              // Tampilkan modal share dengan desain modern & elegan
              Swal.fire({
                title: '🔗 Bagikan Khotbah',
                html: `
                  <div style="padding: 4px 8px;">
                    <!-- Link Section -->
                    <div style="margin-bottom: 24px;">
                      <label style="display: block; font-size: 12px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 600;">
                        Link Khotbah
                      </label>
                      <div style="display: flex; gap: 8px; align-items: stretch;">
                        <input 
                          type="text" 
                          id="shareUrl" 
                          value="${shareData.share_url}" 
                          readonly 
                          style="
                            flex: 1; 
                            padding: 12px 14px; 
                            border: 1.5px solid #E5E7EB; 
                            border-radius: 10px; 
                            font-size: 13px; 
                            color: #374151;
                            background: #F9FAFB;
                            font-family: 'Segoe UI', system-ui, sans-serif;
                            transition: all 0.2s ease;
                          "
                          onfocus="this.style.borderColor='#FFD93D'; this.style.background='#FFFBF0';"
                          onblur="this.style.borderColor='#E5E7EB'; this.style.background='#F9FAFB';"
                        >
                        <button 
                          id="copyBtn" 
                          style="
                            padding: 0 18px; 
                            background: linear-gradient(135deg, #FFD93D 0%, #FFC700 100%); 
                            border: none; 
                            border-radius: 10px; 
                            cursor: pointer; 
                            font-weight: 600; 
                            color: #2D3436;
                            font-size: 13px;
                            transition: all 0.2s ease;
                            box-shadow: 0 2px 6px rgba(255, 217, 61, 0.25);
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            white-space: nowrap;
                          "
                          onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(255, 217, 61, 0.35)';"
                          onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(255, 217, 61, 0.25)';"
                        >
                          <i class="bi bi-clipboard" style="font-size: 14px;"></i>
                          <span>Salin</span>
                        </button>
                      </div>
                    </div>
                    
                    <!-- Share Options -->
                    <div style="margin-bottom: 16px;">
                      <label style="display: block; font-size: 12px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; font-weight: 600;">
                        Bagikan Ke
                      </label>
                      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <a 
                          href="${shareData.whatsapp_url}" 
                          target="_blank" 
                          style="
                            padding: 14px 16px; 
                            background: linear-gradient(135deg, #25D366 0%, #20BA5A 100%); 
                            color: white; 
                            text-decoration: none; 
                            border-radius: 10px; 
                            text-align: center; 
                            font-weight: 600;
                            font-size: 14px;
                            transition: all 0.2s ease;
                            box-shadow: 0 2px 8px rgba(37, 211, 102, 0.25);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 8px;
                          "
                          onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 14px rgba(37, 211, 102, 0.4)';"
                          onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(37, 211, 102, 0.25)';"
                        >
                          <i class="bi bi-whatsapp" style="font-size: 18px;"></i>
                          <span>WhatsApp</span>
                        </a>
                        <a 
                          href="${shareData.telegram_url}" 
                          target="_blank" 
                          style="
                            padding: 14px 16px; 
                            background: linear-gradient(135deg, #0088cc 0%, #0077b5 100%); 
                            color: white; 
                            text-decoration: none; 
                            border-radius: 10px; 
                            text-align: center; 
                            font-weight: 600;
                            font-size: 14px;
                            transition: all 0.2s ease;
                            box-shadow: 0 2px 8px rgba(0, 136, 204, 0.25);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 8px;
                          "
                          onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 14px rgba(0, 136, 204, 0.4)';"
                          onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0, 136, 204, 0.25)';"
                        >
                          <i class="bi bi-telegram" style="font-size: 18px;"></i>
                          <span>Telegram</span>
                        </a>
                      </div>
                    </div>

                    <!-- Info Footer -->
                    <div style="
                      padding: 12px; 
                      background: linear-gradient(135deg, #EFF6FF 0%, #F0F9FF 100%); 
                      border-radius: 8px; 
                      border-left: 3px solid #60A5FA;
                      margin-top: 20px;
                    ">
                      <p style="
                        margin: 0; 
                        font-size: 12px; 
                        color: #1E40AF; 
                        display: flex; 
                        align-items: center; 
                        gap: 8px;
                        line-height: 1.5;
                      ">
                        <i class="bi bi-info-circle" style="font-size: 14px; flex-shrink: 0;"></i>
                        <span>Tautan dapat dibuka oleh siapa pun untuk membaca khotbah ini</span>
                      </p>
                    </div>
                  </div>
                `,
                showConfirmButton: false,
                showCloseButton: true,
                background: '#FFFFFF',
                width: '480px',
                padding: '24px 20px 20px',
                customClass: {
                  popup: 'share-modal-popup',
                  title: 'share-modal-title',
                  closeButton: 'share-modal-close',
                  htmlContainer: 'share-modal-content'
                },
                didOpen: () => {
                  // Add custom styles
                  const style = document.createElement('style');
                  style.textContent = `
                    .share-modal-popup {
                      border-radius: 16px !important;
                      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15) !important;
                    }
                    .share-modal-title {
                      font-size: 20px !important;
                      font-weight: 700 !important;
                      color: #1F2937 !important;
                      padding: 0 0 16px 0 !important;
                      margin: 0 !important;
                      border-bottom: 2px solid #F3F4F6 !important;
                    }
                    .share-modal-close {
                      width: 32px !important;
                      height: 32px !important;
                      border-radius: 8px !important;
                      background: #F3F4F6 !important;
                      color: #6B7280 !important;
                      font-size: 22px !important;
                      transition: all 0.2s ease !important;
                      top: 16px !important;
                      right: 16px !important;
                    }
                    .share-modal-close:hover {
                      background: #E5E7EB !important;
                      color: #374151 !important;
                      transform: rotate(90deg) !important;
                    }
                    .share-modal-content {
                      margin: 0 !important;
                      padding: 16px 0 0 0 !important;
                    }
                  `;
                  document.head.appendChild(style);

                  // Handle copy button with better feedback
                  const copyBtn = document.getElementById('copyBtn');
                  const urlInput = document.getElementById('shareUrl');
                  
                  copyBtn.addEventListener('click', function() {
                    urlInput.select();
                    navigator.clipboard.writeText(urlInput.value).then(() => {
                      // Visual feedback
                      const originalHTML = this.innerHTML;
                      this.innerHTML = '<i class="bi bi-check-circle-fill" style="font-size: 14px;"></i><span>Tersalin!</span>';
                      this.style.background = 'linear-gradient(135deg, #10B981 0%, #059669 100%)';
                      this.style.color = 'white';
                      
                      // Show success toast
                      const toast = document.createElement('div');
                      toast.style.cssText = `
                        position: fixed;
                        bottom: 24px;
                        right: 24px;
                        padding: 12px 20px;
                        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
                        color: white;
                        border-radius: 10px;
                        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
                        font-weight: 600;
                        font-size: 14px;
                        z-index: 99999;
                        animation: slideInUp 0.3s ease;
                        display: flex;
                        align-items: center;
                        gap: 8px;
                      `;
                      toast.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>Link berhasil disalin!</span>';
                      document.body.appendChild(toast);
                      
                      setTimeout(() => {
                        toast.style.animation = 'slideOutDown 0.3s ease';
                        setTimeout(() => toast.remove(), 300);
                      }, 2000);
                      
                      // Reset button after 2.5s
                      setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.style.background = 'linear-gradient(135deg, #FFD93D 0%, #FFC700 100%)';
                        this.style.color = '#2D3436';
                      }, 2500);
                    }).catch(err => {
                      console.error('Failed to copy:', err);
                      const errorToast = document.createElement('div');
                      errorToast.style.cssText = `
                        position: fixed;
                        bottom: 24px;
                        right: 24px;
                        padding: 12px 20px;
                        background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
                        color: white;
                        border-radius: 10px;
                        box-shadow: 0 4px 16px rgba(239, 68, 68, 0.3);
                        font-weight: 600;
                        font-size: 14px;
                        z-index: 99999;
                      `;
                      errorToast.innerHTML = '<i class="bi bi-x-circle-fill"></i> Gagal menyalin link';
                      document.body.appendChild(errorToast);
                      setTimeout(() => errorToast.remove(), 2500);
                    });
                  });
                  
                  // Add animations
                  const animStyle = document.createElement('style');
                  animStyle.textContent = `
                    @keyframes slideInUp {
                      from {
                        transform: translateY(100%);
                        opacity: 0;
                      }
                      to {
                        transform: translateY(0);
                        opacity: 1;
                      }
                    }
                    @keyframes slideOutDown {
                      from {
                        transform: translateY(0);
                        opacity: 1;
                      }
                      to {
                        transform: translateY(100%);
                        opacity: 0;
                      }
                    }
                  `;
                  document.head.appendChild(animStyle);
                }
              });
            } else {
              Swal.fire({
                title: 'Gagal',
                text: data.message || 'Gagal membuat link',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF6B9D',
                background: '#FDFCF6'
              });
            }
          } catch (error) {
            console.error('Share error:', error);
            Swal.fire({
              title: 'Error',
              text: 'Gagal memproses share',
              icon: 'error',
              confirmButtonText: 'OK',
              confirmButtonColor: '#FF6B9D',
              background: '#FDFCF6'
            });
          } finally {
            this.disabled = false;
          }
        });
      }
    });
  </script>
@endpush