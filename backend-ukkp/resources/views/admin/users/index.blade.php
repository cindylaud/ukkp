@extends('layouts.admin')

@section('title', 'Kelola Pengguna - UKKP Admin')

@section('content')

<!-- Page Title -->
<div class="page-header-section">
  <div class="page-title-group">
    <h1 class="page-title">Kelola Pengguna</h1>
    <p class="page-subtitle">Manajemen akun admin, gembala, dan jemaat</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('admin.users.create') }}" class="btn-create-user">
      <span class="btn-icon">+</span>
      <span class="btn-text">Tambah Pengguna</span>
    </a>
  </div>
</div>

<!-- Unverified Users Notification -->
@if(isset($newUsersCount) && $newUsersCount > 0)
  <div class="notification-card unverified-notification">
    <div class="notification-left">
      <div class="notification-icon">⚠️</div>
      <div class="notification-text">
        <strong>Ada {{ $newUsersCount }} pengguna belum diverifikasi</strong>
        <p>Verifikasi akun pengguna untuk memberikan akses penuh</p>
      </div>
    </div>
    <div class="notification-action">
      <a href="{{ route('admin.users.index', ['unverified' => 1]) }}" class="btn-notification">
        Lihat Pengguna
      </a>
    </div>
  </div>
@endif

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- Filter Card -->
<div class="filter-card">
  <form method="GET" action="{{ route('admin.users.index') }}">
    <div class="filter-row">
      <div class="filter-col-wide">
        <input type="text" name="search" class="form-control filter-input" placeholder="Cari nama atau email..." value="{{ request('search') }}" />
      </div>
      <div class="filter-col">
        <select name="role" class="form-select filter-input">
          <option value="">Semua Role</option>
          <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
          <option value="gembala" {{ request('role') === 'gembala' ? 'selected' : '' }}>Gembala</option>
          <option value="jemaat" {{ request('role') === 'jemaat' ? 'selected' : '' }}>Jemaat</option>
        </select>
      </div>
      <div class="filter-col-checkbox">
        <div class="form-check filter-checkbox">
          <input class="form-check-input" type="checkbox" value="1" id="unverifiedCheck" name="unverified" {{ request('unverified') ? 'checked' : '' }}>
          <label class="form-check-label" for="unverifiedCheck">
            Belum diverifikasi
          </label>
        </div>
      </div>
      <div class="filter-buttons">
        <button type="submit" class="btn-filter">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="btn-reset">Reset</a>
      </div>
    </div>
  </form>
</div>

<!-- Desktop Table -->
<div class="users-table-card desktop-only">
  @if(isset($users) && $users->count() > 0)
  <div class="table-responsive">
    <table class="users-table">
      <thead>
        <tr>
          <th>Pengguna</th>
          <th>Username</th>
          <th>Telepon</th>
          <th>Role</th>
          <th>Status Verifikasi</th>
          <th class="text-end" style="width:120px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $user)
        <tr class="user-row">
          <td>
            <div class="user-info">
              <div class="user-avatar">
                {{ strtoupper(substr($user->nama, 0, 1)) }}
              </div>
              <div class="user-details">
                <a href="{{ route('admin.users.show', $user->id_user) }}" class="user-name">{{ $user->nama }}</a>
                <div class="user-email">{{ $user->email }}</div>
              </div>
            </div>
          </td>
          <td class="text-muted user-meta">{{ $user->username }}</td>
          <td class="text-muted user-meta">{{ $user->no_telp }}</td>
          <td>
            @if($user->role === 'admin')
              <span class="role-badge role-admin">Admin</span>
            @elseif($user->role === 'gembala')
              <span class="role-badge role-gembala">Gembala</span>
            @else
              <span class="role-badge role-jemaat">Jemaat</span>
            @endif
          </td>
          <td>
            @if($user->is_verified)
              <span class="status-badge verified-badge">Terverifikasi</span>
            @else
              <span class="status-badge unverified-badge">Belum diverifikasi</span>
            @endif
          </td>
          <td class="text-end">
            <a href="{{ route('admin.users.show', $user->id_user) }}" class="btn-detail-desktop">
              Detail <i class="bi bi-chevron-right ms-1"></i>
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div class="empty-state">
    <div class="empty-icon">👥</div>
    <h4 class="empty-title">Tidak ada pengguna ditemukan</h4>
    <p class="empty-text">Coba ubah filter pencarian Anda</p>
  </div>
  @endif
