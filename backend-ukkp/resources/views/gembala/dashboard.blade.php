@extends('layouts.jemaat')
@section('title','Dashboard Gembala')
@section('content')
<div class="container py-4">
  <!-- Header dengan Logout -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold text-center flex-grow-1">Dashboard Gembala</h2>
    </div>
    <form action="{{ route('logout') }}" method="POST" class="mb-0">
      @csrf
      <button type="submit" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Logout
      </button>
    </form>
  </div>

  <!-- Alert Messages -->
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <!-- Stats Cards -->
  <div class="row g-3 mb-4">
    <div class="col-md-4 col-12">
      <div class="card soft-card h-100 metric-card metric-total">
        <div class="card-body text-center">
          <p class="status-label">Total Khotbah</p>
          <div class="metric-value">{{ $myKhotbah ?? 0 }}</div>
          <p class="metric-desc">Semua khotbah dalam sistem</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-12">
      <div class="card soft-card h-100 metric-card metric-validasi">
        <div class="card-body text-center">
          <p class="status-label">Menunggu Validasi</p>
          <div class="metric-value">{{ $menungguValidasi ?? 0 }}</div>
          <p class="metric-desc">Perlu ditinjau oleh gembala</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-12">
      <div class="card soft-card h-100 metric-card metric-publish">
        <div class="card-body text-center">
          <p class="status-label">Dipublikasikan</p>
          <div class="metric-value">{{ $published ?? 0 }}</div>
          <p class="metric-desc">Sudah dapat dibaca jemaat</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Khotbah Menunggu Validasi -->
  <div class="card soft-card mb-4">
    <div class="card-header soft-header section-title-header">
      <h5 class="mb-0">Khotbah Menunggu Validasi</h5>
    </div>

    <div class="card-body p-0">
      @if(isset($pendingKhotbah) && $pendingKhotbah->count() > 0)
        <!-- Desktop Table -->
        <div class="table-responsive d-none d-lg-block">
          <table class="table table-sm align-middle mb-0 table-modern">
            <thead class="table-light">
              <tr>
                <th>Judul Khotbah</th>
                <th class="text-center">Pengkhotbah</th>
                <th class="text-center">Tanggal</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pendingKhotbah as $k)
                <tr>
                  <td>
                    <a href="{{ route('gembala.khotbah.show', $k->id_khotbah) }}" class="text-decoration-none">
                      {{ Str::limit($k->judul, 60) }}
                    </a>
                  </td>
                  <td class="text-center">
                    <small class="text-muted">{{ $k->nama_pengkhotbah_display }}</small>
                  </td>
                  <td class="text-center">
                    <small class="text-muted">{{ optional($k->tanggal_khotbah)->format('d M Y') }}</small>
                  </td>
                  <td class="text-center">
                    <a href="{{ route('gembala.khotbah.show', $k->id_khotbah) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-eye"></i> Lihat
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Mobile Cards -->
        <div class="p-3 d-lg-none">
          @foreach($pendingKhotbah as $k)
            <div class="card shadow-sm mb-2">
              <div class="card-body p-3">
                <a href="{{ route('gembala.khotbah.show', $k->id_khotbah) }}" class="text-decoration-none text-dark">
                  <h6 class="fw-bold mb-2">{{ Str::limit($k->judul, 70) }}</h6>
                </a>
                <div class="mb-2 text-muted small">{{ $k->nama_pengkhotbah_display }} • {{ optional($k->tanggal_khotbah)->format('d M Y') }}</div>
                <a href="{{ route('gembala.khotbah.show', $k->id_khotbah) }}" class="btn btn-sm btn-primary">
                  <i class="bi bi-eye"></i> Lihat
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <!-- Empty State -->
        <div class="text-center py-5 text-muted empty-soft">
          <div class="empty-icon mb-3">✔️</div>
          <h6 class="fw-bold mb-2">Tidak ada yang perlu divalidasi</h6>
          <p class="mb-0 small">Semua khotbah telah divalidasi</p>
        </div>
      @endif
    </div>
  </div>

  <!-- Riwayat Validasi Terbaru -->
  <div class="card soft-card">
    <div class="card-header soft-header section-title-header">
      <h5 class="mb-0">Riwayat Validasi Terbaru</h5>
    </div>

    <div class="card-body p-0">
      @if(isset($riwayatValidasi) && $riwayatValidasi->count() > 0)
        <!-- Desktop Table -->
        <div class="table-responsive d-none d-lg-block">
          <table class="table table-sm align-middle mb-0 table-modern">
            <thead class="table-light">
              <tr>
                <th>Khotbah</th>
                <th class="text-center">Tanggal</th>
                <th class="text-center">Waktu</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($riwayatValidasi as $rv)
                <tr>
                  <td>
                    <a href="#" class="text-decoration-none">
                      {{ Str::limit(optional($rv->khotbah)->judul ?? '—', 50) }}
                    </a>
                  </td>
                  <td class="text-center"><small class="text-muted">{{ optional($rv->tanggal_validasi)->format('d M Y') }}</small></td>
                  <td class="text-center"><small class="text-muted">{{ optional($rv->tanggal_validasi)->format('H:i') }}</small></td>
                  <td><small class="text-muted">{{ $rv->catatan ? Str::limit($rv->catatan, 70) : '-' }}</small></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Mobile Cards -->
        <div class="p-3 d-lg-none">
          @foreach($riwayatValidasi as $rv)
            <div class="card shadow-sm mb-2" style="background:#f8f9fa;">
              <div class="card-body p-3">
                <h6 class="fw-bold mb-2">{{ Str::limit(optional($rv->khotbah)->judul ?? '—', 70) }}</h6>
                <div class="mb-2 text-muted small">📅 {{ optional($rv->tanggal_validasi)->format('d M Y, H:i') }}</div>
                @if($rv->catatan)
                  <div class="border-top pt-2 mt-2 text-muted small">💬 {{ Str::limit($rv->catatan, 100) }}</div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @else
        <!-- Empty State -->
        <div class="text-center py-5 text-muted empty-soft">
          <div class="empty-icon mb-3">📝</div>
          <h6 class="fw-bold mb-2">Belum ada riwayat validasi</h6>
          <p class="mb-0 small">Riwayat validasi Anda akan ditampilkan di sini</p>
        </div>
      @endif
    </div>
  </div>

