@extends('layouts.jemaat')
@section('title', $kesaksian->judul)

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
{{-- BACK BUTTON --}}
<div class="mb-3">
  <a href="{{ route('kesaksian.index') }}"
     class="btn btn-light back-btn">
    <i class="bi bi-arrow-left me-1"></i>
    Kembali
  </a>
</div>

    {{-- ================== CARD UTAMA ================== --}}
    <div class="faith-card mb-4">
      <div class="card-body p-4 p-lg-5">

        {{-- TAG & TANGGAL --}}
        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
          <span class="badge badge-faith">
            {{ optional($kesaksian->kategoriKesaksian)->nama_kategori ?? '-' }}
          </span>
          <span class="badge bg-light text-muted">
            {{ $kesaksian->created_at?->format('d M Y') ?? '-' }}
          </span>
        </div>

        {{-- JUDUL --}}
        <h2 class="fw-bold mb-2 text-dark" style="line-height:1.45">
          {{ $kesaksian->judul }}
        </h2>

        {{-- PENULIS --}}
        <p class="text-muted small mb-4">
          Oleh <strong>{{ $kesaksian->display_nama }}</strong>
        </p>

        {{-- ================== ISI ================== --}}
        <div class="content-text">

          @if($kesaksian->tipe_penulisan === 'panduan' && $kesaksian->panduan)

            <section class="faith-section">
              <h6 class="section-title">Kondisi Sebelum</h6>
              <p>{{ $kesaksian->panduan->kondisi_sebelum }}</p>
            </section>

            <section class="faith-section">
              <h6 class="section-title">Perjumpaan dengan Tuhan</h6>
              <p>{{ $kesaksian->panduan->perjumpaan }}</p>
            </section>

            <section class="faith-section">
              <h6 class="section-title">Kehidupan Sesudah</h6>
              <p>{{ $kesaksian->panduan->kehidupan_sesudah }}</p>
            </section>

          @else
            <p style="white-space:pre-line">
              {{ $kesaksian->panduan->kehidupan_sesudah ?? $kesaksian->isi_kesaksian }}
            </p>
          @endif

        </div>

        {{-- ================== ACTION BAR ================== --}}
        <div class="action-bar mt-5">

          @auth
          @php
            $isLiked = auth()->user()->likeKesaksians()->where('id_kesaksian', $kesaksian->id_kesaksian)->exists();
          @endphp
          
          <button 
            class="btn btn-light action-btn" 
            data-action="like" 
            data-kesaksian-id="{{ $kesaksian->id_kesaksian }}"
            data-active="{{ $isLiked ? 'true' : 'false' }}"
          >
            <i class="bi bi-heart{{ $isLiked ? '-fill' : '' }}"></i>
            <span id="likeCount">{{ $kesaksian->likes->count() }}</span>
          </button>

          <button id="btnReport" class="btn btn-light action-btn" data-kesaksian-id="{{ $kesaksian->id_kesaksian }}">
            <i class="bi bi-flag"></i>
            <span class="d-none d-md-inline">Laporkan</span>
          </button>

          <button id="btnShare" class="btn btn-light action-btn" data-kesaksian-id="{{ $kesaksian->id_kesaksian }}">
            <i class="bi bi-share"></i>
            <span class="d-none d-md-inline">Bagikan</span>
          </button>
          @endauth

          
        </div>

      </div>
    </div>

    {{-- ================== KOMENTAR JEMAAT ================== --}}
    <div class="mt-5">
      {{-- FORM KOMENTAR --}}
      @auth
      <div class="card border-0 mb-4" style="background:#F9FAFB; border-radius:14px;">
        <div class="card-body p-4">
          <h5 class="card-title mb-3">Bagikan Komentar Anda</h5>
          <form id="formKomentar" class="d-flex flex-column gap-3">
            @csrf
            <textarea 
              id="inputKomentar"
              class="form-control" 
              name="komentar"
              placeholder="Tuliskan komentar Anda (maks 500 karakter)..."
              rows="3"
              maxlength="500"
              required
              style="border-radius:10px; border:1px solid #E5E7EB; font-size:.95rem;"
            ></textarea>
            <div class="d-flex justify-content-between align-items-center">
              <small class="text-muted">
                <span id="charCount">0</span> / 500 karakter
              </small>
              <button 
                type="submit" 
                class="btn btn-primary"
                style="border-radius:10px; padding:.6rem 1.5rem; font-weight:600;"
              >
                Kirim Komentar
              </button>
            </div>
          </form>
        </div>
      </div>
      @else
      <div class="card border-0 mb-4" style="background:linear-gradient(135deg,#FEF3C7 0%,#FDE68A 100%); border-radius:14px;">
        <div class="card-body p-4">
          <i class="bi bi-info-circle me-2" style="color:var(--ukkp-primary);"></i>
          <strong>Login untuk memberi komentar</strong>
          <div class="mt-2">
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Masuk</a>
          </div>
        </div>
      </div>
      @endauth

      {{-- DAFTAR KOMENTAR --}}
      <div id="komentarContainer">
        <h5 class="mb-3">Komentar ({{ $comments->count() }})</h5>
        
        @forelse($comments as $comment)
          <div class="card border-0 mb-3" style="background:#fff; border-radius:12px; border-left:3px solid var(--ukkp-primary);">
            <div class="card-body p-3 p-md-4">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <strong class="text-dark">{{ $comment->user->nama }}</strong>
                  <div class="small text-muted">{{ $comment->created_at->diffForHumans() }}</div>
                </div>
              </div>
              <p class="card-text mb-0" style="line-height:1.6;">{{ $comment->komentar }}</p>
            </div>
          </div>
        @empty
          <div class="alert alert-light border-0 text-center py-4" style="border-radius:12px;">
            <i class="bi bi-chat-left-text text-muted" style="font-size:2rem;"></i>
            <p class="text-muted mt-2 mb-0">Belum ada komentar. Jadilah yang pertama!</p>
          </div>
        @endforelse
      </div>
    </div>

    {{-- ================== GUEST ALERT ================== --}}
    @guest
    <div class="card border-0 mt-3 guest-card">
      <div class="card-body">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Login untuk interaksi</strong> — Suka, bagikan, dan laporkan kesaksian.
        <div class="mt-2">
          <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
            Masuk Sekarang
          </a>
        </div>
      </div>
    </div>
    @endguest

  </div>
