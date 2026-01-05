@push('styles')
<style>
/* ===== DELETED CARD ===== */
.deleted-card {
  background: #fff8f8;
  border: 1px solid #f8d7da;
  border-radius: var(--jemaat-radius-lg);
  box-shadow: var(--jemaat-shadow-card);
}
</style>
@endpush
{{-- resources/views/jemaat/kesaksian/mine.blade.php --}}

@extends('layouts.jemaat')
@section('title', 'Kesaksian Saya')

@section('content')
@php use Illuminate\Support\Str; @endphp

<!-- ================= HERO ================= -->
<div class="page-hero mb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <a href="{{ route('jemaat.dashboard') }}" class="btn-icon-back">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali</span>
    </a>
  </div>
  <h2 class="page-title">Kesaksian Dibagikan</h2>
  <p class="page-subtitle">{{ $activeKesaksians->total() }} kesaksian aktif telah Anda bagikan</p>
</div>

<!-- ================= LIST ================= -->
<div class="row g-3 mb-5">
  @forelse($activeKesaksians as $kesaksian)
    @php
      $preview = optional($kesaksian->panduan)->kehidupan_sesudah
        ?? optional($kesaksian->panduan)->perjumpaan
        ?? optional($kesaksian->panduan)->kondisi_sebelum
        ?? '';
      $kategoriList = $kesaksian->kategoris?->pluck('nama_kategori')->filter()->implode(', ');
    @endphp
    <div class="col-lg-6">
      <div class="shared-card">
        <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
          <span class="badge-status">
            <i class="bi bi-shield-check"></i>
            {{ $kesaksian->statusKesaksian->nama_status ?? 'Tanpa status' }}
          </span>
          <span class="badge-type">
            <i class="bi bi-pen"></i>
            {{ ucfirst($kesaksian->tipe_penulisan ?? 'bebas') }}
          </span>
        </div>

        <a href="{{ route('kesaksian.show', $kesaksian->id_kesaksian) }}" class="text-decoration-none">
          <h5 class="shared-title">{{ $kesaksian->judul }}</h5>
        </a>

        <div class="shared-meta">
          <span class="meta-item">
            <i class="bi bi-calendar3"></i>
            Ditulis {{ $kesaksian->created_at?->translatedFormat('d M Y') ?? '-' }}
          </span>
          @if($kategoriList)
            <span class="meta-item">
              <i class="bi bi-tag"></i>
              {{ $kategoriList }}
            </span>
          @endif
        </div>

        <p class="shared-summary">
          {{ Str::limit($preview ?: 'Belum ada isi kesaksian.', 180) }}
        </p>

        <a href="{{ route('kesaksian.show', $kesaksian->id_kesaksian) }}" class="btn-read-modern mt-3">
          <i class="bi bi-eye me-2"></i>Lihat Detail
        </a>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="empty-state-modern">
        <div class="empty-icon">📤</div>
        <h5>Belum Ada Kesaksian Dibagikan</h5>
        <p>Tulis kesaksian pertamamu dan bagikan perjalanan imanmu.</p>
        <a href="{{ route('kesaksian.create') }}" class="btn-read-modern mt-4" style="max-width: 240px; margin-left: auto; margin-right: auto;">
          <i class="bi bi-pencil-square me-2"></i>Tulis Kesaksian
        </a>
      </div>
    </div>
  @endforelse
</div>

<!-- ================= PAGINATION ================= -->
@if($activeKesaksians->hasPages())
  <div class="d-flex justify-content-center">
    {{ $activeKesaksians->links('vendor.pagination.bootstrap-5') }}
  </div>
@endif

<!-- ================= DELETED SECTION ================= -->
<div class="mb-5">
  <h4 class="mt-4 mb-3">Kesaksian Dihapus</h4>

  @if($deletedKesaksians->count())
    <div class="row g-3">
      @foreach($deletedKesaksians as $deleted)
        <div class="col-lg-6">
          <div class="deleted-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="badge bg-danger-subtle text-danger fw-semibold">Dihapus Admin</span>
              <span class="text-muted small">{{ $deleted->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
            </div>
            <h5 class="mb-2">{{ $deleted->judul }}</h5>
            <p class="text-muted mb-0">Alasan: {{ $deleted->deleted_reason['reason'] ?? 'Kesaksian Anda dihapus oleh admin.' }}</p>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="empty-state-modern">
      <div class="empty-icon">🗑️</div>
      <h5>Tidak ada kesaksian dihapus</h5>
      <p>Semua kesaksian Anda masih aktif ditinjau.</p>
    </div>
  @endif
</div>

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

/* ===== BADGES ===== */
.badge-status,
.badge-type {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.3px;
}

.badge-status {
  background: linear-gradient(135deg, #ECFEFF, #E0F2FE);
  color: #0F172A;
}

.badge-type {
  background: linear-gradient(135deg, #FEF3C7, #FFEDD5);
  color: #92400E;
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
  margin-bottom: 0;
}
</style>
@endpush