</div>

<!-- Mobile Cards -->
<div class="mobile-only">
  @if(isset($users) && $users->count() > 0)
    @foreach($users as $user)
    <div class="user-mobile-card">
      <div class="card-header-mobile">
        <div class="user-info-mobile">
          <div class="user-avatar-mobile">
            {{ strtoupper(substr($user->nama, 0, 1)) }}
          </div>
          <div class="user-details-mobile">
            <div class="user-name-mobile">{{ $user->nama }}</div>
            <div class="user-email-mobile">{{ $user->email }}</div>
          </div>
        </div>
      </div>
      <div class="card-body-mobile">
        <div class="badges-mobile">
          @if($user->role === 'admin')
            <span class="role-badge role-admin">Admin</span>
          @elseif($user->role === 'gembala')
            <span class="role-badge role-gembala">Gembala</span>
          @else
            <span class="role-badge role-jemaat">Jemaat</span>
          @endif
          @if(!$user->is_verified)
            <span class="status-badge unverified-badge">Belum diverifikasi</span>
          @else
            <span class="status-badge verified-badge">Terverifikasi</span>
          @endif
        </div>
      </div>
      <div class="card-footer-mobile">
        <a href="{{ route('admin.users.show', $user->id_user) }}" class="btn-detail-mobile">
          Detail
          <span class="arrow-icon">›</span>
        </a>
      </div>
    </div>
    @endforeach
  @else
  <div class="empty-state">
    <div class="empty-icon">👥</div>
    <h4 class="empty-title">Tidak ada pengguna ditemukan</h4>
    <p class="empty-text">Coba ubah filter pencarian Anda</p>
  </div>
  @endif
</div>

<!-- Pagination -->
@if(isset($users) && $users->count() > 0)
<div class="pagination-wrapper">
  <div class="pagination-nav">
    {{ $users->links('vendor.pagination.bootstrap-5') }}
  </div>
</div>
@endif

@endsection

@push('styles')
<style>
:root {
  --teal-primary: #2d6b63;
  --teal-hover: #255a53;
  --teal-light: #e0f2f1;
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-300: #d1d5db;
  --gray-600: #6b7280;
  --gray-700: #374151;
  --gray-800: #1f2937;
  --amber-50: #fffbeb;
  --amber-100: #fef3c7;
  --amber-600: #d97706;
}

/* Page Title Section */
.page-header-section {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1.2rem;
  margin-bottom: 1.5rem;
}

.page-title-group {
  flex: 1;
}

.page-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.3rem 0;
  line-height: 1.2;
}

.page-subtitle {
  font-size: 0.9rem;
  color: var(--gray-600);
  opacity: 0.75;
  margin: 0;
  line-height: 1.4;
}

.page-actions {
  display: flex;
  gap: 0.5rem;
  flex-shrink: 0;
}

