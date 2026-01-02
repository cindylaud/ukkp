@extends('layouts.admin')

@section('title', 'Detail Pengguna - UKKP Admin')

@section('content')

<!-- ================= DETAIL HEADER CARD ================= -->
<div class="detail-header-card mb-4">
  <div class="detail-header-content">
    <div class="header-left">
      <div class="header-text-detail">
        <h1 class="header-title-detail">{{ $user->nama }}</h1>
        <p class="header-subtitle-detail">{{ $user->email }} • {{ $user->tanggal_join?->translatedFormat('d F Y') ?? '-' }}</p>
      </div>
    </div>
    <div class="header-actions-desktop">
      @if(!$user->is_verified)
        <form action="{{ route('admin.users.verify', $user->id_user) }}" method="POST" class="verify-form-inline">
          @csrf
          <button type="submit" class="btn-action-verify">
            <i class="bi bi-check-circle me-1"></i>
            <span>Verifikasi</span>
          </button>
        </form>
      @endif
      <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Yakin hapus pengguna ini?')" class="delete-form-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-action-delete">
          <i class="bi bi-trash me-1"></i>
          <span>Hapus</span>
        </button>
      </form>
      <a href="{{ route('admin.users.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>
  {{-- Mobile back button --}}
  <div class="header-actions-mobile">
    @if(!$user->is_verified)
      <form action="{{ route('admin.users.verify', $user->id_user) }}" method="POST" class="mobile-full verify-form-inline">
        @csrf
        <button type="submit" class="btn-action-verify mobile-full">
          <i class="bi bi-check-circle me-1"></i>
          <span>Verifikasi</span>
        </button>
      </form>
    @endif
    <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Yakin hapus pengguna ini?')" class="delete-form-inline mobile-full">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn-action-delete mobile-full">
        <i class="bi bi-trash me-1"></i>
        <span>Hapus</span>
      </button>
    </form>
    <a href="{{ route('admin.users.index') }}" class="btn-back mobile-full">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali ke Daftar</span>
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- ================= CARD A: INFORMASI PENGGUNA ================= -->
<div class="info-card-show mb-4">
  <div class="card-header-show">
    <i class="bi bi-info-circle"></i>
    <span>Informasi Pengguna</span>
  </div>
  <div class="card-body-show">
    <div class="info-grid">
      <div class="info-item">
        <div class="info-label">Username</div>
        <div class="info-value">{{ $user->username }}</div>
      </div>

      <div class="info-item">
        <div class="info-label">Email</div>
        <div class="info-value">{{ $user->email }}</div>
      </div>

      <div class="info-item">
        <div class="info-label">Telepon</div>
        <div class="info-value">{{ $user->no_telp ?? '-' }}</div>
      </div>

      <div class="info-item">
        <div class="info-label">Role Pengguna</div>
        <div class="info-value">
          @if($user->role === 'admin')
            <span class="badge-role role-admin">Admin</span>
          @elseif($user->role === 'gembala')
            <span class="badge-role role-gembala">Gembala</span>
          @else
            <span class="badge-role role-jemaat">Jemaat</span>
          @endif
        </div>
      </div>

      <div class="info-item">
        <div class="info-label">Status Verifikasi</div>
        <div class="info-value">
          @if($user->is_verified)
            <span class="badge-status-show badge-status-verified-show">
              <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
            </span>
          @else
            <span class="badge-status-show badge-status-unverified-show">
              <i class="bi bi-exclamation-circle-fill me-1"></i> Belum diverifikasi
            </span>
          @endif
        </div>
      </div>

      @if($user->is_verified && $user->verified_at)
      <div class="info-item">
        <div class="info-label">Diverifikasi pada</div>
        <div class="info-value">{{ $user->verified_at->translatedFormat('d M Y, H:i') }}</div>
      </div>
      @endif
    </div>
  </div>
</div>

<!-- ================= CARD B: STATISTIK AKTIVITAS ================= -->
<div class="stats-card-show mb-4">
  <div class="card-header-show">
    <i class="bi bi-bar-chart"></i>
    <span>Statistik Aktivitas</span>
  </div>
  <div class="card-body-show">
    <div class="stats-grid">
      <div class="stat-pill">
        <i class="bi bi-eye-fill"></i>
        <span>0 Khotbah Dilihat</span>
      </div>

      <div class="stat-pill">
        <i class="bi bi-pencil-fill"></i>
        <span>0 Kesaksian</span>
      </div>

      <div class="stat-pill">
        <i class="bi bi-chat-left-quote-fill"></i>
        <span>0 Refleksi</span>
      </div>
    </div>
  </div>
</div>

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

/* ========== ALERT ========== */
.alert-success {
  background: #f0fdf4 !important;
  border: 1px solid #bbf7d0 !important;
  border-radius: 12px !important;
  padding: 0.85rem 1rem !important;
  margin-bottom: 1.2rem !important;
  color: #166534 !important;
}

.alert-success .btn-close {
  opacity: 0.5;
}

/* ========== DETAIL HEADER ========== */
.detail-header-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  padding: 1.25rem 1.5rem;
  border: 1px solid var(--gray-200);
  margin-bottom: 1.5rem;
}

.detail-header-content {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 2rem;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 0;
  flex: 1;
  min-width: 0;
}

.header-text-detail {
  flex: 1;
  min-width: 0;
}

.header-title-detail {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.5rem 0;
  line-height: 1.3;
}

.header-subtitle-detail {
  font-size: 0.875rem;
  color: #6b7280;
  margin: 0 0 1.25rem 0;
  line-height: 1.5;
}

