@extends('layouts.jemaat')

@section('title', 'Bookmark Khotbah')

@section('content')

<!-- ================= HERO ================= -->
<div class="khotbah-hero mb-4">
  <h3 class="fw-bold mb-1">Khotbah Tersimpan</h3>
  <p class="text-muted mb-0">
    Khotbah yang kamu simpan untuk dibaca nanti
  </p>
</div>

@if($bookmarks->count() === 0)

<!-- ================= EMPTY STATE ================= -->
<div class="empty-card text-center">
  <div class="mb-3" style="font-size:3rem;opacity:.6;">🔖</div>
  <h5 class="fw-bold mb-2">Belum Ada Khotbah Disimpan</h5>
  <p class="text-muted mb-4">
    Simpan khotbah yang kamu suka untuk akses cepat
  </p>
  <a href="{{ route('khotbah.index') }}" class="btn-read" style="max-width:220px;margin:auto;">
    <i class="bi bi-book me-2"></i>
    Lihat Khotbah
  </a>
</div>

@else

<!-- ================= LIST BOOKMARKS ================= -->
<div class="row g-3 mb-4">
@foreach($bookmarks as $b)
  <div class="col-12">
    <div class="khotbah-card">

      <!-- JUDUL KHOTBAH -->
      <a href="{{ route('khotbah.show', $b->khotbah->id_khotbah) }}" class="text-decoration-none">
        <h5 class="khotbah-title">
          {{ $b->khotbah->judul }}
        </h5>
      </a>

      <!-- META -->
      <div class="khotbah-meta">
        <span>
          <i class="bi bi-person"></i>
          {{ $b->khotbah->nama_pengkhotbah }}
        </span>
        <span>
          <i class="bi bi-calendar3"></i>
          {{ $b->khotbah->tanggal_khotbah ? \Carbon\Carbon::parse($b->khotbah->tanggal_khotbah)->locale('id')->translatedFormat('d F Y') : '-' }}
        </span>
      </div>

      <!-- RINGKASAN (singkat) -->
      <p class="khotbah-summary">
        {{ \Illuminate\Support\Str::limit($b->khotbah->ringkasan_final ?? $b->khotbah->ringkasan_awal ?? 'Belum ada ringkasan.', 180) }}
      </p>

      <!-- ACTION -->
      <a href="{{ route('khotbah.show', $b->khotbah->id_khotbah) }}"
         class="btn-read mt-3">
        <i class="bi bi-book-half me-2"></i>
        Baca Khotbah
      </a>

    </div>
  </div>
@endforeach
</div>

<!-- ================= PAGINATION ================= -->
<div class="d-flex justify-content-center">
  {{ $bookmarks->links('vendor.pagination.bootstrap-5') }}
</div>

@endif
@endsection

@push('styles')
<style>
/* ===== HERO ===== */
.khotbah-hero {
  padding: 24px;
  border-radius: var(--jemaat-radius-lg);
  background: linear-gradient(135deg, var(--jemaat-primary) 0%, #FFE9A8 100%);
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: var(--jemaat-shadow-primary);
  position: relative;
  overflow: hidden;
}

.khotbah-hero::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -20%;
  width: 200px;
  height: 200px;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 50%;
  filter: blur(40px);
}

.khotbah-hero h3 {
  position: relative;
  z-index: 1;
  color: var(--jemaat-text-main);
  font-weight: 700;
  margin-bottom: 4px;
}

.khotbah-hero p {
  position: relative;
  z-index: 1;
  color: rgba(45, 52, 54, 0.85);
  margin-bottom: 0;
}

/* ===== CARD ===== */
.khotbah-card {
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
}

.khotbah-card::before {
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

.khotbah-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--jemaat-shadow-card-hover);
  border-color: rgba(78, 205, 196, 0.2);
}

.khotbah-card:hover::before {
  opacity: 1;
}

/* ===== TITLE ===== */
.khotbah-title {
  font-weight: 800;
  font-size: 1.15rem;
  line-height: 1.4;
  color: var(--jemaat-text-main);
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  margin-bottom: 10px;
}

/* ===== META ===== */
.khotbah-meta {
  display: flex;
  gap: 16px;
  font-size: 0.85rem;
  color: var(--jemaat-text-muted);
  margin-bottom: 12px;
  flex-wrap: wrap;
}

.khotbah-meta i {
  margin-right: 4px;
  font-size: 0.8rem;
}

/* ===== CONTENT ===== */
.khotbah-summary {
  font-size: 0.9rem;
  color: var(--jemaat-text-muted);
  line-height: 1.6;
  white-space: pre-wrap;
  margin-bottom: 16px;
  flex: 1;
}

/* ===== BUTTON ===== */
.btn-read {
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

.btn-read:hover {
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(78, 205, 196, 0.35);
}

/* ===== EMPTY STATE ===== */
.empty-card {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  padding: 60px 24px;
  text-align: center;
  border-radius: var(--jemaat-radius-lg);
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
}

.empty-card > div {
  font-size: 3.5rem;
  opacity: 0.3;
  filter: drop-shadow(0 2px 8px rgba(244, 196, 48, 0.2));
  margin-bottom: 16px;
}

.empty-card h5 {
  color: var(--jemaat-text-main);
  font-weight: 700;
  margin-bottom: 8px;
}

.empty-card p {
  color: var(--jemaat-text-muted);
  margin-bottom: 16px;
}

/* ===== PAGINATION ===== */
.pagination {
  gap: 8px;
}

.pagination .page-item {
  margin: 0;
}

.pagination .page-link {
  padding: 8px 16px;
  border-radius: var(--jemaat-radius-md);
  border: 1px solid var(--jemaat-border-light);
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--jemaat-text-main);
  background: white;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
  transition: all 0.2s ease;
}

.pagination .page-link:hover {
  background: var(--jemaat-primary-soft);
  border-color: var(--jemaat-primary);
  transform: translateY(-1px);
  box-shadow: 0 4px 10px rgba(244, 196, 48, 0.15);
}

.pagination .page-item.active .page-link {
  background: linear-gradient(135deg, var(--jemaat-primary), #F39C12);
  color: var(--jemaat-text-main);
  border: none;
  box-shadow: 0 4px 14px rgba(244, 196, 48, 0.3);
}

.pagination .page-item.disabled .page-link {
  background: var(--jemaat-border-soft);
  color: var(--jemaat-text-light);
  border-color: var(--jemaat-border);
  box-shadow: none;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .khotbah-hero {
    padding: 20px;
  }

  .khotbah-card {
    padding: 20px;
  }

  .khotbah-title {
    font-size: 1rem;
  }
}
</style>
@endpush
