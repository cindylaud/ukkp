@extends('layouts.jemaat')

@section('title', 'Khotbah')

@section('content')

<!-- ================= PAGE HEADER ================= -->
<div class="khotbah-hero mb-4">
  <h3 class="fw-bold mb-1">Renungkan Firman</h3>
  <p class="text-muted mb-0">Temukan hikmat dan penguatan iman melalui khotbah</p>
</div>

<!-- ================= FILTER ================= -->
<div class="filter-card mb-4">
  <h6 class="filter-title mb-3">Telusuri Khotbah</h6>

  <form method="GET" action="{{ route('khotbah.index') }}">
    <div class="row g-3">

      {{-- Topik --}}
      <div class="col-12">
        <label class="form-label small fw-semibold">Topik</label>
        @php
          $selectedTopik = request('topik');
          $selectedTopikNama = 'Semua Topik';
          if ($selectedTopik) {
            $found = $topiks->firstWhere('id_topik_khotbah', $selectedTopik);
            if ($found) $selectedTopikNama = $found->nama_topik;
          }
        @endphp

        <div class="dropdown w-100">
          <button class="filter-input dropdown-toggle w-100 text-start" type="button"
            data-bs-toggle="dropdown">
            {{ $selectedTopikNama }}
          </button>

          <ul class="dropdown-menu w-100 shadow-sm">
            <li>
              <a class="dropdown-item {{ !$selectedTopik ? 'active' : '' }}"
                href="{{ route('khotbah.index', request()->except('topik')) }}">
                Semua Topik
              </a>
            </li>
            @foreach($topiks as $topik)
              <li>
                <a class="dropdown-item {{ (string)$selectedTopik === (string)$topik->id_topik_khotbah ? 'active' : '' }}"
                  href="{{ route('khotbah.index', array_merge(request()->except('page'), ['topik'=>$topik->id_topik_khotbah])) }}">
                  {{ $topik->nama_topik }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>

      {{-- Pengkhotbah --}}
      <div class="col-12">
        <label class="form-label small fw-semibold">Pengkhotbah</label>
        <input type="text" name="pengkhotbah"
          value="{{ request('pengkhotbah') }}"
          class="filter-input"
          placeholder="Cari nama pengkhotbah...">
      </div>

      {{-- Tanggal --}}
      <div class="col-12">
        <label class="form-label small fw-semibold">Tanggal</label>
        <input type="date" name="tanggal"
          value="{{ request('tanggal') }}"
          class="filter-input">
      </div>

      {{-- Button --}}
      <div class="col-12">
        <button class="btn-filter w-100">
          <i class="bi bi-search me-2"></i> Terapkan Filter
        </button>
      </div>

    </div>
  </form>
</div>

<!-- ================= LIST KHOTBAH ================= -->
@if($khotbahs->count() === 0)
  <div class="empty-card">
    <i class="bi bi-book"></i>
    <p>Belum ada khotbah tersedia</p>
  </div>
@else
  <div class="row g-3 mb-4">
    @foreach($khotbahs as $k)
      <div class="col-12">
        <div class="khotbah-card">

          {{-- Topik --}}
          <div class="khotbah-topik">
            @foreach($k->topiks->take(2) as $t)
              <span class="topic-pill">{{ $t->nama_topik }}</span>
            @endforeach
            @if($k->topiks->count() > 2)
              <span class="topic-more">+{{ $k->topiks->count()-2 }}</span>
            @endif
          </div>

          {{-- Judul --}}
          <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="text-decoration-none">
            <h5 class="khotbah-title">{{ $k->judul }}</h5>
          </a>

          {{-- Meta --}}
          <div class="khotbah-meta">
            <span><i class="bi bi-person"></i> {{ $k->nama_pengkhotbah_display }}</span>
            <span><i class="bi bi-calendar3"></i> {{ $k->tanggal_khotbah ? \Carbon\Carbon::parse($k->tanggal_khotbah)->locale('id')->translatedFormat('d F Y') : '-' }}</span>
          </div>

          {{-- Ringkasan --}}
          <p class="khotbah-summary">
            {{ $k->ringkasan_final ?? $k->ringkasan_awal ?? 'Renungkan Firman Tuhan dalam khotbah ini.' }}
          </p>

          {{-- CTA --}}
          <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="btn-read">
            <i class="bi bi-book-half me-2"></i> Baca Khotbah
          </a>

        </div>
      </div>
    @endforeach
  </div>

 <div class="d-flex justify-content-center">
  {{ $khotbahs->links('vendor.pagination.bootstrap-5') }}
</div>

@endif

@endsection

@push('styles')
<style>
/* ===============================================
   KHOTBAH INDEX - MODERN CARD DESIGN
   =============================================== */

/* ===== HERO ===== */
.khotbah-hero {
  padding: 24px;
  border-radius: var(--jemaat-radius-xl);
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

/* ===== FILTER CARD ===== */
.filter-card {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  border-radius: var(--jemaat-radius-lg);
  padding: 24px;
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
  position: relative;
}

.filter-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--jemaat-primary), #FFE9A8);
  border-radius: var(--jemaat-radius-lg) var(--jemaat-radius-lg) 0 0;
}

