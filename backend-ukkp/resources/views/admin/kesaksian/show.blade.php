@extends('layouts.admin')

@section('title', 'Detail Kesaksian')

@section('content')

{{-- ================= PAGE HEADER ================= --}}
<div class="detail-header-card mb-4">
  <div class="detail-header-content">
    <div class="header-left">
      <div class="header-icon-detail">
        <i class="bi bi-chat-left-quote"></i>
      </div>
      <div class="header-text-detail">
        <h1 class="header-title-detail">{{ $kesaksian->judul }}</h1>
          <p class="header-subtitle-detail">
            {{ \App\Helpers\AuthorDisplayHelper::displayAuthorAdmin($kesaksian) }}
            • {{ $kesaksian->created_at?->translatedFormat('d F Y') ?? '-' }}
          </p>
      </div>
    </div>
    <div class="header-actions-desktop">
      <a href="{{ route('admin.kesaksian.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
      </a>
    </div>
  </div>
  {{-- Mobile back button --}}
  <div class="header-actions-mobile">
    <a href="{{ route('admin.kesaksian.index') }}" class="btn-back mobile-full">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali ke Daftar</span>
    </a>
  </div>
</div>

<!-- ================= CARD A: INFORMASI KESAKSIAN ================= -->
<div class="info-card-show mb-4">
  <div class="card-header-show">
    <i class="bi bi-info-circle"></i>
    <span>Informasi Kesaksian</span>
  </div>
  <div class="card-body-show">
    <div class="info-grid">
      <div class="info-item">
        <div class="info-label">Penulis</div>
          <div class="info-value">
            <p class="text-muted small mb-4">
          Oleh <strong>{{ \App\Helpers\AuthorDisplayHelper::displayAuthorPublic($kesaksian) }}</strong>
        </p>
            @if($kesaksian->anonim === 'yes')
              <span class="badge bg-secondary ms-2" title="Kesaksian ini dipublikasikan secara anonim">
                <i class="bi bi-lock-fill"></i> Anonim
              </span>
            @endif
          </div>
      </div>

      <div class="info-item">
        <div class="info-label">Kategori</div>
        <div class="info-value">
          @if($kesaksian->kategoriKesaksian)
            <span class="badge-category">{{ $kesaksian->kategoriKesaksian->nama_kategori }}</span>
          @else
            <span class="text-muted-show">-</span>
          @endif
        </div>
      </div>

      <div class="info-item">
        <div class="info-label">
          <i class="bi bi-calendar3"></i> Tanggal Kesaksian
        </div>
        <div class="info-value">{{ $kesaksian->created_at?->translatedFormat('d M Y') ?? '-' }}</div>
      </div>

      <div class="info-item">
        <div class="info-label">Jenis Penulisan</div>
        <div class="info-value">
          <span class="badge-type">{{ ucfirst($kesaksian->tipe_penulisan ?? '-') }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================= CARD B: STATISTIK & STATUS ================= -->
<div class="stats-card-show mb-4">
  <div class="card-header-show">
    <i class="bi bi-bar-chart"></i>
    <span>Statistik & Status</span>
  </div>
  <div class="card-body-show">
    <div class="stats-grid">
      <div class="stat-pill">
        <i class="bi bi-heart-fill"></i>
        <span>{{ $kesaksian->likes()->count() }} Suka</span>
      </div>

      <div class="stat-pill">
        <i class="bi bi-flag-fill"></i>
        <span>{{ $totalReports }} Dilaporkan</span>
      </div>

      <div class="stat-pill">
        <span class="badge-status-show
          @php
            $statusName = optional($kesaksian->statusKesaksian)->nama_status;
            if($statusName === 'Dipublikasikan') echo 'badge-status-publish-show';
            elseif($statusName === 'Dilaporkan') echo 'badge-status-report-show';
            elseif($statusName === 'Dihapus') echo 'badge-status-deleted-show';
            else echo 'badge-status-pending-show';
          @endphp">
          {{ optional($kesaksian->statusKesaksian)->nama_status ?? 'Belum Diproses' }}
        </span>
      </div>
    </div>
  </div>
</div>

<!-- ================= CARD C: ISI KESAKSIAN ================= -->
<div class="content-card-show mb-4">
  <div class="card-header-show">
    <i class="bi bi-file-earmark-text"></i>
    <span>Isi Kesaksian</span>
  </div>
  <div class="card-body-show">
    @if($kesaksian->tipe_penulisan === 'panduan' && $kesaksian->panduan)
      
      {{-- Tipe Panduan: 3 sections --}}
      @if($kesaksian->panduan->kondisi_sebelum)
        <div class="content-section">
          <div class="section-title">📍 Kondisi Sebelum</div>
          <div class="section-text">{{ $kesaksian->panduan->kondisi_sebelum }}</div>
        </div>
      @endif

      @if($kesaksian->panduan->perjumpaan)
        <div class="content-section">
          <div class="section-title">⛪ Perjumpaan dengan Tuhan</div>
          <div class="section-text">{{ $kesaksian->panduan->perjumpaan }}</div>
        </div>
      @endif

      @if($kesaksian->panduan->kehidupan_sesudah)
        <div class="content-section">
          <div class="section-title">✨ Kehidupan Sesudah</div>
          <div class="section-text">{{ $kesaksian->panduan->kehidupan_sesudah }}</div>
        </div>
      @endif

    @else
      
      {{-- Tipe Bebas --}}
      <div class="section-text">
        {{ $kesaksian->panduan->kehidupan_sesudah ?? $kesaksian->isi_kesaksian }}
      </div>

    @endif
  </div>
</div>

<!-- ================= CARD D: LAPORAN JEMAAT ================= -->
@if($totalReports > 0)
  <div class="report-card-show mb-4">
    <div class="card-header-show alert-header">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <span>Laporan dari Jemaat ({{ $totalReports }})</span>
    </div>
    <div class="card-body-show">
      @php $laporanList = $kesaksian->reviews()->whereNotNull('laporan')->with('user')->get(); @endphp
      
      @foreach($laporanList as $laporan)
        <div class="report-item @if(!$loop->first) report-item-border @endif">
          <div class="report-content">{{ $laporan->laporan }}</div>
          <div class="report-meta">Pelapor #{{ $loop->iteration }}</div>
        </div>
      @endforeach
    </div>
  </div>
@endif

<!-- ================= CARD E: AKSI MODERASI ================= -->
<div class="action-card-show">
  <div class="card-header-show">
    <i class="bi bi-shield-check"></i>
    <span>Aksi Moderasi</span>
  </div>
  <div class="card-body-show">
    @if($kesaksian->statusKesaksian && $kesaksian->statusKesaksian->nama_status === 'Dihapus')
      
      <!-- Jika sudah dihapus, tampilkan tombol Pulihkan -->
      <form action="{{ route('admin.kesaksian.moderate', $kesaksian->id_kesaksian) }}" method="POST">
        @csrf
        <input type="hidden" name="action" value="pertahankan">
        <button type="submit" class="btn-action-show btn-action-restore">
          <i class="bi bi-arrow-counterclockwise"></i>
          Pulihkan Kesaksian
        </button>
      </form>

    @else

      <!-- Tombol Pertahankan & Hapus -->
      <form id="moderasi-form" action="{{ route('admin.kesaksian.moderate', $kesaksian->id_kesaksian) }}" method="POST">
        @csrf
        <input type="hidden" name="action" id="action-field" value="">
        <input type="hidden" name="reason" id="reason-field" value="">
        <div class="action-buttons">
          <button type="button" class="btn-action-show btn-action-keep" data-action="pertahankan">
            <i class="bi bi-check-circle"></i>
            Pertahankan
          </button>
          
          <button type="button" class="btn-action-show btn-action-delete" data-action="delete">
            <i class="bi bi-trash"></i>
            Hapus
          </button>
        </div>
        
        <div class="info-moderasi mt-3">
          <i class="bi bi-info-circle-fill me-2"></i>
          <span>Admin dapat melakukan moderasi manual kapan pun, tanpa menunggu jumlah laporan mencapai batas tertentu.</span>
        </div>
      </form>

    @endif
  </div>
</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('moderasi-form');
    if (!form) return;

    const actionField = document.getElementById('action-field');
    const reasonField = document.getElementById('reason-field');

    form.querySelectorAll('button[data-action]').forEach(btn => {
      btn.addEventListener('click', async () => {
        const action = btn.dataset.action;
        if (action === 'delete') {
          const result = await Swal.fire({
            title: 'Hapus kesaksian?',
            input: 'textarea',
            inputLabel: 'Alasan penghapusan',
            inputPlaceholder: 'Minimal 5 karakter',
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

          if (!result.isConfirmed) return;

          actionField.value = 'delete';
          reasonField.value = result.value;
          form.submit();
          return;
        }

        // Pertahankan flow
        actionField.value = 'pertahankan';
        reasonField.value = '';
        form.submit();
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
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-400: #9ca3af;
  --gray-500: #6b7280;
  --gray-600: #4b5563;
  --gray-700: #374151;
  --gray-800: #1f2937;
}

/* ========== HEADER (MATCHING KHOTBAH) ========== */
.detail-header-card {
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  padding: 0.85rem 1rem;
  border: 1px solid var(--gray-200);
}

.detail-header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex: 1;
}

.header-icon-detail {
  width: 40px;
  height: 40px;
  background: var(--teal-gradient);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.2rem;
  flex-shrink: 0;
  box-shadow: 0 2px 6px rgba(45, 107, 99, 0.15);
}

.header-text-detail {
  flex: 1;
}

.header-title-detail {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.2rem 0;
  line-height: 1.3;
}

.header-subtitle-detail {
  font-size: 0.8rem;
  color: var(--gray-500);
  margin: 0;
}

.btn-back {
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

.btn-back:hover {
  background: var(--gray-200);
  color: var(--gray-800);
  transform: translateY(-1px);
}

.header-actions-desktop {
  flex-shrink: 0;
}

.header-actions-mobile {
  display: none;
  margin-top: 1rem;
}

.btn-back.mobile-full {
  width: 100%;
  justify-content: center;
}

/* ========== CARD STRUCTURE ========== */
.info-card-show,
.stats-card-show,
.content-card-show,
.report-card-show,
.action-card-show {
  background: white;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
  border: 1px solid var(--gray-200);
  overflow: hidden;
}

.card-header-show {
  background: linear-gradient(135deg, #2d6b63, #3d8b7d);
  padding: 0.65rem 1rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: white;
  font-weight: 600;
  font-size: 0.85rem;
}

.card-header-show i {
  font-size: 1rem;
  flex-shrink: 0;
}

.report-card-show .card-header-show.alert-header {
  background: linear-gradient(135deg, #f59e0b, #d97706);
}

.card-body-show {
  padding: 1rem;
}

/* ========== INFO GRID ========== */
.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.info-label {
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--gray-600);
  text-transform: uppercase;
  letter-spacing: 0.03em;
  display: flex;
  align-items: center;
  gap: 0.3rem;
}

.info-value {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--gray-800);
}

.text-muted-show {
  color: var(--gray-500);
}

.badge-category,
.badge-type {
  display: inline-flex;
  align-items: center;
  padding: 0.35rem 0.75rem;
  background: var(--teal-light);
  color: var(--teal-primary);
  border-radius: 999px;
  font-size: 0.8rem;
  font-weight: 600;
  border: 1px solid rgba(45, 107, 99, 0.2);
}

/* ========== STATS GRID ========== */
.stats-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 0.6rem;
}

.stat-pill {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.4rem 0.85rem;
  background: var(--gray-100);
  border: 1px solid var(--gray-200);
  border-radius: 999px;
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--gray-700);
  white-space: nowrap;
}

.stat-pill i {
  font-size: 0.9rem;
}

.badge-status-show {
  display: inline-flex;
  align-items: center;
  padding: 0.35rem 0.7rem;
  border-radius: 999px;
  font-size: 0.72rem;
  font-weight: 600;
  white-space: nowrap;
}

.badge-status-publish-show {
  background: linear-gradient(135deg, #d1fae5, #a7f3d0);
  color: #065f46;
  border: 1px solid #6ee7b7;
}

.badge-status-report-show {
  background: linear-gradient(135deg, #fef3c7, #fde68a);
  color: #92400e;
  border: 1px solid #fcd34d;
}

.badge-status-deleted-show {
  background: linear-gradient(135deg, #fee2e2, #fecaca);
  color: #991b1b;
  border: 1px solid #fca5a5;
}

.badge-status-pending-show {
  background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
  color: #3730a3;
  border: 1px solid #a5b4fc;
}

/* ========== CONTENT SECTIONS ========== */
.content-section {
  margin-bottom: 1.2rem;
}

.content-section:last-child {
  margin-bottom: 0;
}

.section-title {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--gray-800);
  margin-bottom: 0.5rem;
}

.section-text {
  font-size: 0.875rem;
  line-height: 1.55;
  color: var(--gray-700);
  white-space: pre-line;
}

/* ========== REPORT ITEMS ========== */
.report-item {
  padding: 0.85rem 0;
}

.report-item-border {
  border-top: 1px solid var(--gray-200);
}

.report-content {
  font-size: 0.85rem;
  line-height: 1.55;
  color: var(--gray-800);
  margin-bottom: 0.4rem;
  white-space: pre-line;
}

.report-meta {
  font-size: 0.72rem;
  color: var(--gray-500);
  font-style: italic;
}

/* ========== ACTION BUTTONS ========== */
.action-buttons {
  display: flex;
  gap: 0.65rem;
  flex-wrap: wrap;
}

.btn-action-show {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.55rem 1.1rem;
  border-radius: 8px;
  border: none;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
}

.btn-action-keep {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
}

.btn-action-keep:hover:not(:disabled) {
  background: linear-gradient(135deg, #059669, #047857);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-action-delete {
  background: linear-gradient(135deg, #ef4444, #dc2626);
  color: white;
}

.btn-action-delete:hover:not(:disabled) {
  background: linear-gradient(135deg, #dc2626, #b91c1c);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.btn-action-restore {
  background: linear-gradient(135deg, #2d6b63, #3d8b7d);
  color: white;
  width: 100%;
  justify-content: center;
}

.btn-action-restore:hover {
  background: linear-gradient(135deg, #255a53, #2d6b63);
  transform: translateY(-1px);
  /* Info Moderasi */
  .info-moderasi {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 12px 16px;
    background: rgba(59, 130, 246, 0.08);
    border-left: 3px solid #3B82F6;
    border-radius: 8px;
    color: #1E40AF;
    font-size: 13px;
    line-height: 1.5;
  }
  
  .info-moderasi i {
    color: #3B82F6;
    font-size: 14px;
    margin-top: 2px;
    flex-shrink: 0;
  }

  box-shadow: 0 4px 12px rgba(45, 107, 99, 0.3);
}

.btn-action-show:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* ========== RESPONSIVE TABLET ========== */
@media (max-width: 768px) {
  .detail-header-content {
    flex-direction: column;
    align-items: flex-start;
  }

  .header-actions-desktop {
    display: none;
  }

  .header-actions-mobile {
    display: block;
  }

  .header-icon-detail {
    width: 38px;
    height: 38px;
    font-size: 1.15rem;
  }

  .header-title-detail {
    font-size: 1.05rem;
  }

  .info-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .action-buttons {
    flex-direction: column;
  }

  .btn-action-show {
    width: 100%;
    justify-content: center;
  }

  .card-body-show {
    padding: 0.85rem;
  }
}

@media (max-width: 576px) {
  .detail-header-card {
    padding: 0.75rem 0.85rem;
  }

  .header-icon-detail {
    width: 36px;
    height: 36px;
    font-size: 1.1rem;
  }

  .header-title-detail {
    font-size: 0.95rem;
  }

  .header-subtitle-detail {
    font-size: 0.75rem;
  }

  .card-header-show {
    padding: 0.6rem 0.85rem;
    font-size: 0.8rem;
  }

  .card-body-show {
    padding: 0.75rem;
  }

  .section-text {
    font-size: 0.82rem;
  }

  .btn-action-show {
    padding: 0.5rem 1rem;
    font-size: 0.82rem;
  }
}
</style>
@endpush

@endsection