.btn-create-user {
  background: var(--teal-primary);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 0.6rem 1.1rem;
  font-size: 0.9rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  text-decoration: none;
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-create-user:hover {
  background: var(--teal-hover);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(45, 107, 99, 0.2);
  color: white;
}

/* Notification Card */
.notification-card {
  background: white;
  border-radius: 12px;
  padding: 0.95rem 1rem;
  margin-bottom: 1.2rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  border-left: 5px solid var(--amber-600);
}

.unverified-notification {
  background: linear-gradient(135deg, #fffbeb, #fef3c7);
}

.notification-left {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex: 1;
}

.notification-icon {
  font-size: 1.5rem;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
}

.notification-text {
  flex: 1;
}

.notification-text strong {
  display: block;
  font-size: 0.95rem;
  color: var(--gray-800);
  margin-bottom: 0.15rem;
  font-weight: 600;
}

.notification-text p {
  font-size: 0.8rem;
  color: var(--gray-600);
  margin: 0;
  line-height: 1.3;
}

.notification-action {
  flex-shrink: 0;
}

.btn-notification {
  background: var(--amber-600);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 0.55rem 1rem;
  font-size: 0.85rem;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s;
  display: inline-block;
  white-space: nowrap;
}

.btn-notification:hover {
  background: #b45309;
  transform: translateY(-1px);
  color: white;
}

/* Success Alert */
.alert-success {
  background: #f0fdf4 !important;
  border: 1px solid #bbf7d0 !important;
  border-radius: 12px !important;
  padding: 0.85rem 1rem !important;
  margin-bottom: 1.2rem !important;
}

.alert-success {
  color: #166534 !important;
}

/* Filter Card */
.filter-card {
  background: white;
  border-radius: 12px;
  padding: 0.85rem;
  margin-bottom: 1.2rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.filter-row {
  display: grid;
  grid-template-columns: 2fr 1.2fr 1.2fr auto;
  gap: 0.6rem;
  align-items: center;
}

.filter-col-wide,
.filter-col,
.filter-col-checkbox,
.filter-buttons {
  display: flex;
  align-items: center;
}

.filter-input {
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  padding: 0.5rem 0.75rem;
  font-size: 0.85rem;
  transition: all 0.2s;
}

.filter-input:focus {
  border-color: var(--teal-primary);
  box-shadow: 0 0 0 3px rgba(45, 107, 99, 0.1);
  outline: none;
}

.filter-checkbox {
  margin: 0;
  white-space: nowrap;
}

.filter-checkbox label {
  font-size: 0.85rem;
  color: var(--gray-700);
  margin-left: 0.3rem;
}

.filter-buttons {
  display: flex;
  gap: 0.5rem;
}

.btn-filter,
.btn-reset {
  padding: 0.5rem 0.9rem;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 500;
  border: none;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  display: inline-block;
}

.btn-filter {
  background: var(--teal-primary);
  color: white;
}

.btn-filter:hover {
  background: var(--teal-hover);
  transform: translateY(-1px);
}

.btn-reset {
  background: white;
  color: var(--gray-700);
  border: 1px solid var(--gray-300);
}

.btn-reset:hover {
  background: var(--gray-50);
  border-color: var(--gray-400);
  color: var(--gray-700);
}

/* Desktop Table */
.users-table-card {
  background: white;
  border-radius: 12px;
  padding: 0;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  overflow: hidden;
}

.users-table {
  width: 100%;
  border-collapse: collapse;
  margin: 0;
}

.users-table thead {
  background: var(--gray-50);
  border-bottom: 1px solid var(--gray-200);
}

.users-table th {
  padding: 0.7rem 1rem;
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--gray-700);
  text-align: left;
  text-transform: uppercase;
  letter-spacing: 0.3px;
}

.users-table tbody tr {
  border-bottom: 1px solid var(--gray-100);
  transition: background 0.2s;
}

.users-table tbody tr:hover {
  background: var(--gray-50);
}

.users-table tbody tr:last-child {
  border-bottom: none;
}

.users-table td {
  padding: 0.85rem 1rem;
  font-size: 0.85rem;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 0.7rem;
}

/* ========== GLOBAL AVATAR & BADGES ========== */
/* Avatar Circle - Consistent across all devices */
.user-avatar {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: #CBD5E1;
  color: #1F2937;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.95rem;
  flex-shrink: 0;
}

.user-details {
  flex: 1;
  min-width: 0;
}

.user-name {
  font-weight: 600;
  color: var(--gray-800);
  text-decoration: none;
  display: block;
  margin-bottom: 0.1rem;
}

.user-name:hover {
  color: var(--teal-primary);
}

.user-email {
  font-size: 0.75rem;
  color: var(--gray-600);
}

.user-meta {
  font-size: 0.85rem;
  color: var(--gray-600);
}

/* Role Badges - Consistent across all devices */
.role-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  color: #FFFFFF;
}

.role-admin {
  background: #EF4444;
}

.role-gembala {
  background: #3B82F6;
}

.role-jemaat {
  background: #8B5CF6;
}

/* Status Badges - Consistent across all devices */
.status-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  color: #FFFFFF;
}

.verified-badge {
  background: #10B981;
}

.unverified-badge {
  background: #F59E0B;
}

/* Desktop Detail Button */
.btn-detail-desktop {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.3rem;
  background: white;
  color: var(--teal-primary);
  border: 1px solid var(--teal-primary);
  border-radius: 8px;
  padding: 0.45rem 0.75rem;
  font-size: 0.8rem;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-detail-desktop:hover {
  background: var(--teal-primary);
  color: white;
}

.btn-detail-desktop i {
  font-size: 0.75rem;
}

/* Mobile Cards */
.mobile-only {
  display: none;
}

.user-mobile-card {
  background: white;
  border-radius: 12px;
  padding: 0.85rem;
  margin-bottom: 0.8rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: all 0.2s;
}

.user-mobile-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  transform: translateY(-2px);
}

