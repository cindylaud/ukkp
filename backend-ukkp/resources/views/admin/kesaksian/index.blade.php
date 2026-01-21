@extends('layouts.admin')

@section('title', 'Kelola Kesaksian - UKKP Admin')

@section('content')

<!-- ================= PAGE HEADER ================= -->
<div class="page-header-card mb-4">
  <div class="header-content">
    <div class="header-icon-wrapper">
      <div class="header-icon">
        <i class="bi bi-chat-heart"></i>
      </div>
      <div class="header-text">
        <h1 class="header-title">Daftar Kesaksian</h1>
        <p class="header-subtitle">Moderasi dan manajemen kesaksian jemaat</p>
      </div>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- ================= FILTER ================= -->
<div class="filter-card mb-4">
  <div class="filter-body">
    <form method="GET" action="{{ route('admin.kesaksian.index') }}">
      <div class="row g-3">
        <div class="col-12 col-md-4">
             <input type="text"
                 name="search"
                 class="form-control form-control-modern"
               placeholder="🔍 Cari judul/isi/nama/email..."
                 value="{{ request('search') }}">
        </div>

        <div class="col-6 col-md-3">
          <select name="status" class="form-select form-select-modern">
            <option value="">Semua Status</option>
            <option value="Dipublikasikan" @selected(request('status')==='Dipublikasikan')>
              Dipublikasikan
            </option>
            <option value="Dilaporkan" @selected(request('status')==='Dilaporkan')>
              Dilaporkan
            </option>
            <option value="Dihapus" @selected(request('status')==='Dihapus')>
              Dihapus
            </option>
          </select>
        </div>

        <div class="col-6 col-md-3">
          <select name="sort" class="form-select form-select-modern">
            <option value="terbaru" @selected(!request('sort') || request('sort')==='terbaru')>
              Urutkan: Terbaru
            </option>
            <option value="terlama" @selected(request('sort')==='terlama')>
              Terlama
            </option>
          </select>
        </div>

        <div class="col-12 col-md-2">
          <button type="submit" class="btn btn-filter w-100">
            <i class="bi bi-funnel me-1"></i> Filter
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

@if($kesaksians->count())