.header-actions-desktop {
  display: flex;
  gap: 0.6rem;
  flex-wrap: wrap;
  justify-content: flex-end;
  padding-top: 0.3rem;
}

.header-actions-mobile {
  display: none;
  gap: 0.5rem;
  flex-direction: column;
  align-items: stretch;
}

.btn-back {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: white;
  color: var(--gray-700);
  border: 1px solid var(--gray-300);
  border-radius: 8px;
  padding: 0.6rem 1rem;
  font-size: 0.9rem;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-back:hover {
  background: var(--gray-50);
  border-color: var(--gray-400);
  color: var(--gray-800);
}

.btn-action-verify {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 0.6rem 1rem;
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-action-verify:hover {
  background: linear-gradient(135deg, #d97706, #b45309);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
}

.btn-action-delete {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: white;
  color: #dc2626;
  border: 1.5px solid #dc2626;
  border-radius: 8px;
  padding: 0.55rem 0.95rem;
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-action-delete:hover {
  background: #fef2f2;
  border-color: #991b1b;
  color: #991b1b;
}

.verify-form-inline,
.delete-form-inline {
  margin: 0;
}

/* ========== INFO CARD ========== */
.info-card-show {
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
  overflow: hidden;
}

.card-header-show {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  background: var(--gray-50);
  border-bottom: 1px solid var(--gray-200);
  padding: 1rem;
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--gray-700);
}

.card-header-show i {
  font-size: 1.15rem;
  color: var(--teal-primary);
}

.card-body-show {
  padding: 1.25rem;
}

.info-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1rem;
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.info-label {
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--gray-600);
  text-transform: uppercase;
  letter-spacing: 0.4px;
}

.info-value {
  font-size: 1rem;
  font-weight: 500;
  color: var(--gray-800);
  line-height: 1.4;
}

/* ========== BADGES - MATCHING GLOBAL STANDARD ========== */
.badge-role {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  color: #FFFFFF;
}

/* Specific role colors */
.role-admin {
  background: #EF4444;
}

.role-gembala {
  background: #3B82F6;
}

.role-jemaat {
  background: #8B5CF6;
}

.badge-status-show {
  display: inline-flex;
  align-items: center;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  color: #FFFFFF;
}

.badge-status-verified-show {
  background: #10B981;
}

.badge-status-unverified-show {
  background: #F59E0B;
}

/* ========== STATS CARD ========== */
.stats-card-show {
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
  overflow: hidden;
}

.stats-grid {
  display: flex;
  flex-direction: column;
  gap: 0.8rem;
}

.stat-pill {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding: 0.85rem 1rem;
  background: var(--gray-50);
  border-radius: 12px;
  border: 1px solid var(--gray-200);
  transition: all 0.2s;
}

.stat-pill:hover {
  background: var(--teal-light);
  border-color: var(--teal-primary);
  transform: translateX(4px);
}

.stat-pill i {
  font-size: 1.35rem;
  color: var(--teal-primary);
  flex-shrink: 0;
  width: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.stat-pill span {
  font-size: 0.95rem;
  font-weight: 500;
  color: var(--gray-800);
  line-height: 1.3;
}

.text-muted-show {
  color: var(--gray-500);
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
  .detail-header-card {
    padding: 1rem;
  }

  .detail-header-content {
    flex-direction: column;
    align-items: stretch;
    gap: 1rem;
  }

  .header-left {
    gap: 0;
  }

  .header-title-detail {
    font-size: 1.25rem;
    margin: 0 0 0.4rem 0;
  }

  .header-subtitle-detail {
    font-size: 0.875rem;
    margin: 0 0 1rem 0;
  }

  .header-actions-desktop {
    display: none;
  }

  .header-actions-mobile {
    display: flex;
  }

  .mobile-full {
    width: 100% !important;
    justify-content: center;
  }

  .card-body-show {
    padding: 1rem;
  }

  .info-grid {
    gap: 0.85rem;
  }

  .info-label {
    font-size: 0.7rem;
  }

  .info-value {
    font-size: 0.95rem;
  }

  .stats-grid {
    gap: 0.6rem;
  }

  .stat-pill {
    padding: 0.75rem 0.9rem;
    gap: 0.65rem;
  }

  .stat-pill i {
    font-size: 1.25rem;
    width: 36px;
  }

  .stat-pill span {
    font-size: 0.9rem;
  }
}

@media (max-width: 576px) {
  .detail-header-card {
    padding: 0.85rem;
  }

  .header-left {
    gap: 0;
  }

  .header-title-detail {
    font-size: 1.1rem;
    margin: 0 0 0.4rem 0;
  }

  .header-subtitle-detail {
    font-size: 0.875rem;
    margin: 0 0 0.9rem 0;
  }

  .header-actions-mobile {
    gap: 0.4rem;
  }

  .btn-back,
  .btn-action-verify,
  .btn-action-delete {
    padding: 0.55rem 0.85rem;
    font-size: 0.85rem;
  }

  .card-header-show {
    padding: 0.9rem;
    font-size: 0.9rem;
  }

  .card-body-show {
    padding: 0.9rem;
  }

  .info-item {
    gap: 0.3rem;
  }

  .info-label {
    font-size: 0.65rem;
  }

  .info-value {
    font-size: 0.9rem;
  }

  .badge-role,
  .badge-status-show {
    font-size: 0.75rem;
    padding: 0.25rem 0.65rem;
  }

  .stat-pill {
    padding: 0.65rem 0.8rem;
    gap: 0.55rem;
  }

  .stat-pill i {
    font-size: 1.15rem;
    width: 32px;
  }

  .stat-pill span {
    font-size: 0.85rem;
  }
}
</style>
@endpush
