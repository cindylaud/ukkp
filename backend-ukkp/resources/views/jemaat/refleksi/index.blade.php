@extends('layouts.jemaat')

@section('title', 'Refleksi Saya')

@section('content')

<!-- ================= HERO ================= -->
<div class="khotbah-hero mb-4">
  <h3 class="fw-bold mb-1">Refleksi Saya</h3>
  <p class="text-muted mb-0">
    Catatan pribadi dari setiap khotbah yang kamu baca
  </p>
</div>

@if($refleksis->count() === 0)

<!-- ================= EMPTY STATE ================= -->
<div class="empty-card text-center">
  <div class="mb-3" style="font-size:3rem;opacity:.6;">📝</div>
  <h5 class="fw-bold mb-2">Belum Ada Refleksi</h5>
  <p class="text-muted mb-4">
    Mulai menulis refleksi dari khotbah yang kamu baca
  </p>
  <a href="{{ route('khotbah.index') }}" class="btn-read" style="max-width:220px;margin:auto;">
    <i class="bi bi-book me-2"></i>
    Lihat Khotbah
  </a>
</div>

@else

<!-- ================= LIST REFLEKSI ================= -->
<div class="row g-3 mb-4">
@foreach($refleksis as $r)
  <div class="col-12">
    <div class="khotbah-card">

      <!-- TAG TANGGAL -->
      <div class="khotbah-topik">
        <span class="topic-pill">
          {{ $r->created_at ? $r->created_at->format('d M Y') : 'Tanggal tidak tersedia' }}
        </span>
      </div>

      <!-- JUDUL KHOTBAH -->
      <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="text-decoration-none">
        <h5 class="khotbah-title">
          {{ $r->khotbah->judul }}
        </h5>
      </a>

      <!-- META -->
      <div class="khotbah-meta">
        <span>
          <i class="bi bi-person"></i>
          {{ $r->khotbah->nama_pengkhotbah_display }}
        </span>
        <span>
          <i class="bi bi-clock"></i>
          {{ $r->created_at ? $r->created_at->format('H:i') : '-' }}
        </span>
      </div>

      <!-- ISI REFLEKSI -->
      <p class="khotbah-summary">
        {{ $r->isi_refleksi }}
      </p>

      <!-- ACTION -->
      <div class="d-flex align-items-center gap-2 mt-3">
  <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}"
     class="btn-read-sm flex-grow-1">
    <i class="bi bi-book-half"></i>
    <span>Baca Khotbah</span>
  </a>

  <form action="{{ route('khotbah.refleksi.destroy', [$r->khotbah->id_khotbah, $r->id_refleksi]) }}"
        method="POST"
        onsubmit="return confirm('Hapus refleksi ini?')">
    @csrf
    @method('DELETE')
    <button class="btn-delete-sm" type="submit">
      <i class="bi bi-trash"></i>
    </button>
  </form>
</div>


    </div>
  </div>
@endforeach
</div>

<!-- ================= PAGINATION ================= -->
<div class="d-flex justify-content-center">
  {{ $refleksis->links('vendor.pagination.bootstrap-5') }}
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

/* ===== TAG ===== */
.khotbah-topik {
  display: flex;
  gap: 6px;
  margin-bottom: 12px;
}

.topic-pill {
  background: linear-gradient(135deg, var(--jemaat-primary-soft), #FFE9A8);
  color: var(--jemaat-text-main);
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 6px 12px;
  border-radius: 20px;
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

/* ===== BUTTONS ===== */
.btn-read-sm {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  height: 40px;
  padding: 0 16px;
  border-radius: var(--jemaat-radius-md);
  background: linear-gradient(135deg, var(--jemaat-accent), #44A08D);
  color: white;
  font-weight: 700;
  font-size: 0.9rem;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(78, 205, 196, 0.25);
  transition: all 0.3s ease;
  flex: 1;
}

.btn-read-sm i {
  font-size: 0.9rem;
}

.btn-read-sm:hover {
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(78, 205, 196, 0.35);
}

.btn-delete-sm {
  width: 40px;
  height: 40px;
  border-radius: var(--jemaat-radius-md);
  border: 1px solid #F3D2D2;
  background: #FFF1F1;
  color: #B23B3B;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  flex-shrink: 0;
}

.btn-delete-sm i {
  font-size: 0.9rem;
}

.btn-delete-sm:hover {
  background: #FEE2E2;
  border-color: #F87171;
  color: #DC2626;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(248, 113, 113, 0.2);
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
