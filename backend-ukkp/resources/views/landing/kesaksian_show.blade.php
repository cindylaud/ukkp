@extends('layouts.guest')

@section('title', $kesaksian->judul ?? 'Kesaksian')

@section('content')
<div class="guest-show-container">
  <div class="guest-show-wrapper">
    <!-- Back Button -->
    <div class="mb-4">
      <a href="{{ route('landing') }}" class="btn btn-light back-btn">
        <i class="bi bi-chevron-left"></i> Kembali
      </a>
    </div>

    <!-- CARD UTAMA -->
    <div class="faith-card mb-4">
      <div class="card-body p-4 p-lg-5">

        <!-- TAG & TANGGAL -->
        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
          @if($kesaksian->kategoris->count() > 0)
            @foreach($kesaksian->kategoris->take(3) as $kat)
              <span class="badge badge-faith">
                {{ $kat->nama_kategori }}
              </span>
            @endforeach
            @if($kesaksian->kategoris->count() > 3)
              <span class="badge badge-faith" title="{{implode(', ', $kesaksian->kategoris->skip(3)->pluck('nama_kategori')->toArray())}}">
                +{{ $kesaksian->kategoris->count() - 3 }} lainnya
              </span>
            @endif
          @else
            <span class="badge badge-faith">
              Umum
            </span>
          @endif
          <span class="badge bg-light text-muted">
            {{ $kesaksian->created_at?->format('d M Y') ?? '-' }}
          </span>
        </div>

        <!-- JUDUL -->
        <h2 class="fw-bold mb-2 text-dark" style="line-height:1.45">
          {{ $kesaksian->judul }}
        </h2>

        <!-- PENULIS -->
        <p class="text-muted small mb-4">
          Oleh <strong>{{ $kesaksian->display_author }}</strong>
        </p>

        <!-- CONTENT -->
        <div class="content-text">
          @if($kesaksian->tipe_penulisan === 'panduan' && $kesaksian->panduan)
            <section class="faith-section">
              <h6 class="section-title">Kondisi Sebelum</h6>
              <p>{!! nl2br(e($kesaksian->panduan->kondisi_sebelum)) !!}</p>
            </section>

            <section class="faith-section">
              <h6 class="section-title">Perjumpaan dengan Tuhan</h6>
              <p>{!! nl2br(e($kesaksian->panduan->perjumpaan)) !!}</p>
            </section>

            <section class="faith-section">
              <h6 class="section-title">Kehidupan Sesudah</h6>
              <p>{!! nl2br(e($kesaksian->panduan->kehidupan_sesudah)) !!}</p>
            </section>
          @else
            <p style="white-space:pre-line; line-height:1.7;">
              {{ $kesaksian->isi_kesaksian ?? $kesaksian->panduan->kehidupan_sesudah ?? 'Belum ada isi kesaksian.' }}
            </p>
          @endif
        </div>

        <!-- ACTION BAR - Guest Mode -->
        <div class="action-bar mt-4">
          <button type="button" class="btn-action-kesaksian" data-auth-required="1">
            <i class="bi bi-heart"></i>
            <span>Suka</span>
          </button>
          <button type="button" class="btn-action-kesaksian" data-auth-required="1">
            <i class="bi bi-chat-left"></i>
            <span>Komentar</span>
          </button>
          <button type="button" class="btn-action-kesaksian" data-auth-required="1">
            <i class="bi bi-share"></i>
            <span>Bagikan</span>
          </button>
          <button type="button" class="btn-action-kesaksian" data-auth-required="1">
            <i class="bi bi-flag"></i>
            <span>Lapor</span>
          </button>
        </div>
      </div>
    </div>

    <!-- KOMENTAR SECTION -->
    <div class="mt-5">
      <div class="card border-0 mb-4" style="background:linear-gradient(135deg,#FEF3C7 0%,#FDE68A 100%); border-radius:14px;">
        <div class="card-body p-4">
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <i class="bi bi-info-circle" style="color:#F59E0B; font-size:1.25rem;"></i>
            <strong style="color:#92400E;">Login untuk memberi komentar</strong>
          </div>
          <div class="mt-3">
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary me-2" style="background:linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%); border:none; color:#2D3436; font-weight:600;">
              <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
            </a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-outline-secondary" style="border-color:#D97706; color:#92400E;">
              <i class="bi bi-person-plus me-1"></i>Daftar
            </a>
          </div>
        </div>
      </div>

      <!-- COMMENTS LIST -->
      <div id="komentarContainer">
        <h5 class="mb-3">Komentar ({{ $comments->count() }})</h5>
        
        @forelse($comments as $comment)
          <div class="card border-0 mb-3" style="background:#fff; border-radius:12px; border-left:3px solid var(--ukkp-primary, #FFD93D);">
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

  /* ===== CARD UTAMA ===== */
  .faith-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 14px 36px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .faith-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 48px rgba(0, 0, 0, 0.12);
  }

  .faith-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(to right, #FFD93D, #4ECDC4);
  }

  /* ===== CONTENT ===== */
  .content-text {
    line-height: 1.9;
    color: #2D3436;
    text-align: justify;
  }

  .content-text p {
    margin-bottom: 1rem;
  }

  .content-text p:last-child {
    margin-bottom: 0;
  }

  /* ===== SECTION ===== */
  .faith-section {
    margin-bottom: 2rem;
  }

  .section-title {
    font-weight: 700;
    color: #4B5563;
    margin-bottom: 0.75rem;
    font-size: 1rem;
  }

  /* ===== BADGE ===== */
  .badge-faith {
    background: rgba(255, 217, 61, 0.2);
    color: #8F6B00;
    font-weight: 600;
    border-radius: 8px;
    border: 1px solid rgba(255, 217, 61, 0.4);
  }

  /* ===== ACTION BAR ===== */
  .action-bar {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.65rem;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #E5E7EB;
  }

  @media (min-width: 768px) {
    .action-bar {
      grid-template-columns: repeat(4, 1fr);
    }
  }

  .btn-action-kesaksian {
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

  .btn-action-kesaksian:hover {
    background: #F9FAFB;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
    color: #374151;
    border-color: #D1D5DB;
  }

  .btn-action-kesaksian i {
    font-size: 1rem;
  }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 768px) {
    .guest-show-wrapper {
      padding: 0 0.75rem;
    }

    .faith-card .card-body {
      padding: 1.25rem !important;
    }

    .content-text {
      font-size: 0.95rem;
      line-height: 1.8;
    }

    .action-bar {
      gap: 0.5rem;
    }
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