</div>

@endsection

@push('styles')
<style>
/* ===== CARD UTAMA ===== */
.faith-card{
  background:#fff;
  border-radius:18px;
  box-shadow:0 14px 36px rgba(0,0,0,.08);
  position:relative;
  overflow:hidden;
}
.faith-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:5px;
  background:linear-gradient(
    to right,
    var(--ukkp-primary),
    var(--ukkp-accent)
  );
}

/* ===== CONTENT ===== */
.content-text{
  line-height:1.9;
  color:var(--ukkp-dark);
  text-align:justify;
}

/* ===== SECTION ===== */
.faith-section{
  margin-bottom:2rem;
}
.section-title{
  font-weight:600;
  color:#6B7280;
  margin-bottom:.5rem;
}

/* ===== BADGE ===== */
.badge-faith{
  background:color-mix(in srgb, var(--ukkp-primary) 20%, white);
  color:#8F6B00;
  font-weight:600;
  border-radius:8px;
}

.back-btn{
  display: inline-flex;
  align-items: center;
  gap: .35rem;

  font-size: .85rem;          /* 🔑 dikecilin */
  font-weight: 600;

  padding: .35rem .65rem;     /* 🔑 lebih tipis */
  border-radius: 8px;

  background: color-mix(in srgb, var(--ukkp-primary) 22%, white);
  color: var(--ukkp-dark);
  border: 1px solid var(--ukkp-primary);

  line-height: 1;
}

.back-btn i{
  font-size: .85rem;          /* icon ikut kecil */
}

.back-btn:hover{
  background: var(--ukkp-primary);
  transform: translateX(-2px);
}