.filter-title {
  font-weight: 700;
  color: var(--jemaat-text-main);
  font-size: 16px;
}

.filter-input {
  width: 100%;
  height: 46px;
  border-radius: var(--jemaat-radius-md);
  border: 1px solid var(--jemaat-border);
  padding: 0 14px;
  font-size: 0.9rem;
  transition: all 0.2s ease;
  background: white;
}

.filter-input:focus {
  border-color: var(--jemaat-primary);
  outline: none;
  box-shadow: 0 0 0 3px rgba(244, 196, 48, 0.1);
}

.btn-filter {
  height: 46px;
  border: none;
  border-radius: var(--jemaat-radius-md);
  background: linear-gradient(135deg, var(--jemaat-primary), #F39C12);
  font-weight: 600;
  font-size: 0.9rem;
  color: var(--jemaat-text-main);
  box-shadow: 0 4px 14px rgba(244, 196, 48, 0.3);
  transition: all 0.3s ease;
}

.btn-filter:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(244, 196, 48, 0.4);
}

/* ===== KHOTBAH CARD ===== */
.khotbah-card {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  border-radius: var(--jemaat-radius-lg);
  padding: 24px;
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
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

.khotbah-topik {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
  margin-bottom: 12px;
}

.topic-pill {
  background: linear-gradient(135deg, rgba(139, 92, 246, 0.15), rgba(139, 92, 246, 0.08));
  color: var(--jemaat-purple);
  font-size: 0.7rem;
  font-weight: 600;
  padding: 4px 10px;
  border-radius: 12px;
  border: 1px solid rgba(139, 92, 246, 0.15);
}

.topic-more {
  font-size: 0.7rem;
  padding: 4px 10px;
  background: var(--jemaat-border-soft);
  border-radius: 12px;
  color: var(--jemaat-text-muted);
  border: 1px solid var(--jemaat-border);
}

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

.khotbah-summary {
  font-size: 0.9rem;
  color: var(--jemaat-text-muted);
  line-height: 1.6;
  -webkit-line-clamp: 3;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  overflow: hidden;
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

/* ===== EMPTY STATE ===== */
.empty-card {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  padding: 60px 24px;
  text-align: center;
  border-radius: var(--jemaat-radius-lg);
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
}

.empty-card i {
  font-size: 3.5rem;
  color: var(--jemaat-primary);
  opacity: 0.3;
  filter: drop-shadow(0 2px 8px rgba(244, 196, 48, 0.2));
  margin-bottom: 16px;
}

.empty-card p {
  color: var(--jemaat-text-muted);
  font-size: 1rem;
  margin: 0;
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

/* ===== DROPDOWN ===== */
.dropdown-menu {
  border-radius: var(--jemaat-radius-md);
  border: 1px solid var(--jemaat-border-light);
  box-shadow: var(--jemaat-shadow-md);
  padding: 8px;
}

.dropdown-item {
  border-radius: var(--jemaat-radius-sm);
  padding: 10px 14px;
  font-size: 0.9rem;
  transition: all 0.2s ease;
}

.dropdown-item:hover {
  background: var(--jemaat-primary-soft);
  color: var(--jemaat-primary-dark);
}

.dropdown-item.active {
  background: linear-gradient(135deg, var(--jemaat-primary), #FFE9A8);
  color: var(--jemaat-text-main);
  font-weight: 600;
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

  .filter-card {
    padding: 20px;
  }
}
</style>
@endpush
