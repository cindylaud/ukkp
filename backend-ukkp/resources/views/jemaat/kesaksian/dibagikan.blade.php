{{-- resources/views/jemaat/kesaksian/dibagikan.blade.php --}}

@extends('layouts.jemaat')
@section('title', 'Kesaksian Dibagikan')

@section('content')

<!-- ================= HERO ================= -->
<div class="page-hero mb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <a href="{{ route('jemaat.dashboard') }}" class="btn-icon-back">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali</span>
    </a>
  </div>
  <h2 class="page-title">Kesaksian Dibagikan</h2>
  <p class="page-subtitle">{{ $shares->total() }} kesaksian telah Anda bagikan</p>
</div>

<!-- ================= LIST SHARES ================= -->
<div class="row g-3 mb-5">
  @forelse($shares as $share)
    <div class="col-lg-6">
      <div class="shared-card">
        
        <!-- PENULIS ASLI -->
        <span class="badge-shared-by">
          <i class="bi bi-person-circle"></i>
          {{ $share->kesaksian->user->nama ?? 'Anonim' }}
        </span>

        <!-- TITLE -->
        <a href="{{ route('kesaksian.show', $share->kesaksian->id_kesaksian) }}" class="text-decoration-none">
          <h5 class="shared-title">{{ $share->kesaksian->judul }}</h5>
        </a>

        <!-- META -->
        <div class="shared-meta">
          <span class="meta-item">
            <i class="bi bi-calendar3"></i>
            Dibagikan {{ $share->tanggal_bagi?->translatedFormat('d M Y') ?? '-' }}
          </span>
        </div>

        <!-- SUMMARY -->
        <p class="shared-summary">
          {{ Str::limit($share->kesaksian->kondisi_sebelum ?? $share->kesaksian->isi_kesaksian, 150) }}
        </p>

        <!-- ACTION -->
        <a href="{{ route('kesaksian.show', $share->kesaksian->id_kesaksian) }}" class="btn-read-modern mt-3">
          <i class="bi bi-book-half me-2"></i>Baca Kesaksian
        </a>

      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="empty-state-modern">
        <div class="empty-icon">📤</div>
        <h5>Belum Ada Kesaksian Dibagikan</h5>
        <p>Bagikan kesaksian yang menginspirasi untuk membantu jemaat lain.</p>
        <a href="{{ route('kesaksian.index') }}" class="btn-read-modern mt-4" style="max-width: 220px; margin-left: auto; margin-right: auto;">
          <i class="bi bi-book-half me-2"></i>Lihat Kesaksian
        </a>
      </div>
    </div>
  @endforelse
</div>

<!-- ================= PAGINATION ================= -->
@if($shares->hasPages())
  <div class="d-flex justify-content-center">
    {{ $shares->links('vendor.pagination.bootstrap-5') }}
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

/* ===== SHARED CARD ===== */
.shared-card {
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

.shared-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #06B6D4, #0891B2);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.shared-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--jemaat-shadow-card-hover);
  border-color: rgba(6, 182, 212, 0.2);
}

.shared-card:hover::before {
  opacity: 1;
}

/* ===== BADGE ===== */
.badge-shared-by {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  background: linear-gradient(135deg, #EFF6FF, #F0F9FF);
  color: #1E40AF;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 12px;
}

.badge-shared-by i {
  font-size: 0.8rem;
}

/* ===== TITLE ===== */
.shared-title {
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
.shared-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  font-size: 0.85rem;
  color: var(--jemaat-text-muted);
  margin-bottom: 12px;
}

.meta-item {
  display: flex;
  align-items: center;
  gap: 4px;
}

.meta-item i {
  font-size: 0.8rem;
}

/* ===== SUMMARY ===== */
.shared-summary {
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
  background: linear-gradient(135deg, #06B6D4, #0891B2);
  color: white;
  font-weight: 700;
  font-size: 0.9rem;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(6, 182, 212, 0.25);
  transition: all 0.3s ease;
}

.btn-read-modern:hover {
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(6, 182, 212, 0.35);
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
  margin-bottom: 16px;
}

.empty-state-modern h5 {
  color: var(--jemaat-text-main);
  font-weight: 700;
  margin-bottom: 8px;
}

.empty-state-modern p {
  color: var(--jemaat-text-muted);
  margin-bottom: 24px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .page-title {
    font-size: 1.5rem;
  }

  .shared-card {
    padding: 20px;
  }

  .shared-title {
    font-size: 1rem;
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
