@extends('layouts.admin')

@section('title', 'Kelola Khotbah')

@section('content')

{{-- ================= PAGE HEADER + FILTER (UNIFIED CARD) ================= --}}
<div class="admin-unified-card mb-4">
  {{-- Header Section --}}
  <div class="unified-header">
    <div class="header-content">
      <div class="header-icon">
        <i class="bi bi-journal-text"></i>
      </div>
      <div class="header-text">
        <h1 class="header-title">Kelola Khotbah</h1>
        <p class="header-subtitle">Manajemen, validasi, dan publikasi khotbah gereja</p>
      </div>
    </div>

    <a href="{{ route('admin.khotbah.create') }}"
       class="btn-upload">
      <i class="bi bi-plus-circle"></i>
      <span>Unggah Khotbah</span>
    </a>
  </div>

  {{-- Filter Section --}}
  <div class="unified-filter">
    <form method="GET" action="{{ route('admin.khotbah.index') }}">
      <div class="row g-3 align-items-end">

        <div class="col-12 col-md-3">
          <div class="filter-row">
            <label class="filter-label">Cari</label>
            <input type="text" name="q"
                   class="filter-input"
                   placeholder="Judul / Pengkhotbah"
                   value="{{ request('q') }}">
          </div>
        </div>

        <div class="col-12 col-md-2">
          <div class="filter-row">
            <label class="filter-label">Status</label>
            <select name="status" class="filter-select">
              <option value="">Semua</option>
              @foreach(['Draft','Menunggu Gembala','Revisi','Disetujui','Dipublikasikan'] as $status)
                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                  {{ $status }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="col-12 col-md-2">
          <div class="filter-row">
            <label class="filter-label">Topik</label>
            <select name="topik" class="filter-select">
              <option value="">Semua</option>
              @foreach($topiks as $topik)
                <option value="{{ $topik->id_topik_khotbah }}"
                  {{ request('topik') == $topik->id_topik_khotbah ? 'selected' : '' }}>
                  {{ $topik->nama_topik }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="col-12 col-md-2">
          <div class="filter-row">
            <label class="filter-label">Dari Tanggal</label>
            <input type="date" name="from"
                   class="filter-input"
                   value="{{ request('from') }}">
          </div>
        </div>

        <div class="col-12 col-md-2">
          <div class="filter-row">
            <label class="filter-label">Sampai Tanggal</label>
            <input type="date" name="to"
                   class="filter-input"
                   value="{{ request('to') }}">
          </div>
        </div>

        <div class="col-12 col-md-1">
          <button class="btn-search" type="submit" title="Cari">
            <i class="bi bi-search"></i>
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

{{-- ================= TABLE (DESKTOP) ================= --}}
<div class="card shadow-sm rounded-4 d-none d-md-block">
  <div class="card-body p-0">

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr class="text-center">
            <th class="text-start ps-4">Judul Khotbah</th>
            <th>Pengkhotbah</th>
            <th>Tanggal</th>
            <th>Topik</th>
            <th>Status</th>
            <th class="pe-4">Aksi</th>
          </tr>
        </thead>

        <tbody>
        @forelse($khotbahs as $khotbah)
          @php
            $status = $khotbah->getStatusDisplay();
            $topikCount = $khotbah->topiks->count();
          @endphp

          <tr>
            {{-- Judul --}}
            <td class="ps-4">
              <div class="fw-semibold">{{ $khotbah->judul }}</div>
              @if($khotbah->audio_file)
                <small class="text-muted d-flex align-items-center gap-1">
                  <i class="bi bi-volume-up"></i> Audio tersedia
                </small>
              @endif
            </td>

            {{-- Pengkhotbah --}}
            <td class="text-center">{{ $khotbah->nama_pengkhotbah }}</td>

            {{-- Tanggal --}}
            <td class="text-center text-muted">
              {{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->locale('id')->translatedFormat('d F Y') }}
            </td>

            {{-- Topik --}}
            <td class="text-center">
              @foreach($khotbah->topiks->take(2) as $topik)
                <span class="badge-topic">
                  {{ $topik->nama_topik }}
                </span>
              @endforeach
              @if($topikCount > 2)
                <span class="badge-more">
                  +{{ $topikCount - 2 }}
                </span>
              @endif
            </td>

            {{-- Status --}}
            <td class="text-center">
              <span class="badge rounded-pill px-3"
                    style="background:{{ $status['bg'] }};
                           color:{{ $status['text'] }}">
                {{ $status['label'] }}
              </span>

              @if(empty($khotbah->transkrip_awal))
                <div class="small text-primary mt-1">
                  <i class="bi bi-arrow-repeat"></i> STT diproses
                </div>
              @elseif(empty($khotbah->ringkasan_awal))
                <div class="small text-warning mt-1">
                  <i class="bi bi-clock"></i> Perlu ringkasan
                </div>
              @endif
            </td>

            {{-- Aksi --}}
            <td class="text-center pe-4">
              <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('admin.khotbah.show',$khotbah) }}"
                   class="btn btn-sm btn-outline-info rounded-circle"
                   title="Detail">
                  <i class="bi bi-eye"></i>
                </a>

                <a href="{{ route('admin.khotbah.edit',$khotbah) }}"
                   class="btn btn-sm btn-outline-warning rounded-circle"
                   title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>

                <form method="POST"
                      action="{{ route('admin.khotbah.destroy',$khotbah) }}"
                      onsubmit="return confirm('Yakin hapus khotbah ini?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger rounded-circle"
                          title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>

        @empty
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              Belum ada khotbah
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>

 {{-- ================= PAGINATION ================= --}}