<!-- ================================================= -->
<!-- ================= DESKTOP TABLE ================= -->
<!-- ================================================= -->
<div class="table-card d-none d-md-block">
  <div class="table-wrapper">
    <table class="table table-modern align-middle mb-0">
      <thead>
        <tr>
          <th>Pengguna</th>
          <th>Judul</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kesaksians as $k)
        @php $status = optional($k->statusKesaksian)->nama_status; @endphp
        <tr>
          <td>
            <div class="user-cell">
              <div class="user-name">{{ $k->user->nama ?? 'Anonim' }}</div>
              <div class="user-email">{{ $k->user->email ?? '-' }}</div>
            </div>
          </td>

          <td>
            <div class="judul-cell">{{ Str::limit($k->judul, 55) }}</div>
          </td>

          <td>
            <span class="date-text">{{ $k->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
          </td>

          <td>
            <span class="badge-status
              @if($status==='Dipublikasikan') badge-status-publish
              @elseif($status==='Dilaporkan') badge-status-report
              @elseif($status==='Dihapus') badge-status-deleted
              @else badge-status-pending
              @endif">
              {{ $status ?? 'Belum Diproses' }}
            </span>
          </td>

          <td class="text-end">
            <a href="{{ route('admin.kesaksian.show',$k->id_kesaksian) }}"
               class="btn-action">
              <i class="bi bi-eye me-1"></i> Detail
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- ================================================= -->
<!-- ================= MOBILE CARD =================== -->
<!-- ================================================= -->
<div class="mobile-cards d-md-none">
  @foreach($kesaksians as $k)
  @php $status = optional($k->statusKesaksian)->nama_status; @endphp

  <div class="kesaksian-card">
    <div class="card-body-mobile">

      <div class="judul-mobile">
        {{ $k->judul }}
      </div>

      <div class="user-mobile">
        <i class="bi bi-person-circle me-1"></i>{{ $k->user->nama ?? 'Anonim' }}
      </div>

      <div class="date-mobile">
        <i class="bi bi-calendar3"></i>
        {{ $k->created_at?->translatedFormat('d M Y') ?? '-' }}
      </div>

      <div class="card-footer-mobile">
        <span class="badge-status
          @if($status==='Dipublikasikan') badge-status-publish
          @elseif($status==='Dilaporkan') badge-status-report
          @elseif($status==='Dihapus') badge-status-deleted
          @else badge-status-pending
          @endif">
          {{ $status ?? 'Belum Diproses' }}
        </span>

        <a href="{{ route('admin.kesaksian.show',$k->id_kesaksian) }}"
           class="btn-action-mobile">
          Detail <i class="bi bi-chevron-right ms-1"></i>
        </a>
      </div>

    </div>
  </div>
  @endforeach
</div>

<!-- ================= PAGINATION ================= -->
<div class="pagination-wrapper">
  <div class="pagination-links">
    {{ $kesaksians->links('vendor.pagination.bootstrap-5') }}
  </div>
</div>

@else
<div class="empty-state">
  <div class="empty-icon">💬</div>
  <h4 class="empty-title">Belum Ada Kesaksian</h4>
  <p class="empty-text">Kesaksian dari jemaat akan muncul di sini</p>
</div>
@endif

@endsection

@push('styles')
<style>
/* ========== COLOR VARIABLES ========== */
:root {
  --teal-primary: #2d6b63;
  --teal-hover: #255a53;
  --teal-light: #e0f2f1;
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-400: #9ca3af;
  --gray-600: #4b5563;
  --gray-700: #374151;
  --gray-800: #1f2937;
}

/* ========== PAGE HEADER ========== */
.page-header-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  padding: 1.25rem 1.5rem;
  border: 1px solid var(--gray-200);
}

.header-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.header-icon-wrapper {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.header-icon {
  width: 48px;
  height: 48px;
  background: linear-gradient(135deg, #2d6b63, #3d8b7d);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.5rem;
  box-shadow: 0 4px 12px rgba(45, 107, 99, 0.2);
}

.header-title {
  font-size: 1.4rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0;
}

.header-subtitle {
  font-size: 0.9rem;
  color: var(--gray-600);
  margin: 0;
}

/* ========== ALERT ========== */
.alert-modern {
  border-radius: 12px;
  border: 1px solid #d1fae5;
  background: #ecfdf5;
  color: #065f46;
  font-size: 0.9rem;
}

/* ========== FILTER CARD ========== */
.filter-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
}

.filter-body {
  padding: 1.25rem;
}

.form-control-modern,
.form-select-modern {
  border: 1px solid var(--gray-200);
  border-radius: 10px;
  padding: 0.65rem 1rem;
  font-size: 0.9rem;
  transition: all 0.2s;
}

.form-control-modern:focus,
.form-select-modern:focus {
  border-color: var(--teal-primary);
  box-shadow: 0 0 0 3px rgba(45, 107, 99, 0.1);
  outline: none;
}

.btn-filter {
  background: linear-gradient(135deg, #2d6b63, #3d8b7d);
  color: white;
  border: none;
  border-radius: 10px;
  padding: 0.65rem 1rem;
  font-size: 0.9rem;
  font-weight: 600;
  transition: all 0.2s;
}

.btn-filter:hover {
  background: linear-gradient(135deg, #255a53, #2d6b63);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(45, 107, 99, 0.3);
  color: white;
}

/* ========== TABLE CARD ========== */
.table-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
  overflow: hidden;
}

.table-wrapper {
  overflow-x: auto;
}

.table-modern {
  margin: 0;
}

.table-modern thead {
  background: var(--gray-50);
}

.table-modern thead th {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--gray-700);
  text-transform: uppercase;
  letter-spacing: 0.03em;
  padding: 1rem 1.25rem;
  border-bottom: 1px solid var(--gray-200);
}

.table-modern tbody td {
  padding: 1rem 1.25rem;
  border-bottom: 1px solid var(--gray-100);
  vertical-align: middle;
}

.table-modern tbody tr:last-child td {
  border-bottom: none;
}

.table-modern tbody tr {
  transition: background 0.15s;
}

.table-modern tbody tr:hover {
  background: var(--gray-50);
}

.user-cell {
  display: flex;
  flex-direction: column;
  gap: 0.2rem;
}

.user-name {
  font-weight: 600;
  color: var(--gray-800);
  font-size: 0.9rem;
}

.user-email {
  font-size: 0.8rem;
  color: var(--gray-600);
}

.judul-cell {
  color: var(--gray-800);
  font-size: 0.9rem;
  line-height: 1.4;
  max-width: 320px;
}

.date-text {
  font-size: 0.85rem;
  color: var(--gray-600);
  white-space: nowrap;
}

/* ========== STATUS BADGES ========== */
.badge-status {
  display: inline-flex;
  align-items: center;
  padding: 0.35rem 0.75rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 600;
  white-space: nowrap;
}

.badge-status-publish {
  background: linear-gradient(135deg, #d1fae5, #a7f3d0);
  color: #065f46;
  border: 1px solid #6ee7b7;
}

.badge-status-report {
  background: linear-gradient(135deg, #fef3c7, #fde68a);
  color: #92400e;
  border: 1px solid #fcd34d;
}

.badge-status-deleted {
  background: linear-gradient(135deg, #fee2e2, #fecaca);
  color: #991b1b;
  border: 1px solid #fca5a5;
}

.badge-status-pending {
  background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
  color: #3730a3;
  border: 1px solid #a5b4fc;
}

/* ========== ACTION BUTTON ========== */
.btn-action {
  display: inline-flex;
  align-items: center;
  padding: 0.45rem 0.9rem;
  background: white;
  border: 1px solid var(--teal-primary);
  border-radius: 999px;
  color: var(--teal-primary);
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-action:hover {
  background: var(--teal-primary);
  color: white;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(45, 107, 99, 0.2);
}

/* ========== MOBILE CARDS ========== */
.mobile-cards {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.kesaksian-card {
  background: white;
  border-radius: 14px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
  transition: all 0.2s;
}

.kesaksian-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
  transform: translateY(-2px);
}

.card-body-mobile {
  padding: 1rem;
}

.judul-mobile {
  font-weight: 600;
  color: var(--gray-800);
  font-size: 0.95rem;
  margin-bottom: 0.5rem;
  line-height: 1.4;
}

.user-mobile {
  font-size: 0.8rem;
  color: var(--gray-600);
  margin-bottom: 0.4rem;
  display: flex;
  align-items: center;
}

.date-mobile {
  font-size: 0.75rem;
  color: var(--gray-500);
  margin-bottom: 0.75rem;
  display: flex;
  align-items: center;
  gap: 0.3rem;
}

.date-mobile i {
  font-size: 0.8rem;
}

.card-footer-mobile {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.btn-action-mobile {
  display: inline-flex;
  align-items: center;
  padding: 0.4rem 0.75rem;
  background: white;
  border: 1px solid var(--teal-primary);
  border-radius: 999px;
  color: var(--teal-primary);
  font-size: 0.8rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s;
}

.btn-action-mobile:hover {
  background: var(--teal-primary);
  color: white;
}

/* ========== PAGINATION ========== */
.pagination-wrapper {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 1.5rem;
  padding: 1rem 1.5rem;
  background: white;
  border-radius: 14px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
}

.pagination-info {
  font-size: 0.85rem;
  color: var(--gray-600);
}

.pagination-links nav {
  display: flex;
}

.pagination {
  margin: 0;
  gap: 0.3rem;
}

.pagination .page-item .page-link {
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  color: var(--gray-700);
  padding: 0.45rem 0.75rem;
  font-size: 0.85rem;
  font-weight: 500;
  transition: all 0.2s;
}

.pagination .page-item .page-link:hover {
  background: var(--teal-light);
  border-color: var(--teal-primary);
  color: var(--teal-primary);
}

.pagination .page-item.active .page-link {
  background: linear-gradient(135deg, #2d6b63, #3d8b7d);
  border-color: var(--teal-primary);
  color: white;
  box-shadow: 0 2px 8px rgba(45, 107, 99, 0.3);
}

.pagination .page-item.disabled .page-link {
  background: var(--gray-100);
  border-color: var(--gray-200);
  color: var(--gray-400);
}

/* ========== EMPTY STATE ========== */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
}

.empty-icon {
  font-size: 4rem;
  margin-bottom: 1rem;
}

.empty-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--gray-800);
  margin-bottom: 0.5rem;
}

.empty-text {
  font-size: 0.95rem;
  color: var(--gray-600);
  margin: 0;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
  .page-header-card {
    padding: 1rem;
    border-radius: 14px;
  }

  .header-icon {
    width: 44px;
    height: 44px;
    font-size: 1.3rem;
  }

  .header-title {
    font-size: 1.2rem;
  }

  .header-subtitle {
    font-size: 0.8rem;
  }

  .filter-body {
    padding: 1rem;
  }

  .pagination-wrapper {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
  }

  .pagination-info {
    order: 2;
  }

  .pagination-links {
    order: 1;
  }
}

@media (max-width: 576px) {
  .header-icon-wrapper {
    gap: 0.75rem;
  }

  .header-icon {
    width: 40px;
    height: 40px;
    font-size: 1.2rem;
  }

  .header-title {
    font-size: 1.1rem;
  }

  .empty-state {
    padding: 3rem 1.5rem;
  }
}
</style>
@endpush
