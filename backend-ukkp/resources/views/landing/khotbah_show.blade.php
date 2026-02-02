@extends('layouts.guest')

@section('title', $khotbah->judul)

@section('content')
<div class="guest-show-container">
  <div class="guest-show-wrapper">
    <!-- Back Button -->
    <div class="mb-4">
      <a href="{{ route('landing') }}" class="btn btn-light back-btn">
        <i class="bi bi-chevron-left"></i> Kembali
      </a>
    </div>

    <div class="khotbah-show guest-mode">
      <!-- HERO CARD -->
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
          <span><i class="bi bi-person"></i> {{ $khotbah->nama_pengkhotbah_display }}</span>
          <span><i class="bi bi-calendar3"></i> {{ optional($khotbah->tanggal_khotbah)->translatedFormat('d F Y') }}</span>
          @if($khotbah->estimasi)
            <span><i class="bi bi-clock"></i> {{ $khotbah->estimasi }} menit</span>
          @endif
        </div>

        <!-- ACTION BAR - Guest Mode -->
        <div class="action-bar mt-3">
          <button type="button" class="btn-action-khotbah" data-auth-required="1">
            <i class="bi bi-heart"></i>
            <span>Suka</span>
          </button>
          <button type="button" class="btn-action-khotbah" data-auth-required="1">
            <i class="bi bi-bookmark"></i>
            <span>Simpan</span>
          </button>
          <button type="button" class="btn-action-khotbah" data-auth-required="1">
            <i class="bi bi-check-circle"></i>
            <span>Selesai</span>
          </button>
          <button type="button" class="btn-action-khotbah" data-auth-required="1">
            <i class="bi bi-share"></i>
            <span>Bagikan</span>
          </button>
        </div>
      </div>

      <!-- CONTENT SECTION -->
      <div class="khotbah-content-guest">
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

        <!-- FIRMAN TUHAN -->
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

        <!-- AYAT REFERENSI -->
        @if($khotbah->ayatReferensis->count())
          <div class="content-card ayat-card">
            <div class="section-header ayat-header">
              <div class="icon">
                <i class="bi bi-bookmark-check"></i>
              </div>
              <span>Ayat Referensi</span>
            </div>
            <div class="content-text">
              @php
                $ayatWithText = $khotbah->ayatReferensis->filter(fn($a) => !empty($a->firman))->count();
              @endphp

              @if($ayatWithText === 0)
                <div class="ayat-box ayat-empty">
                  <span class="text-muted small">Teks ayat belum tersedia.</span>
                </div>
              @else
                @foreach($khotbah->ayatReferensis as $ayat)
                  <div class="ayat-box">
                    <div class="ayat-ref">
                      {{ \App\Helpers\KitabHelper::getNamaLengkap($ayat->kitab) }} {{ $ayat->pasal }}:{{ $ayat->ayat }}
                    </div>
                    <div class="ayat-text">
                      @if($ayat->firman)
                        {!! nl2br(e($ayat->firman)) !!}
                      @endif
                    </div>
                  </div>
                @endforeach
              @endif
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
  <style>
    /* ========== GUEST SHOW CONTAINER ========== */
    .guest-show-container {
      min-height: 100vh;
      background: linear-gradient(135deg, #F9FAFB 0%, #F3F4F6 100%);
      padding: 2rem 1rem;
    }

    .guest-show-wrapper {
      max-width: 920px;
      margin: 0 auto;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: white;
      border: 1px solid #e9ecef;
      color: #2d3436;
      font-weight: 600;
      transition: all 0.2s ease;
    }

    .back-btn:hover {
      background: #f8f9fa;
      border-color: #FFD93D;
      transform: translateX(-2px);
    }

    /* ========== DESIGN SYSTEM VARIABLES ========== */
    .khotbah-show {
      /* Brand Colors */
      --ukkp-primary: #FFD93D;
      --ukkp-secondary: #FF6B9D;
      --ukkp-accent: #4ECDC4;
      --ukkp-highlight: #FFA07A;
      --ukkp-dark: #2D3436;
      --ukkp-light: #F8F9FA;

      /* Gradients */
      --gradient-primary: linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%);
      --gradient-secondary: linear-gradient(135deg, #FF6B9D 0%, #4ECDC4 100%);

      /* Gray Scale */
      --gray-50: #F9FAFB;
      --gray-100: #F3F4F6;
      --gray-200: #E5E7EB;
      --gray-300: #D1D5DB;
      --gray-400: #9CA3AF;
      --gray-500: #6B7280;
      --gray-600: #4B5563;
      --gray-700: #374151;
      --gray-800: #1F2937;

      /* Functional */
      --border-radius-sm: 8px;
      --border-radius-md: 10px;
      --border-radius-lg: 12px;
      --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
      --shadow-md: 0 1px 3px rgba(0, 0, 0, 0.08);
      --shadow-lg: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* ========== HERO CARD ========== */
    .khotbah-show .khotbah-hero {
      background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF6 100%);
      border: 1px solid rgba(0, 0, 0, 0.06);
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08), 0 2px 6px rgba(0, 0, 0, 0.04);
      padding: 1.35rem;
      margin-bottom: 1rem;
      position: relative;
      overflow: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .khotbah-show .khotbah-hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #F4C430, #FFE9A8);
      border-radius: 16px 16px 0 0;
    }

    /* Topic Pills */
    .khotbah-show .khotbah-topik {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-bottom: 0.75rem;
    }

    .khotbah-show .topic-pill {
      background: rgba(13, 148, 136, 0.24);
      color: #044E47;
      font-size: 0.7rem;
      font-weight: 700;
      padding: 0.3rem 0.75rem;
      border-radius: 999px;
      border: 1.5px solid rgba(13, 148, 136, 0.55);
    }

    .khotbah-show .topic-pill.muted {
      background: rgba(13, 148, 136, 0.12);
      color: rgba(13, 148, 136, 0.7);
      border-color: rgba(13, 148, 136, 0.4);
    }

    /* Title & Meta */
    .khotbah-hero h3 {
      font-size: 1.35rem;
      font-weight: 700;
      color: #2D3436;
      margin-bottom: 0.5rem;
      line-height: 1.3;
    }

    .khotbah-meta {
      display: flex;
      gap: 1rem;
      font-size: 0.95rem;
      color: #374151;
      margin-bottom: 0.85rem;
      font-weight: 600;
      flex-wrap: wrap;
    }

    .khotbah-meta i {
      margin-right: 0.25rem;
      font-size: 1rem;
      color: #4B5563;
    }

    /* ========== ACTION BUTTONS ========== */
    .action-bar {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.65rem;
    }

    @media (min-width: 768px) {
      .action-bar {
        grid-template-columns: repeat(4, 1fr);
      }
    }

    .btn-action-khotbah {
      background: #FFFFFF;
      border: 1px solid #E5E7EB;
      border-radius: 10px;
      color: #4B5563;
      padding: 0.55rem 0.7rem;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      transition: all 0.2s ease;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }

    .btn-action-khotbah:hover {
      background: #F9FAFB;
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
      color: #374151;
      border-color: #D1D5DB;
    }

    .btn-action-khotbah i {
      font-size: 1rem;
    }

    /* ========== CONTENT CARDS ========== */
    .khotbah-show .content-card {
      background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF6 100%);
      border: 1px solid rgba(0, 0, 0, 0.06);
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08), 0 2px 6px rgba(0, 0, 0, 0.04);
      margin-bottom: 1rem;
      overflow: hidden;
      position: relative;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      flex-direction: column;
    }

    .khotbah-show .content-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 36px rgba(0, 0, 0, 0.12), 0 4px 12px rgba(0, 0, 0, 0.06);
    }

    .khotbah-show .content-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #F4C430, #FFE9A8);
      opacity: 0;
      transition: opacity 0.3s ease;
      border-radius: 16px 16px 0 0;
    }

    .khotbah-show .content-card:hover::before {
      opacity: 1;
    }

    /* Section Header */
    .khotbah-show .section-header {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 1rem 1.35rem;
      background: linear-gradient(180deg, #FAFBFC 0%, #F5F6F8 100%);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(0, 0, 0, 0.06);
      font-weight: 700;
      font-size: 0.95rem;
      color: #2D3436;
    }

    .khotbah-show .section-header .icon {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
      flex-shrink: 0;
      background: #FFFFFF;
      border: 1px solid rgba(0, 0, 0, 0.08);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    /* Pesan Utama */
    .khotbah-show .section-header.pesan {
      background: linear-gradient(135deg, rgba(255, 217, 61, 0.15), rgba(255, 217, 61, 0.08));
    }
    .khotbah-show .section-header.pesan .icon {
      color: #D4A500;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 252, 240, 0.9));
      border-color: rgba(212, 165, 0, 0.2);
    }

    /* Firman Tuhan */
    .khotbah-show .section-header.firman {
      background: linear-gradient(135deg, rgba(78, 205, 196, 0.15), rgba(78, 205, 196, 0.08));
    }
    .khotbah-show .section-header.firman .icon {
      color: #2B9B93;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(240, 253, 252, 0.9));
      border-color: rgba(78, 205, 196, 0.2);
    }

    /* Ayat Referensi */
    .khotbah-show .section-header.ayat-header {
      background: linear-gradient(135deg, rgba(78, 205, 196, 0.24), rgba(78, 205, 196, 0.14));
    }
    .khotbah-show .section-header.ayat-header .icon {
      color: #2B9B93;
      background: rgba(78, 205, 196, 0.15);
      border-color: rgba(78, 205, 196, 0.3);
    }

    /* Content Text */
    .khotbah-show .content-text {
      padding: 1.5rem 1.35rem;
      line-height: 1.7;
      font-size: 0.95rem;
      color: #2D3436;
      text-align: justify;
      flex: 1;
      background: #FFFFFF;
    }

    .khotbah-show .content-text p {
      margin-bottom: 1rem;
      line-height: 1.7;
    }

    .khotbah-show .content-text p:last-child {
      margin-bottom: 0;
    }

    /* Ayat Box */
    .ayat-box {
      background: linear-gradient(135deg, #FFFFFF 0%, #FFFDF6 100%);
      border: 1px solid rgba(13, 148, 136, 0.2);
      border-left: 3px solid #4ECDC4;
      border-radius: 10px;
      padding: 0.85rem 1rem;
      margin-bottom: 0.75rem;
      font-size: 0.85rem;
      color: #2D3436;
      font-weight: 500;
      display: block;
    }

    .ayat-ref {
      font-weight: 700;
      color: #2B9B93;
      margin-bottom: 0.5rem;
      display: block;
    }

    .ayat-text {
      line-height: 1.6;
      font-weight: 400;
      color: #2D3436;
    }

    /* Ayat Empty State */
    .ayat-box.ayat-empty {
      border-left-color: rgba(13, 148, 136, 0.4);
      background: linear-gradient(135deg, rgba(78, 205, 196, 0.08) 0%, rgba(78, 205, 196, 0.04) 100%);
      padding: 1.25rem 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-style: italic;
    }
      max-width: 920px;
      margin: 0 auto;
    }

    @media (max-width: 768px) {
      .khotbah-show .content-card {
        border-radius: 12px;
      }

      .khotbah-show .section-header {
        padding: 0.85rem 1rem;
      }

      .khotbah-show .content-text {
        padding: 1rem 1rem;
        font-size: 0.9rem;
      }
    }
/* =========================================================
   FIX WIDTH: SAMAKAN HERO & CONTENT CARD (GUEST SHOW)
   ========================================================= */
.guest-show-wrapper{
  max-width: 920px;
  margin: 0 auto;
  width: 100%;
}

.khotbah-show,
.khotbah-show .khotbah-hero,
.khotbah-content-guest{
  width: 100%;
}

.khotbah-show .content-card,
.khotbah-show .ayat-card{
  width: 100%;
}

@media (max-width: 768px){
  .guest-show-container{ padding: 1rem 0.75rem; }
  .guest-show-wrapper{ max-width: 100%; }
}


  </style>
@endpush

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const authRequiredButtons = document.querySelectorAll('[data-auth-required="1"]');

      authRequiredButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();

          Swal.fire({
            title: 'Harap Login Terlebih Dahulu',
            text: 'Silakan masuk atau daftar untuk menggunakan fitur ini.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Masuk',
            cancelButtonText: 'Daftar',
            confirmButtonColor: '#FFD93D',
            cancelButtonColor: '#6c757d',
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = '{{ route("login") }}';
            } else if (result.dismiss === Swal.DismissReason.cancel) {
              window.location.href = '{{ route("register") }}';
            }
          });
        });
      });
    });
  </script>
@endpush