@if($khotbahs->total() > 0)
  <div class="pagination-section">

    {{-- Info --}}
    <div class="pagination-info">
      Menampilkan 
      <strong>{{ $khotbahs->firstItem() }}</strong> –
      <strong>{{ $khotbahs->lastItem() }}</strong>
      dari <strong>{{ $khotbahs->total() }}</strong> data
    </div>

    {{-- Links (PAKAI VENDOR PAGINATION JEMAAT) --}}
    <div class="pagination-wrapper">
      {{ $khotbahs->appends(request()->query())
                  ->links('vendor.pagination.bootstrap-5') }}
    </div>

  </div>
@endif

  </div>
</div>

{{-- ================= MOBILE CARD LAYOUT ================= --}}
<div class="d-md-none">
  @forelse($khotbahs as $khotbah)
    @php
      $status = $khotbah->getStatusDisplay();
      $topikCount = $khotbah->topiks->count();
    @endphp

    <div class="khotbah-mobile-card mb-3">
      {{-- Judul --}}
      <h6 class="mobile-title">{{ $khotbah->judul }}</h6>
      
      {{-- Meta Info --}}
      <div class="mobile-meta">
        <div class="meta-item">
          <i class="bi bi-person"></i>
          <span>{{ $khotbah->nama_pengkhotbah }}</span>
        </div>
        <div class="meta-item">
          <i class="bi bi-calendar3"></i>
          <span>{{ $khotbah->tanggal_khotbah->format('d M Y') }}</span>
        </div>
      </div>

      {{-- Topik --}}
      @if($khotbah->topiks->count() > 0)
        <div class="mobile-topics">
          @foreach($khotbah->topiks->take(2) as $topik)
            <span class="badge-topic">{{ $topik->nama_topik }}</span>
          @endforeach
          @if($topikCount > 2)
            <span class="badge-more">+{{ $topikCount - 2 }}</span>
          @endif
        </div>
      @endif

      {{-- Status --}}
      <div class="mobile-status">
        <span class="badge rounded-pill px-3"
              style="background:{{ $status['bg'] }}; color:{{ $status['text'] }}">
          {{ $status['label'] }}
        </span>

        @if(empty($khotbah->transkrip_awal))
          <span class="badge bg-primary">
            <i class="bi bi-arrow-repeat"></i> STT diproses
          </span>
        @elseif(empty($khotbah->ringkasan_awal))
          <span class="badge bg-warning">
            <i class="bi bi-clock"></i> Perlu ringkasan
          </span>
        @endif
      </div>

      {{-- Actions --}}
      <div class="mobile-actions">
        <a href="{{ route('admin.khotbah.show', $khotbah) }}"
           class="btn-mobile-action btn-action-info">
          <i class="bi bi-eye"></i>
          <span>Lihat</span>
        </a>

        <a href="{{ route('admin.khotbah.edit', $khotbah) }}"
           class="btn-mobile-action btn-action-warning">
          <i class="bi bi-pencil"></i>
          <span>Edit</span>
        </a>

        <form method="POST"
              action="{{ route('admin.khotbah.destroy', $khotbah) }}"
              onsubmit="return confirm('Yakin hapus khotbah ini?')"
              style="display: inline;">
          @csrf @method('DELETE')
          <button type="submit" class="btn-mobile-action btn-action-danger">
            <i class="bi bi-trash"></i>
            <span>Hapus</span>
          </button>
        </form>
      </div>
    </div>

  @empty
    <div class="text-center py-5">
      <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
      <p class="text-muted">Belum ada khotbah</p>
    </div>
  @endforelse

  {{-- Pagination Mobile --}}
  @if($khotbahs->total() > 0)
    <div class="pagination-mobile mt-4">
      <div class="pagination-info text-center mb-3">
        <strong>{{ $khotbahs->firstItem() }}</strong> – 
        <strong>{{ $khotbahs->lastItem() }}</strong> 
        dari <strong>{{ $khotbahs->total() }}</strong> data
      </div>
      
      {{ $khotbahs->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
    </div>
  @endif
</div>

@endsection

@push('styles')
<style>
/* ========== BACKGROUND TEMA KHOTBAH (KONSISTEN) ========== */
body {
  background-color: #FDFCF6 !important; /* Soft krem seperti halaman validasi khotbah */
}

.content-wrapper, 
.container-fluid,
main {
  background-color: transparent;
}

/* ========== CARD STYLING DENGAN AKSEN TEAL ========== */
.card {
  background: #ffffff;
  border: none;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(19, 78, 74, 0.06);
  transition: all 0.3s ease;
}

.card:hover {
  box-shadow: 0 4px 16px rgba(19, 78, 74, 0.12);
}

/* Table Card dengan Border Teal */
.card.shadow-sm {
  border-left: 4px solid #2f7f6f; /* Aksen teal kiri */
}

.icon-box{
  width:48px;
  height:48px;
  border-radius:14px;
  display:flex;
  align-items:center;
  justify-content:center;
}

.table tbody tr:hover{
  background:#f0f9f7; /* Soft teal background saat hover */
}

/* ========== BADGE TOPIK (CUSTOM ADMIN) ========== */
.badge-topic {
  display: inline-block;
  padding: 0.35rem 0.75rem;
  background: linear-gradient(135deg, #e7f3f0, #f0f9f7); /* Soft teal gradient */
  color: #134e4a; /* Dark teal text */
  font-size: 0.75rem;
  font-weight: 600;
  line-height: 1.3;
  border-radius: 12px;
  border: 1px solid #cfe6e0; /* Teal border */
  margin: 0.15rem;
  transition: all 0.2s ease;
  box-shadow: 0 1px 3px rgba(47, 127, 111, 0.1);
}

.badge-topic:hover {
  background: linear-gradient(135deg, #cfe6e0, #e7f3f0); /* Darker on hover */
  border-color: #2f7f6f;
  transform: translateY(-1px);
  box-shadow: 0 2px 6px rgba(47, 127, 111, 0.2);
}

.badge-more {
  display: inline-block;
  padding: 0.35rem 0.65rem;
  background: #f3f4f6;
  color: #6b7280;
  font-size: 0.7rem;
  font-weight: 600;
  line-height: 1.3;
  border-radius: 12px;
  border: 1px solid #e5e7eb;
  margin: 0.15rem;
  transition: all 0.2s ease;
}

.badge-more:hover {
  background: #e5e7eb;
  color: #4b5563;
}

/* ========== PAGINATION STYLING (ADMIN) ========== */
.pagination-section {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  align-items: center;
  padding: 2rem 1.5rem 1.5rem;
  border-top: 1px solid #e5e7eb;
}

.pagination-info {
  font-size: 0.95rem;
  color: #6b7280;
  font-weight: 500;
}

.pagination-info strong {
  color: #1f2937;
  font-weight: 600;
}

/* Pagination Wrapper */
.pagination-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
}

/* Override Bootstrap Pagination - ADMIN STYLE */
.pagination {
  gap: 8px;
  margin: 0;
  padding: 0;
  list-style: none;
  flex-wrap: wrap;
  justify-content: center;
}

.pagination .page-item {
  margin: 0;
}

.pagination .page-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 40px;
  height: 40px;
  padding: 6px 14px;
  border-radius: 10px;
  border: 1px solid #e5e7eb;
  font-size: 0.85rem;
  font-weight: 600;
  color: #2d3436;
  background-color: #ffffff;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  transition: all 0.2s ease;
  cursor: pointer;
  text-decoration: none;
}

/* Hover State (Non-Active) */
.pagination .page-link:hover {
  background-color: #f0f9f7; /* Soft teal hover */
  border-color: #2f7f6f;
  color: #134e4a;
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(47, 127, 111, 0.15);
}

/* Active State - Admin Teal Gradient */
.pagination .page-item.active .page-link {
  background: linear-gradient(135deg, #134e4a, #2f7f6f); /* Teal gradient */
  color: #ffffff;
  border-color: #134e4a;
  font-weight: 700;
  box-shadow: 0 6px 16px rgba(19, 78, 74, 0.3);
}

/* Disabled State */
.pagination .page-item.disabled .page-link {
  background-color: #f3f4f6;
  color: #9ca3af;
  border-color: #e5e7eb;
  box-shadow: none;
  cursor: not-allowed;
  opacity: 0.6;
}

.pagination .page-item.disabled .page-link:hover {
  background-color: #f3f4f6;
  border-color: #e5e7eb;
  transform: none;
  box-shadow: none;
}

/* Responsive Pagination */
@media (max-width: 768px) {
  .pagination-section {
    gap: 1rem;
    padding: 1.5rem 1rem;
  }

  .pagination-info {
    font-size: 0.9rem;
  }

  .pagination {
    gap: 6px;
  }

  .pagination .page-link {
    min-width: 36px;
    height: 36px;
    padding: 5px 10px;
    font-size: 0.8rem;
  }
}

@media (max-width: 480px) {
  .pagination .page-link {
    min-width: 32px;
    height: 32px;
    padding: 4px 8px;
    font-size: 0.75rem;
  }

  .pagination-section {
    gap: 0.75rem;
  }
}

/* ========== ADMIN UNIFIED CARD (HEADER + FILTER) ========== */
.admin-unified-card {
  background: #ffffff;
  border: none;
  border-radius: 14px;
  border-left: 4px solid #2f7f6f; /* Aksen teal */
  box-shadow: 0 2px 8px rgba(19, 78, 74, 0.08);
  overflow: hidden;
  transition: box-shadow 0.3s ease;
}

.admin-unified-card:hover {
  box-shadow: 0 4px 12px rgba(19, 78, 74, 0.15);
}

/* Header Section dengan Gradient Teal */
.unified-header {
  background: linear-gradient(135deg, #134e4a 0%, #2f7f6f 100%); /* Sama dengan header khotbah */
  color: #ffffff;
  padding: 1.8rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1.5rem;
  flex-wrap: wrap;
  border-bottom: 3px solid rgba(255, 255, 255, 0.15);
}

.header-content {
  display: flex;
  align-items: center;
  gap: 1.2rem;
  flex: 1;
}

.header-icon {
  width: 56px;
  height: 56px;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.75rem;
  color: #ffffff;
  flex-shrink: 0;
  border: 1.5px solid rgba(255, 255, 255, 0.25);
}

.header-text {
  flex: 1;
}

.header-title {
  font-size: 1.8rem;
  font-weight: 700;
  margin: 0 0 0.4rem 0;
  color: #ffffff;
  letter-spacing: -0.02em;
}

.header-subtitle {
  font-size: 0.95rem;
  color: rgba(255, 255, 255, 0.85);
  margin: 0;
  font-weight: 400;
}

.btn-upload {
  display: inline-flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.7rem 1.4rem;
  background: rgba(255, 255, 255, 0.95); /* White button on teal header */
  color: #134e4a;
  border: 1.5px solid rgba(255, 255, 255, 0.4);
  border-radius: 10px;
  font-weight: 600;
  font-size: 0.9rem;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  flex-shrink: 0;
}

.btn-upload:hover {
  background: #ffffff;
  color: #134e4a;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  border-color: rgba(255, 255, 255, 0.6);
}

.btn-upload i {
  font-size: 1rem;
}

/* Filter Section dengan Background Soft Teal */
.unified-filter {
  padding: 1.8rem;
  background: #f0f9f7; /* Soft teal background untuk filter */
  border-top: 1px solid rgba(47, 127, 111, 0.15);
}

.filter-label {
  font-size: 0.85rem;
  font-weight: 600;
  color: #134e4a; /* Dark teal untuk label */
  text-transform: uppercase;
  letter-spacing: 0.3px;
  margin: 0 0 0.6rem 0;
  display: block;
}

.filter-input,
.filter-select {
  padding: 0.75rem 1.25rem;
  border: 1.5px solid #cfe6e0; /* Teal border */
  border-radius: 10px;
  font-size: 0.9rem;
  color: #1f2937;
  background-color: #ffffff;
  transition: all 0.2s ease;
  font-weight: 500;
}

.filter-input::placeholder {
  color: #9ca3af;
}

.filter-input:focus,
.filter-select:focus {
  outline: none;
  border-color: #2f7f6f; /* Primary teal */
  box-shadow: 0 0 0 3px rgba(47, 127, 111, 0.1);
  background-color: #f0f9f7; /* Soft teal background on focus */
}

.filter-select {
  cursor: pointer;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23134e4a' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 1rem center;
  padding-right: 2.5rem;
}

.filter-button {
  display: flex;
  align-items: flex-end;
}

.btn-search {
  width: 100%;
  height: 46px;
  padding: 0;
  background: linear-gradient(135deg, #134e4a, #2f7f6f); /* Teal gradient */
  color: #ffffff;
  border: none;
  border-radius: 10px;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 8px rgba(19, 78, 74, 0.2);
  font-weight: 600;
}

.btn-search:hover {
  background: linear-gradient(135deg, #0f3a37, #134e4a); /* Darker teal on hover */
  transform: translateY(-1px);
  box-shadow: 0 3px 12px rgba(19, 78, 74, 0.3);
}

.btn-search:active {
  transform: translateY(0);
  box-shadow: 0 2px 6px rgba(19, 78, 74, 0.2);
}

/* Responsive Unified Card */
@media (max-width: 1024px) {
  /* Keep all in one row on tablets */
}

@media (max-width: 768px) {
  .admin-unified-card {
    border-radius: 12px;
  }

  .unified-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.25rem;
  }

  .header-content {
    width: 100%;
  }

  .btn-upload {
    width: 100%;
    justify-content: center;
  }

  .unified-filter {
    max-width: 500px;
    margin: 0 auto;
    padding: 1.5rem;
    border-top: 1px solid #e5e7eb;
  }

  .unified-filter .row {
    gap: 0.85rem;
    align-items: stretch;
  }

  /* Layout Horizontal: Label Kiri, Input Kanan */
  .filter-row {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
  }

  .filter-label {
    width: 100px;
    flex-shrink: 0;
    font-size: 0.75rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    text-align: left;
    margin: 0;
    white-space: nowrap;
  }

  .filter-input,
  .filter-select {
    flex: 1;
    width: auto;
    padding: 0.7rem 0.9rem;
    font-size: 0.85rem;
    text-align: left;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background-color: #ffffff;
  }

  .filter-select {
    background-position: calc(100% - 0.75rem) center;
    background-size: 12px;
    padding-right: 2.25rem;
  }

  .filter-input[type="date"] {
    padding-right: 0.9rem;
  }

  .btn-search {
    height: 48px;
    width: 100%;
    margin-top: 0.5rem;
    font-size: 0.95rem;
    font-weight: 600;
  }
  
  .btn-search::after {
    content: " Cari";
    margin-left: 0.5rem;
  }
}

@media (max-width: 480px) {
  .unified-header {
    padding: 1rem;
  }

  .unified-filter {
    padding: 1rem;
  }

  .header-icon {
    width: 44px;
    height: 44px;
    font-size: 1.3rem;
  }

  .header-title {
    font-size: 1.25rem;
  }

  .header-subtitle {
    font-size: 0.85rem;
  }

  .filter-grid {
    grid-template-columns: 1fr;
    gap: 0.75rem;
  }

  .filter-button {
    grid-column: 1 / -1;
  }

  .btn-search {
    width: 100%;
  }
}

/* ========== MOBILE CARD LAYOUT ========== */
.khotbah-mobile-card {
  background: #ffffff;
  border: 1px solid #cfe6e0; /* Teal border */
  border-left: 3px solid #2f7f6f; /* Aksen teal kiri */
  border-radius: 12px;
  padding: 1rem;
  box-shadow: 0 2px 6px rgba(19, 78, 74, 0.08);
  transition: box-shadow 0.2s ease;
}

.khotbah-mobile-card:active {
  box-shadow: 0 4px 12px rgba(19, 78, 74, 0.15);
}

.mobile-title {
  font-size: 1rem;
  font-weight: 700;
  color: #1f2937;
  margin: 0 0 0.75rem 0;
  line-height: 1.4;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.mobile-meta {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-bottom: 0.75rem;
}

.meta-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.85rem;
  color: #6b7280;
}

.meta-item i {
  font-size: 0.9rem;
  color: #9ca3af;
  flex-shrink: 0;
}

.mobile-topics {
  display: flex;
  flex-wrap: wrap;
  gap: 0.3rem;
  margin-bottom: 0.75rem;
}

.mobile-status {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  align-items: center;
  margin-bottom: 1rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #f3f4f6;
}

.mobile-actions {
  display: flex;
  gap: 0.5rem;
  justify-content: space-between;
}

.btn-mobile-action {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.4rem;
  padding: 0.6rem 0.75rem;
  border: 1px solid;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s ease;
  background: #ffffff;
}

.btn-action-info {
  border-color: #93c5fd;
  color: #1e40af;
}

.btn-action-info:hover {
  background: #eff6ff;
  color: #1e40af;
}

.btn-action-warning {
  border-color: #fcd34d;
  color: #b45309;
}

.btn-action-warning:hover {
  background: #fef3c7;
  color: #b45309;
}

.btn-action-danger {
  border-color: #fca5a5;
  color: #991b1b;
}

.btn-action-danger:hover {
  background: #fee2e2;
  color: #991b1b;
}

.btn-mobile-action i {
  font-size: 0.9rem;
}

/* Pagination Mobile */
.pagination-mobile {
  padding: 1rem 0;
}

.pagination-mobile .pagination-info {
  font-size: 0.9rem;
  color: #6b7280;
}

/* Mobile Responsive Adjustments */
@media (max-width: 768px) {
  /* Hide desktop pagination info, show mobile one */
  .pagination-section .pagination-info {
    display: none;
  }

  /* Button Search - Add text */
  .btn-search::after {
    content: ' Cari Khotbah';
    margin-left: 0.5rem;
  }

  .btn-search {
    height: 44px;
    justify-content: center;
    font-size: 0.95rem;
  }

  /* Pagination stays same style but mobile friendly */
  .pagination .page-link {
    min-width: 38px;
    height: 38px;
    font-size: 0.85rem;
  }
}

@media (max-width: 576px) {
  .khotbah-mobile-card {
    padding: 0.85rem;
  }

  .mobile-title {
    font-size: 0.95rem;
  }

  .meta-item {
    font-size: 0.8rem;
  }

  .btn-mobile-action {
    padding: 0.55rem 0.5rem;
    font-size: 0.8rem;
  }

  .btn-mobile-action span {
    display: none;
  }

  .btn-mobile-action i {
    font-size: 1rem;
  }

  .mobile-actions {
    gap: 0.4rem;
  }
}

/* ========== ACTION BUTTONS (DETAIL, EDIT, DELETE) ========== */
/* Detail Button - Teal */
.btn-outline-info {
  color: #2f7f6f !important;
  border-color: #2f7f6f !important;
  background: transparent;
}

.btn-outline-info:hover {
  background: #2f7f6f !important;
  color: #ffffff !important;
  border-color: #2f7f6f !important;
  box-shadow: 0 2px 8px rgba(47, 127, 111, 0.3);
}

/* Edit Button - Orange (tetap untuk membedakan) */
.btn-outline-warning {
  color: #f59e0b !important;
  border-color: #f59e0b !important;
  background: transparent;
}

.btn-outline-warning:hover {
  background: #f59e0b !important;
  color: #ffffff !important;
  border-color: #f59e0b !important;
  box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
}

/* Delete Button - Red (tetap untuk warning) */
.btn-outline-danger {
  color: #ef4444 !important;
  border-color: #ef4444 !important;
  background: transparent;
}

.btn-outline-danger:hover {
  background: #ef4444 !important;
  color: #ffffff !important;
  border-color: #ef4444 !important;
  box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
}

/* Rounded Circle Buttons */
.btn.rounded-circle {
  width: 36px;
  height: 36px;
  padding: 0;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.btn.rounded-circle:hover {
  transform: translateY(-2px);
}
</style>
@endpush