/* ===== ACTION BAR ===== */
.action-bar{
  display:flex;
  gap:.75rem;
  flex-wrap:wrap;
}
.action-btn{
  display:inline-flex;
  align-items:center;
  gap:.5rem;
  padding:.6rem 1rem;
  border-radius:10px;
  font-weight:600;
  font-size:.9rem;
  border:1px solid #E5E7EB;
  background:#fff;
  color:#6B7280;
  transition:all .2s ease;
}
.action-btn:hover{
  background:#F9FAFB;
  transform:translateY(-2px);
  box-shadow:0 4px 12px rgba(0,0,0,.08);
}

/* Active state untuk Like button */
.action-btn[data-action="like"][data-active="true"] {
  background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
  border-color: #F87171;
  color: #DC2626;
}
.action-btn[data-action="like"][data-active="true"] i {
  color: #DC2626;
}
.action-btn[data-action="like"]:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(248, 113, 113, 0.2);
}

/* Guest card */
.guest-card{
  background:linear-gradient(135deg,#FEF3C7 0%,#FDE68A 100%);
  border-left:4px solid var(--ukkp-primary);
}
.guest-card .card-body{
  display:flex;
  align-items:center;
  gap:.5rem;
}


<div class="action-bar mt-5">

  {{-- LIKE --}}
  @auth
    <button id="btnLike" class="btn btn-light action-btn">
      <i class="bi bi-heart{{ auth()->user()->likes->where('id_kesaksian',$kesaksian->id_kesaksian)->count() ? '-fill text-danger' : '' }}"></i>
      <span id="likeCount">{{ $kesaksian->likes->count() }}</span>
    </button>
  @else
    <button class="btn btn-light action-btn" disabled>
      <i class="bi bi-heart"></i>
      <span>{{ $kesaksian->likes->count() }}</span>
    </button>
  @endauth

  {{-- REPORT --}}
  @auth
    <button id="btnReport" class="btn btn-light action-btn">
      <i class="bi bi-flag"></i>
      <span class="d-none d-md-inline">Laporkan</span>
    </button>
  @else
    <button class="btn btn-light action-btn" disabled>
      <i class="bi bi-flag"></i>
      <span class="d-none d-md-inline">Laporkan</span>
    </button>
  @endauth

  {{-- SHARE (SEMUA BOLEH) --}}
  <button id="btnShare" class="btn btn-light action-btn">
    <i class="bi bi-share"></i>
    <span class="d-none d-md-inline">Bagikan</span>
  </button>
</div>

</style>
@endpush

@push('scripts')
<!-- ================= KESAKSIAN INTERACTION SYSTEM ================= -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const kesaksianId = document.querySelector('[data-kesaksian-id]')?.getAttribute('data-kesaksian-id');
    
    if (!kesaksianId) return;

    // ========== MODERN TOAST NOTIFICATION SYSTEM (SAMA DENGAN KHOTBAH) ==========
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
        report: {
          gradient: 'linear-gradient(135deg, #F59E0B 0%, #D97706 100%)',
          shadow: 'rgba(245, 158, 11, 0.4)',
          icon: 'bi-flag-fill',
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

    // ========== LIKE BUTTON HANDLER ==========
    const likeBtn = document.querySelector('[data-action="like"]');
    if (likeBtn) {
      likeBtn.addEventListener('click', async function(e) {
        e.preventDefault();
        
        try {
          this.disabled = true;

          const response = await fetch(`/kesaksian/${kesaksianId}/like`, {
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
            // Update button state
            const isLiked = data.state.liked;
            this.setAttribute('data-active', isLiked.toString());
            
            const icon = this.querySelector('i');
            icon.className = isLiked ? 'bi bi-heart-fill' : 'bi bi-heart';

            // Show toast
            showActionToast(data.message, 'success', 'like');
          } else {
            showActionToast(data.message || 'Terjadi kesalahan.', 'error');
          }
        } catch (error) {
          console.error('Like error:', error);
          showActionToast('Gagal menghubungi server', 'error');
        } finally {
          this.disabled = false;
        }
      });
    }

    // ========== REPORT BUTTON HANDLER ==========
    const reportBtn = document.getElementById('btnReport');
    if (reportBtn) {
      reportBtn.addEventListener('click', async function(e) {
        e.preventDefault();

        // Show report modal (DESAIN MODERN SEPERTI SHARE KHOTBAH)
        Swal.fire({
          title: '🚩 Laporkan Kesaksian',
          html: `
            <div style="padding: 4px 8px; text-align: left;">
              <label style="display: block; font-size: 12px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 600;">
                Alasan Laporan
              </label>
              <textarea 
                id="reportReason" 
                rows="4" 
                placeholder="Jelaskan mengapa kesaksian ini perlu dilaporkan..." 
                style="
                  width: 100%; 
                  padding: 12px; 
                  border: 1.5px solid #E5E7EB; 
                  border-radius: 10px; 
                  font-size: 13px; 
                  color: #374151;
                  background: #F9FAFB;
                  font-family: 'Segoe UI', system-ui, sans-serif;
                  resize: vertical;
                  transition: all 0.2s ease;
                "
                onfocus="this.style.borderColor='#F59E0B'; this.style.background='#FFFBF0';"
                onblur="this.style.borderColor='#E5E7EB'; this.style.background='#F9FAFB';"
              ></textarea>
              
              <div style="
                padding: 12px; 
                background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%); 
                border-radius: 8px; 
                border-left: 3px solid #F59E0B;
                margin-top: 16px;
              ">
                <p style="
                  margin: 0; 
                  font-size: 12px; 
                  color: #92400E; 
                  display: flex; 
                  align-items: center; 
                  gap: 8px;
                  line-height: 1.5;
                ">
                  <i class="bi bi-info-circle" style="font-size: 14px; flex-shrink: 0;"></i>
                  <span>Laporanmu akan ditinjau oleh tim moderasi. Terima kasih atas kepedulianmu.</span>
                </p>
              </div>
            </div>
          `,
          showCancelButton: true,
          confirmButtonText: 'Kirim Laporan',
          cancelButtonText: 'Batal',
          confirmButtonColor: '#F59E0B',
          cancelButtonColor: '#9CA3AF',
          background: '#FFFFFF',
          width: '480px',
          padding: '24px 20px 20px',
          customClass: {
            popup: 'report-modal-popup',
            title: 'report-modal-title',
            confirmButton: 'report-confirm-btn',
            cancelButton: 'report-cancel-btn'
          },
          didOpen: () => {
            // Add custom styles
            const style = document.createElement('style');
            style.textContent = `
              .report-modal-popup {
                border-radius: 16px !important;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15) !important;
              }
              .report-modal-title {
                font-size: 20px !important;
                font-weight: 700 !important;
                color: #1F2937 !important;
                padding: 0 0 16px 0 !important;
                margin: 0 !important;
                border-bottom: 2px solid #F3F4F6 !important;
              }
              .report-confirm-btn, .report-cancel-btn {
                border-radius: 8px !important;
                padding: 10px 24px !important;
                font-weight: 600 !important;
                font-size: 14px !important;
              }
            `;
            document.head.appendChild(style);
          },
          preConfirm: () => {
            const reason = document.getElementById('reportReason').value.trim();
            if (!reason) {
              Swal.showValidationMessage('Alasan laporan tidak boleh kosong');
              return false;
            }
            return reason;
          }
        }).then(async (result) => {
          if (result.isConfirmed) {
            try {
              const response = await fetch(`/kesaksian/${kesaksianId}/report`, {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ laporan: result.value })
              });

              const data = await response.json();

              if (response.ok && data.success) {
                showActionToast(data.message, 'success', 'report');
              } else {
                showActionToast(data.message || 'Gagal mengirim laporan', 'error');
              }
            } catch (error) {
              console.error('Report error:', error);
              showActionToast('Gagal mengirim laporan', 'error');
            }
          }
        });
      });
    }

    // ========== SHARE BUTTON HANDLER ==========
    const shareBtn = document.getElementById('btnShare');
    if (shareBtn) {
      shareBtn.addEventListener('click', async function(e) {
        e.preventDefault();

        try {
          this.disabled = true;

          const response = await fetch(`/kesaksian/${kesaksianId}/share`, {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
          });

          const data = await response.json();

          if (response.ok && data.success) {
            const shareData = data.data;

            // Tampilkan modal share (DESAIN SAMA DENGAN KHOTBAH)
            Swal.fire({
              title: '🔗 Bagikan Kesaksian',
              html: `
                <div style="padding: 4px 8px;">
                  <!-- Link Section -->
                  <div style="margin-bottom: 24px;">
                    <label style="display: block; font-size: 12px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 600;">
                      Link Kesaksian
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
                      <span>Tautan dapat dibuka oleh siapa pun untuk membaca kesaksian ini</span>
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

                // Handle copy button
                const copyBtn = document.getElementById('copyBtn');
                const urlInput = document.getElementById('shareUrl');
                
                copyBtn.addEventListener('click', function() {
                  urlInput.select();
                  navigator.clipboard.writeText(urlInput.value).then(() => {
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check-circle-fill" style="font-size: 14px;"></i><span>Tersalin!</span>';
                    this.style.background = 'linear-gradient(135deg, #10B981 0%, #059669 100%)';
                    this.style.color = 'white';
                    
                    showActionToast('Link berhasil disalin!', 'success');
                    
                    setTimeout(() => {
                      this.innerHTML = originalHTML;
                      this.style.background = 'linear-gradient(135deg, #FFD93D 0%, #FFC700 100%)';
                      this.style.color = '#2D3436';
                    }, 2500);
                  }).catch(() => {
                    showActionToast('Gagal menyalin link', 'error');
                  });
                });
              }
            });
          } else {
            showActionToast(data.message || 'Gagal membuat link', 'error');
          }
        } catch (error) {
          console.error('Share error:', error);
          showActionToast('Gagal memproses share', 'error');
        } finally {
          this.disabled = false;
        }
      });
    }

    // ========== KOMENTAR HANDLER ==========
    const formKomentar = document.getElementById('formKomentar');
    if (formKomentar) {
      const inputKomentar = document.getElementById('inputKomentar');
      const charCount = document.getElementById('charCount');
      const komentarContainer = document.getElementById('komentarContainer');

      // Update character counter
      inputKomentar.addEventListener('input', function() {
        charCount.textContent = this.value.length;
      });

      // Submit form via AJAX
      formKomentar.addEventListener('submit', async (e) => {
        e.preventDefault();

        const komentar = inputKomentar.value.trim();
        if (!komentar) {
          showActionToast('Komentar tidak boleh kosong', 'error');
          return;
        }

        try {
          const response = await fetch(`{{ route('kesaksian.comment', $kesaksian->id_kesaksian) }}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify({ komentar })
          });

          const data = await response.json();

          if (data.success) {
            showActionToast(data.message, 'success', 'comment');
            inputKomentar.value = '';
            charCount.textContent = '0';

            // Append new comment to container
            const newCommentHTML = `
              <div class="card border-0 mb-3" style="background:#fff; border-radius:12px; border-left:3px solid var(--ukkp-primary); animation: slideInRight 0.3s ease;">
                <div class="card-body p-3 p-md-4">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                      <strong class="text-dark">${data.data.user.nama}</strong>
                      <div class="small text-muted">baru saja</div>
                    </div>
                  </div>
                  <p class="card-text mb-0" style="line-height:1.6;">${data.data.komentar}</p>
                </div>
              </div>
            `;

            // Inject before the "Belum ada komentar" message or at top
            const emptyState = komentarContainer.querySelector('.alert');
            if (emptyState) {
              emptyState.remove();
            }
            komentarContainer.insertAdjacentHTML('beforeend', newCommentHTML);

          } else {
            showActionToast(data.message || 'Gagal menyimpan komentar', 'error');
          }
        } catch (error) {
          console.error('Komentar error:', error);
          showActionToast('Gagal memproses komentar', 'error');
        }
      });
    }
  });
</script>
@endpush
