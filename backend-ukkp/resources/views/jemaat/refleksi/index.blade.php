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
    <div class="refleksi-card">
      
      <!-- CARD HEADER -->
      <div class="refleksi-header">
        <!-- Badge Tanggal -->
        <div class="refleksi-date-badge">
          <i class="bi bi-calendar-check"></i>
          <span>{{ $r->created_at ? $r->created_at->translatedFormat('d F Y') : 'Tanggal tidak tersedia' }}</span>
        </div>

        <!-- Judul Khotbah -->
        <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="refleksi-khotbah-title">
          {{ $r->khotbah->judul }}
        </a>

        <!-- Metadata -->
        <div class="refleksi-meta">
          <span class="meta-item">
            <i class="bi bi-person-circle"></i>
            {{ $r->khotbah->nama_pengkhotbah_display }}
          </span>
          <span class="meta-divider">•</span>
          <span class="meta-item">
            <i class="bi bi-clock-history"></i>
            {{ $r->created_at ? $r->created_at->format('H:i') : '-' }}
          </span>
        </div>
      </div>

      <!-- DIVIDER -->
      <hr class="refleksi-divider">

      <!-- ISI REFLEKSI -->
      <div class="refleksi-content">
        <p class="refleksi-text" data-full-text="{{ $r->isi_refleksi }}">
          {{ $r->isi_refleksi }}
        </p>
      </div>

      <!-- ACTION AREA -->
      <div class="refleksi-actions">
        <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}"
           class="btn-action btn-read">
          <i class="bi bi-book-open"></i>
          <span>Baca Khotbah</span>
        </a>

        <form action="{{ route('khotbah.refleksi.destroy', [$r->khotbah->id_khotbah, $r->id_refleksi]) }}"
              method="POST"
              class="form-delete"
              onsubmit="return confirm('Yakin ingin menghapus refleksi ini?')">
          @csrf
          @method('DELETE')
          <button class="btn-action btn-delete" type="submit" title="Hapus Refleksi">
            <i class="bi bi-trash3"></i>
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

/* ===== REFLEKSI CARD ===== */
.refleksi-card {
  background: linear-gradient(180deg, #FFFFFF 0%, #FFFEF9 100%);
  border-radius: 16px;
  padding: 28px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04), 0 8px 24px rgba(0, 0, 0, 0.06);
  border: 1px solid rgba(0, 0, 0, 0.06);
  border-top: 3px solid var(--jemaat-accent, #4ECDC4);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
}

.refleksi-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: linear-gradient(180deg, var(--jemaat-accent), #44A08D);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.refleksi-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08), 0 12px 40px rgba(0, 0, 0, 0.08);
  border-color: rgba(78, 205, 196, 0.2);
}

.refleksi-card:hover::before {
  opacity: 1;
}

/* ===== HEADER SECTION ===== */
.refleksi-header {
  margin-bottom: 0;
}

.refleksi-date-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: linear-gradient(135deg, rgba(78, 205, 196, 0.12), rgba(78, 205, 196, 0.06));
  color: rgba(43, 155, 147, 0.95);
  font-size: 0.78rem;
  font-weight: 700;
  padding: 6px 14px;
  border-radius: 12px;
  border: 1px solid rgba(78, 205, 196, 0.2);
  margin-bottom: 14px;
}

.refleksi-date-badge i {
  font-size: 0.85rem;
  opacity: 0.9;
}

.refleksi-khotbah-title {
  display: block;
  font-weight: 750;
  font-size: 1.18rem;
  line-height: 1.45;
  color: rgba(45, 52, 54, 0.95);
  margin-bottom: 10px;
  text-decoration: none;
  transition: color 0.2s ease;
}

.refleksi-khotbah-title:hover {
  color: var(--jemaat-accent);
}

.refleksi-meta {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.82rem;
  color: rgba(107, 114, 128, 0.9);
  font-weight: 500;
  margin-bottom: 0;
}

.refleksi-meta .meta-item {
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

.refleksi-meta .meta-item i {
  font-size: 0.85rem;
  opacity: 0.75;
}

.refleksi-meta .meta-divider {
  color: rgba(156, 163, 175, 0.6);
  font-weight: 400;
}

/* ===== DIVIDER ===== */
.refleksi-divider {
  border: none;
  border-top: 1px solid rgba(0, 0, 0, 0.06);
  margin: 18px 0;
  opacity: 0.8;
}

/* ===== CONTENT SECTION ===== */
.refleksi-content {
  max-width: 820px;
  margin-bottom: 20px;
}

.refleksi-text {
  font-size: 0.94rem;
  color: rgba(45, 52, 54, 0.88);
  line-height: 1.75;
  white-space: pre-wrap;
  word-wrap: break-word;
  margin-bottom: 0;
  display: -webkit-box;
  -webkit-line-clamp: 8;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* ===== ACTION AREA ===== */
.refleksi-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  padding-top: 4px;
}

.form-delete {
  margin: 0;
}

.btn-action {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  height: 42px;
  padding: 0 18px;
  border-radius: 10px;
  font-weight: 650;
  font-size: 0.88rem;
  text-decoration: none;
  border: none;
  cursor: pointer;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  outline: none;
}

.btn-action i {
  font-size: 0.95rem;
}

.btn-read {
  flex: 1;
  background: linear-gradient(135deg, var(--jemaat-accent), #44A08D);
  color: white;
  box-shadow: 0 3px 10px rgba(78, 205, 196, 0.22);
}

.btn-read:hover {
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 5px 18px rgba(78, 205, 196, 0.32);
}

.btn-delete {
  width: 42px;
  height: 42px;
  padding: 0;
  background: rgba(254, 226, 226, 0.8);
  color: #DC2626;
  border: 1px solid rgba(248, 113, 113, 0.3);
  flex-shrink: 0;
  position: relative;
}

.btn-delete:hover {
  background: #FEE2E2;
  color: #B91C1C;
  border-color: #F87171;
  transform: translateY(-2px);
  box-shadow: 0 4px 14px rgba(220, 38, 38, 0.2);
}

.btn-delete::after {
  content: attr(title);
  position: absolute;
  bottom: 100%;
  left: 50%;
  transform: translateX(-50%) translateY(-8px);
  background: rgba(31, 41, 55, 0.95);
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 0.75rem;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.2s ease, transform 0.2s ease;
  z-index: 10;
}

.btn-delete:hover::after {
  opacity: 1;
  transform: translateX(-50%) translateY(-4px);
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

  .refleksi-card {
    padding: 22px;
    border-top-width: 2px;
  }

  .refleksi-khotbah-title {
    font-size: 1.05rem;
  }

  .refleksi-meta {
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
  }

  .refleksi-meta .meta-divider {
    display: none;
  }

  .refleksi-divider {
    margin: 14px 0;
  }

  .refleksi-text {
    font-size: 0.9rem;
    line-height: 1.7;
    -webkit-line-clamp: 6;
  }

  .refleksi-actions {
    flex-direction: column;
    gap: 10px;
  }

  .btn-read {
    width: 100%;
  }

  .btn-delete {
    width: 100%;
    height: 42px;
  }

  .btn-delete::after {
    display: none;
  }
}
</style>
@endpush
