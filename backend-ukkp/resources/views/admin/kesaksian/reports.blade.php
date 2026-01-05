@extends('layouts.admin')

@section('title', 'Laporan Kesaksian')

@section('content')

{{-- ================= PAGE HEADER ================= --}}
<div class="report-header-card mb-4">
  <div class="report-header-content">
    <div class="header-left-report">
      <div class="header-icon-report">
        <i class="bi bi-flag-fill"></i>
      </div>
      <div class="header-text-report">
        <h1 class="header-title-report">Laporan Kesaksian</h1>
        <p class="header-subtitle-report">Kesaksian yang dilaporkan oleh jemaat</p>
      </div>
    </div>
    <div class="header-actions-desktop-report">
      <a href="{{ route('admin.kesaksian.index') }}" class="btn-back-report">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>
  {{-- Mobile back button --}}
  <div class="header-actions-mobile-report">
    <a href="{{ route('admin.kesaksian.index') }}" class="btn-back-report mobile-full-report">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali ke Daftar</span>
    </a>
  </div>
</div>

{{-- ================= ALERT MESSAGES ================= --}}
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show custom-alert-report" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

{{-- ================= LIST LAPORAN ================= --}}
@if($kesaksians->count())
  <div class="report-list">
    @foreach($kesaksians as $k)
      <div class="report-card-item">
        <div class="report-card-body">
          {{-- Header --}}
          <div class="report-item-header">
            <h3 class="report-item-title">{{ $k->judul }}</h3>
            <div class="report-item-meta">
              <span class="meta-author">{{ optional($k->user)->nama ?? 'Anonim' }}</span>
              <span class="meta-separator">•</span>
              <span class="meta-date">{{ $k->created_at ? $k->created_at->translatedFormat('d M Y') : '-' }}</span>
            </div>
          </div>

          {{-- Content Preview --}}
          @if($k->isi_kesaksian)
            <div class="report-item-content">
              {{ Str::limit($k->isi_kesaksian, 150) }}
            </div>
          @endif

          {{-- Footer: Badges & Action --}}
          <div class="report-item-footer">
            <div class="report-badges">
              <span class="badge-report-count">
                <i class="bi bi-flag-fill"></i>
                {{ $k->reviews->whereNotNull('laporan')->count() }} Laporan
              </span>
              <span class="badge-status-report
                @php
                  $statusName = optional($k->statusKesaksian)->nama_status;
                  if($statusName === 'Dipublikasikan') echo 'status-publish';
                  elseif($statusName === 'Dilaporkan') echo 'status-reported';
                  elseif($statusName === 'Dihapus') echo 'status-deleted';
                  else echo 'status-pending';
                @endphp">
                {{ optional($k->statusKesaksian)->nama_status ?? 'Belum Diproses' }}
              </span>
            </div>
              <div class="report-actions d-flex gap-2">
                <a href="{{ route('admin.kesaksian.show', $k->id_kesaksian) }}" class="btn-detail-report">
                  Detail
                  <i class="bi bi-arrow-right"></i>
                </a>
                <button 
                  type="button"
                  class="btn btn-sm btn-danger btn-delete"
                  data-id="{{ $k->id_kesaksian }}"
                  data-title="{{ $k->judul }}">
                  Hapus
                </button>
              </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- Pagination --}}
  <div class="report-pagination">
    {{ $kesaksians->links('vendor.pagination.bootstrap-5') }}
  </div>

@else
  {{-- Empty State --}}
  <div class="empty-state-report">
    <div class="empty-icon-report">
      <i class="bi bi-flag"></i>
    </div>
    <h3 class="empty-title-report">Tidak Ada Laporan</h3>
    <p class="empty-text-report">Belum ada kesaksian yang dilaporkan oleh jemaat</p>
  </div>
@endif