.card-header-mobile {
  margin-bottom: 0.7rem;
}

.user-info-mobile {
  display: flex;
  align-items: center;
  gap: 0.7rem;
}

/* Mobile uses same avatar class */
.user-avatar-mobile {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: #CBD5E1;
  color: #1F2937;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.95rem;
  flex-shrink: 0;
}

.user-details-mobile {
  flex: 1;
  min-width: 0;
}

.user-name-mobile {
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--gray-800);
  margin-bottom: 0.1rem;
}

.user-email-mobile {
  font-size: 0.75rem;
  color: var(--gray-600);
}

.card-body-mobile {
  margin-bottom: 0.7rem;
}

.badges-mobile {
  display: flex;
  flex-wrap: wrap;
  gap: 0.4rem;
}

.card-footer-mobile {
  padding-top: 0.7rem;
  border-top: 1px solid var(--gray-100);
}

.btn-detail-mobile {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  padding: 0.55rem 0.8rem;
  background: white;
  color: var(--teal-primary);
  border: 1px solid var(--teal-primary);
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s;
}

.btn-detail-mobile:hover {
  background: var(--teal-primary);
  color: white;
}

.arrow-icon {
  font-size: 1.2rem;
  line-height: 1;
}

/* Empty State */
.empty-state {
  padding: 3rem 1rem;
  text-align: center;
}

.empty-icon {
  width: 80px;
  height: 80px;
  background: var(--gray-100);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.5rem;
  margin: 0 auto 1rem;
}

.empty-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: var(--gray-800);
  margin-bottom: 0.4rem;
}

.empty-text {
  font-size: 0.85rem;
  color: var(--gray-600);
  margin: 0;
}

/* Pagination - Matching Khotbah Style */
.pagination-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
  margin-top: 1.5rem;
  padding: 0;
}

/* Override Bootstrap Pagination - Admin Teal Style */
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
  background-color: rgba(45, 107, 99, 0.1);
  border-color: #4a9b8e;
  color: #2d6b63;
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(45, 107, 99, 0.1);
}

/* Active State - Admin Teal Gradient */
.pagination .page-item.active .page-link {
  background: linear-gradient(135deg, #2d6b63, #3d8b7d);
  color: #ffffff;
  border-color: #2d6b63;
  font-weight: 700;
  box-shadow: 0 6px 16px rgba(45, 107, 99, 0.3);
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

/* Responsive */
.desktop-only {
  display: block;
}

@media (max-width: 768px) {
  .page-header-section {
    flex-direction: column;
    align-items: stretch;
    gap: 1rem;
    margin-bottom: 1.2rem;
  }

  .page-title {
    font-size: 1.4rem;
  }

  .page-subtitle {
    font-size: 0.85rem;
  }

  .page-actions {
    width: 100%;
  }

  .btn-create-user {
    width: 100%;
    justify-content: center;
  }

  .notification-card {
    flex-direction: column;
    align-items: stretch;
    padding: 0.85rem;
  }

  .notification-left {
    gap: 0.6rem;
  }

  .notification-action {
    width: 100%;
  }

  .btn-notification {
    width: 100%;
    text-align: center;
  }

  .filter-card {
    padding: 0.75rem;
  }

  .filter-row {
    grid-template-columns: 1fr;
    gap: 0.6rem;
  }

  .filter-col-checkbox {
    padding: 0.3rem 0;
  }

  .filter-buttons {
    width: 100%;
  }

  .btn-filter,
  .btn-reset {
    flex: 1;
    text-align: center;
  }

  .desktop-only {
    display: none !important;
  }

  .mobile-only {
    display: block;
  }

  .pagination-wrapper {
    margin-top: 1.2rem;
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

@media (max-width: 576px) {
  .page-title {
    font-size: 1.2rem;
  }

  .user-mobile-card {
    padding: 0.75rem;
  }

  .user-avatar-mobile {
    width: 38px;
    height: 38px;
    font-size: 0.9rem;
  }

  .user-name-mobile {
    font-size: 0.9rem;
  }

  .user-email-mobile {
    font-size: 0.7rem;
  }

  .btn-detail-mobile {
    font-size: 0.8rem;
  }

  .pagination .page-link {
    min-width: 32px;
    height: 32px;
    padding: 4px 8px;
    font-size: 0.75rem;
  }
}
</style>
@endpush
