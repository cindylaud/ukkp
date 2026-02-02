{{-- resources/views/jemaat/khotbah/belum-dibaca.blade.php --}}

@extends('layouts.jemaat')
@section('title', 'Khotbah Belum Dibaca')

@section('content')

<!-- ================= HERO ================= -->
<div class="page-hero mb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <a href="{{ route('jemaat.dashboard') }}" class="btn-icon-back">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali</span>
    </a>
  </div>
  <h2 class="page-title">Khotbah Belum Dibaca</h2>
  <p class="page-subtitle">{{ $khotbahs->total() }} khotbah menunggu Anda untuk dibaca</p>
</div>

<!-- ================= LIST KHOTBAHS ================= -->
<div class="row g-3 mb-5">
  @forelse($khotbahs as $khotbah)
    <div class="col-lg-6">
      <div class="khotbah-card-modern">
        
        <!-- TOPIK BADGE -->
        @if($khotbah->topiks->count())
          <span class="topic-badge">{{ $khotbah->topiks->first()->nama_topik }}</span>
        @endif

        <!-- TITLE -->
        <a href="{{ route('khotbah.show', $khotbah->id_khotbah) }}" class="text-decoration-none">
          <h5 class="card-title-modern">{{ $khotbah->judul }}</h5>
        </a>

        <!-- META -->
        <div class="card-meta-modern">
          <span>
            <i class="bi bi-person"></i>
            {{ $khotbah->nama_pengkhotbah_display }}
          </span>
          <span>
            <i class="bi bi-calendar3"></i>
            {{ $khotbah->tanggal_khotbah ? \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->locale('id')->translatedFormat('d F Y') : '-' }}
          </span>
          @if($khotbah->estimasi)
            <span>
              <i class="bi bi-clock"></i>
              {{ $khotbah->estimasi }} menit
            </span>
          @endif
        </div>

        <!-- SUMMARY -->
        <p class="card-summary-modern">
          {{ Str::limit($khotbah->ringkasan_awal ?? $khotbah->ringkasan_final, 140) }}
        </p>

        <!-- BUTTON -->
        <a href="{{ route('khotbah.show', $khotbah->id_khotbah) }}" class="btn-read-modern">
          <i class="bi bi-book-half me-2"></i>Baca Khotbah
        </a>

      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="empty-state-modern">
        <div class="empty-icon">✓</div>
        <h5>Semua Khotbah Sudah Dibaca!</h5>
        <p>Anda telah menyelesaikan semua khotbah yang tersedia.</p>
      </div>
    </div>
  @endforelse
</div>

<!-- ================= PAGINATION ================= -->
@if($khotbahs->hasPages())
  <div class="d-flex justify-content-center">
    {{ $khotbahs->links('vendor.pagination.bootstrap-5') }}
  </div>
@endif

@endsection

@push('styles')
<style>
/* ===== HERO ===== */
.page-hero {
  padding: 8px 0;
}

.btn-icon-back {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 14px;
  background: var(--jemaat-surface-soft);
  border: 1px solid var(--jemaat-border-light);
  border-radius: var(--jemaat-radius-md);
  color: var(--jemaat-text-main);
  text-decoration: none;
  font-weight: 600;
  font-size: 0.9rem;
  transition: all 0.3s ease;
}

.btn-icon-back:hover {
  background: var(--jemaat-primary-soft);
  border-color: var(--jemaat-primary);
  color: var(--jemaat-primary);
}

.page-title {
  font-size: 2rem;
  font-weight: 800;
  color: var(--jemaat-text-main);
  margin-bottom: 8px;
}

.page-subtitle {
  font-size: 1rem;
  color: var(--jemaat-text-muted);
  margin-bottom: 0;
}

/* ===== CARD ===== */
.khotbah-card-modern {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  border-radius: var(--jemaat-radius-lg);
  padding: 24px;
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.khotbah-card-modern::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--jemaat-accent), #44A08D);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.khotbah-card-modern:hover {
  transform: translateY(-4px);
  box-shadow: var(--jemaat-shadow-card-hover);
  border-color: rgba(78, 205, 196, 0.2);
}

.khotbah-card-modern:hover::before {
  opacity: 1;
}

/* ===== TOPIC BADGE ===== */
.topic-badge {
  display: inline-block;
  padding: 6px 12px;
  background: linear-gradient(135deg, var(--jemaat-primary-soft), #FFE9A8);
  color: var(--jemaat-text-main);
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 12px;
}

/* ===== TITLE ===== */
.card-title-modern {
  font-weight: 800;
  font-size: 1.15rem;
  line-height: 1.4;
  color: var(--jemaat-text-main);
  margin-bottom: 10px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* ===== META ===== */
.card-meta-modern {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  font-size: 0.85rem;
  color: var(--jemaat-text-muted);
  margin-bottom: 12px;
}

.card-meta-modern i {
  margin-right: 4px;
  font-size: 0.8rem;
}

/* ===== SUMMARY ===== */
.card-summary-modern {
  font-size: 0.9rem;
  color: var(--jemaat-text-muted);
  line-height: 1.6;
  margin-bottom: 16px;
  flex: 1;
}

/* ===== BUTTON ===== */
.btn-read-modern {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 46px;
  border-radius: var(--jemaat-radius-md);
  background: linear-gradient(135deg, var(--jemaat-accent), #44A08D);
  color: white;
  font-weight: 700;
  font-size: 0.9rem;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(78, 205, 196, 0.25);
  transition: all 0.3s ease;
}

.btn-read-modern:hover {
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(78, 205, 196, 0.35);
}

/* ===== EMPTY STATE ===== */
.empty-state-modern {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  padding: 80px 40px;
  text-align: center;
  border-radius: var(--jemaat-radius-lg);
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
}

.empty-icon {
  font-size: 4rem;
  color: var(--jemaat-accent);
  margin-bottom: 16px;
  font-weight: 700;
}

.empty-state-modern h5 {
  color: var(--jemaat-text-main);
  font-weight: 700;
  margin-bottom: 8px;
}

.empty-state-modern p {
  color: var(--jemaat-text-muted);
  margin-bottom: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .page-title {
    font-size: 1.5rem;
  }

  .khotbah-card-modern {
    padding: 20px;
  }

  .card-title-modern {
    font-size: 1rem;
  }

  .card-meta-modern {
    font-size: 0.75rem;
  }

  .empty-state-modern {
    padding: 60px 20px;
  }

  .empty-icon {
    font-size: 3rem;
  }
}
</style>
@endpush