@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        const title = btn.dataset.title || 'kesaksian';

        const swalResult = await Swal.fire({
          title: 'Hapus kesaksian?',
          text: `\"${title}\" akan ditandai Dihapus`,
          input: 'textarea',
          inputLabel: 'Alasan penghapusan',
          inputPlaceholder: 'Tuliskan alasan (min. 5 karakter)',
          showCancelButton: true,
          confirmButtonText: 'Hapus',
          cancelButtonText: 'Batal',
          preConfirm: (val) => {
            if (!val || val.trim().length < 5) {
              Swal.showValidationMessage('Alasan minimal 5 karakter');
              return false;
            }
            return val.trim();
          }
        });

        if (!swalResult.isConfirmed) return;

        try {
          btn.disabled = true;
          const res = await fetch(`/admin/kesaksian/${id}/moderate`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrf,
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ action: 'delete', reason: swalResult.value })
          });

          const data = await res.json();
          if (!res.ok || !data.success) {
            throw new Error(data?.message || 'Gagal menghapus kesaksian');
          }

          await Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: data.message || 'Kesaksian dihapus'
          });

          window.location.reload();
        } catch (err) {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: err.message || 'Gagal menghapus kesaksian'
          });
        } finally {
          btn.disabled = false;
        }
      });
    });
  });
</script>
@endpush

 @push('styles')