@push('styles')
<style>
  .soft-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    background: #fff;
    overflow: hidden;
  }

  .soft-card .card-body {
    padding: 16px;
  }

  .soft-card h5,
  .soft-card h6 { 
    color: #134e4a; 
  }

  .metric-card {
    border-top: 4px solid transparent;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    border-radius: 18px;
    min-height: 140px;
  }

  .metric-card .card-body {
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    flex-direction: column;
  }

  .metric-total { border-top-color: #14b8a6; }
  .metric-validasi { border-top-color: #2f7f6f; }
  .metric-publish { border-top-color: #10b981; }

  .status-label {
    font-size: 0.8rem;
    letter-spacing: 0.08em;
    margin-bottom: 6px;
    text-transform: uppercase;
    font-weight: 600;
    color: #4b5563;
  }

  .metric-value {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 6px;
    color: #0f172a;
    line-height: 1.2;
  }

  .metric-desc {
    font-size: 0.8rem;
    color: #6b7280;
    margin-bottom: 0;
  }

  .soft-header {
    background: #f0f9f7;
    border-bottom: 1px solid #cfe6e0;
    color: #134e4a;
    padding: 14px 16px;
  }

  .section-title-header {
    background: #e8f4f1 !important;
    border-bottom: 2px solid #2f7f6f !important;
  }

  .section-title-header h5 {
    color: #134e4a;
    font-weight: 700;
    letter-spacing: 0.5px;
  }

  .table-modern thead th {
    background: #f0f9f7;
    color: #134e4a;
    border-bottom: 1px solid #cfe6e0;
    font-weight: 700;
    padding: 12px 14px;
  }

  .table-modern tbody td {
    padding: 12px 14px;
    border-top: 1px solid #e5f2ef;
  }

  .table-modern tbody tr:hover {
    background: #f9fdfc;
  }

  .table-modern a {
    color: #134e4a;
    font-weight: 600;
  }

  .table-modern a:hover {
    color: #2f7f6f;
  }

  .table-modern .text-muted {
    color: #6b7280 !important;
  }

  .empty-soft {
    opacity: 0.85;
  }

  .empty-soft .empty-icon {
    opacity: 0.4;
    font-size: 2.4rem;
  }

  .empty-soft p,
  .empty-soft h6 {
    color: #4b5563;
  }

  .custom-alert {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.05) 0%, rgba(15, 23, 42, 0.02) 100%);
    border: 1px solid #cfe6e0;
    border-radius: 12px;
    color: #134e4a;
  }

  .custom-alert.alert-success {
    color: #134e4a;
  }

  .custom-alert.alert-danger {
    color: #7f1d1d;
  }

  .custom-alert strong {
    color: #0f172a;
  }

  /* Hide Sidebar for Gembala Dashboard */
  .sidebar-wrapper {
    display: none !important;
  }

  .main-content {
    margin-left: 0 !important;
  }

  /* Custom Button Styling */
  .btn-outline-primary {
    color: #2f7f6f;
    border-color: #2f7f6f;
  }

  .btn-outline-primary:hover {
    color: #fff;
    background-color: #2f7f6f;
    border-color: #2f7f6f;
  }

  .btn-outline-primary:focus,
  .btn-outline-primary:active {
    color: #fff;
    background-color: #134e4a;
    border-color: #134e4a;
  }

  .btn-primary {
    background-color: #2f7f6f;
    border-color: #2f7f6f;
  }

  .btn-primary:hover {
    background-color: #134e4a;
    border-color: #134e4a;
  }
</style>
@endpush

@endsection