<style>
/* ========== COLOR VARIABLES ========== */
:root {
  --teal-primary: #2d6b63;
  --teal-hover: #255a53;
  --teal-light: #e0f2f1;
  --teal-gradient: linear-gradient(135deg, #2d6b63, #3d8b7d);
  --warning-gradient: linear-gradient(135deg, #f59e0b, #d97706);
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-400: #9ca3af;
  --gray-500: #6b7280;
  --gray-600: #4b5563;
  --gray-700: #374151;
  --gray-800: #1f2937;
}

/* ========== HEADER ========== */
.report-header-card {
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  padding: 0.85rem 1rem;
  border: 1px solid var(--gray-200);
}

.report-header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.header-left-report {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex: 1;
}

.header-icon-report {
  width: 40px;
  height: 40px;
  background: var(--warning-gradient);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.2rem;
  flex-shrink: 0;
  box-shadow: 0 2px 6px rgba(245, 158, 11, 0.2);
}

.header-text-report {
  flex: 1;
}

.header-title-report {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.2rem 0;
  line-height: 1.3;
}

.header-subtitle-report {
  font-size: 0.8rem;
  color: var(--gray-500);
  margin: 0;
}

.btn-back-report {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.5rem 1rem;
  background: var(--gray-100);
  color: var(--gray-700);
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.2s ease;
}

.btn-back-report:hover {
  background: var(--gray-200);
  color: var(--gray-800);
  transform: translateY(-1px);
}

.header-actions-desktop-report {
  flex-shrink: 0;
}

.header-actions-mobile-report {
  display: none;
  margin-top: 1rem;
}

.btn-back-report.mobile-full-report {
  width: 100%;
  justify-content: center;
}

/* ========== CUSTOM ALERT ========== */
.custom-alert-report {
  border-radius: 12px;
  border-left: 4px solid #10b981;
  padding: 1rem 1.25rem;
  font-size: 0.9rem;
}

/* ========== REPORT LIST ========== */
.report-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.report-card-item {
  background: white;
  border-radius: 12px;
  border: 1px solid var(--gray-200);
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: all 0.2s ease;
}

.report-card-item:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  transform: translateY(-1px);
}

.report-card-body {
  padding: 1rem;
}

/* ========== REPORT ITEM HEADER ========== */
.report-item-header {
  margin-bottom: 0.65rem;
}

.report-item-title {
  font-size: 1rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.4rem 0;
  line-height: 1.3;
}

.report-item-meta {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.75rem;
  color: var(--gray-500);
}

.meta-author {
  font-weight: 600;
}

.meta-separator {
  opacity: 0.5;
}

/* ========== REPORT ITEM CONTENT ========== */
.report-item-content {
  font-size: 0.85rem;
  line-height: 1.5;
  color: var(--gray-600);
  margin-bottom: 0.85rem;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* ========== REPORT ITEM FOOTER ========== */
.report-item-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 0.75rem;
  padding-top: 0.85rem;
  border-top: 1px solid var(--gray-100);
}

.report-badges {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  flex: 1;
}

/* ========== BADGES ========== */
.badge-report-count {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.35rem 0.7rem;
  background: linear-gradient(135deg, #fef3c7, #fde68a);
  color: #92400e;
  border: 1px solid #fcd34d;
  border-radius: 999px;
  font-size: 0.72rem;
  font-weight: 600;
  white-space: nowrap;
}

.badge-report-count i {
  font-size: 0.7rem;
}

.badge-status-report {
  display: inline-flex;
  align-items: center;
  padding: 0.35rem 0.7rem;
  border-radius: 999px;
  font-size: 0.72rem;
  font-weight: 600;
  white-space: nowrap;
}

.badge-status-report.status-publish {
  background: linear-gradient(135deg, #d1fae5, #a7f3d0);
  color: #065f46;
  border: 1px solid #6ee7b7;
}

.badge-status-report.status-reported {
  background: linear-gradient(135deg, #fef3c7, #fde68a);
  color: #92400e;
  border: 1px solid #fcd34d;
}

.badge-status-report.status-deleted {
  background: linear-gradient(135deg, #fee2e2, #fecaca);
  color: #991b1b;
  border: 1px solid #fca5a5;
}

.badge-status-report.status-pending {
  background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
  color: #3730a3;
  border: 1px solid #a5b4fc;
}

/* ========== BUTTON DETAIL ========== */
.btn-detail-report {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.45rem 0.9rem;
  background: var(--teal-light);
  color: var(--teal-primary);
  border: 1px solid rgba(45, 107, 99, 0.2);
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.8rem;
  font-weight: 600;
  transition: all 0.2s ease;
  white-space: nowrap;
}

.btn-detail-report:hover {
  background: var(--teal-primary);
  color: white;
  border-color: var(--teal-primary);
  transform: translateX(2px);
}

.btn-detail-report i {
  font-size: 0.75rem;
}

/* ========== PAGINATION ========== */
.report-pagination {
  margin-top: 1.5rem;
  display: flex;
  justify-content: center;
}

/* ========== EMPTY STATE ========== */
.empty-state-report {
  background: white;
  border-radius: 12px;
  border: 1px solid var(--gray-200);
  padding: 3rem 2rem;
  text-align: center;
}

.empty-icon-report {
  width: 80px;
  height: 80px;
  background: var(--gray-100);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.5rem;
}

.empty-icon-report i {
  font-size: 2.5rem;
  color: var(--gray-400);
}

.empty-title-report {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.5rem 0;
}

.empty-text-report {
  font-size: 0.9rem;
  color: var(--gray-500);
  margin: 0;
}

/* ========== RESPONSIVE TABLET ========== */
@media (max-width: 768px) {
  .report-header-content {
    flex-direction: column;
    align-items: flex-start;
  }

  .header-actions-desktop-report {
    display: none;
  }

  .header-actions-mobile-report {
    display: block;
  }

  .header-icon-report {
    width: 38px;
    height: 38px;
    font-size: 1.15rem;
  }

  .header-title-report {
    font-size: 1.05rem;
  }

  .report-item-footer {
    flex-direction: column;
    align-items: flex-start;
  }

  .btn-detail-report {
    width: 100%;
    justify-content: center;
  }
}

/* ========== RESPONSIVE MOBILE ========== */
@media (max-width: 576px) {
  .report-header-card {
    padding: 0.75rem 0.85rem;
  }

  .header-icon-report {
    width: 36px;
    height: 36px;
    font-size: 1.1rem;
  }

  .header-title-report {
    font-size: 0.95rem;
  }

  .header-subtitle-report {
    font-size: 0.75rem;
  }

  .report-card-body {
    padding: 0.85rem;
  }

  .report-item-title {
    font-size: 0.95rem;
  }

  .report-item-meta {
    font-size: 0.7rem;
  }

  .report-item-content {
    font-size: 0.8rem;
  }

  .report-badges {
    gap: 0.4rem;
  }

  .badge-report-count,
  .badge-status-report {
    font-size: 0.7rem;
    padding: 0.3rem 0.6rem;
  }

  .btn-detail-report {
    font-size: 0.78rem;
    padding: 0.4rem 0.8rem;
  }

  .empty-icon-report {
    width: 70px;
    height: 70px;
  }

  .empty-icon-report i {
    font-size: 2rem;
  }

  .empty-title-report {
    font-size: 1.1rem;
  }

  .empty-text-report {
    font-size: 0.85rem;
  }
}
</style>
@endpush
