@extends('layouts.admin')

@section('title', 'Dashboard Admin - UKKP')

@section('content')

<!-- Page Header -->
<div class="card soft-hero-card mb-4">
  <div class="card-body d-flex flex-column flex-md-row align-items-md-center gap-3">
    <div class="hero-icon">🧭</div>
    <div>
      <h1 class="h4 fw-bold mb-1 hero-title">Dashboard Admin</h1>
      <p class="mb-0 hero-subtitle">Selamat datang kembali, {{ auth()->user()->nama }}</p>
    </div>
  </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
  <div class="col-md-4 col-12">
    <div class="card soft-card h-100 metric-card metric-validasi">
      <div class="card-body text-center">
        <p class="status-label">Menunggu Validasi</p>
        <div class="metric-value">{{ $menungguGembala ?? 0 }}</div>
        <p class="metric-desc">Khotbah menunggu gembala</p>
      </div>
    </div>
  </div>

  <div class="col-md-4 col-12">
    <div class="card soft-card h-100 metric-card metric-revisi">
      <div class="card-body text-center">
        <p class="status-label">Perlu Revisi</p>
        <div class="metric-value">{{ $perluRevisi ?? 0 }}</div>
        <p class="metric-desc">Khotbah perlu diperbaiki</p>
      </div>
    </div>
  </div>

  <div class="col-md-4 col-12">
    <div class="card soft-card h-100 metric-card metric-kesaksian">
      <div class="card-body text-center">
        <p class="status-label">Kesaksian Dilaporkan</p>
        <div class="metric-value">{{ $kesaksianBaru ?? 0 }}</div>
        <p class="metric-desc">Perlu moderasi (Takedown)</p>
      </div>
    </div>
  </div>

</div>


<!-- Quick Actions -->
<div class="card soft-card mb-4">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-3 col-6">
        <a href="{{ route('admin.khotbah.index') }}" class="text-decoration-none">
          <div class="card quick-link text-center h-100">
            <div class="card-body">
              <div class="fs-1 mb-2">📖</div>
              <h6 class="card-title mb-1">Kelola Khotbah</h6>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-6">
        <a href="{{ route('admin.khotbah.create') }}" class="text-decoration-none">
          <div class="card quick-link text-center h-100">
            <div class="card-body">
              <div class="fs-1 mb-2">➕</div>
              <h6 class="card-title mb-1">Unggah Khotbah</h6>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-6">
        <a href="{{ route('admin.kesaksian.index') }}" class="text-decoration-none">
          <div class="card quick-link text-center h-100">
            <div class="card-body">
              <div class="fs-1 mb-2">💭</div>
              <h6 class="card-title mb-1">Kelola Kesaksian</h6>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-3 col-6">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
          <div class="card quick-link text-center h-100">
            <div class="card-body">
              <div class="fs-1 mb-2">👥</div>
              <h6 class="card-title mb-1">Kelola Pengguna</h6>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Kesaksian Dilaporkan (Perlu Moderasi) -->
<div class="card soft-card mb-4">
  <div class="card-header soft-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Kesaksian Dilaporkan (Perlu Moderasi)</h5>
  </div>

  <div class="card-body p-0">
    @if(isset($reportedKesaksian) && $reportedKesaksian->count() > 0)
      <!-- Desktop Table -->
      <div class="table-responsive d-none d-lg-block">
        <table class="table table-sm align-middle mb-0 table-modern">
          <thead class="table-light">
            <tr>
              <th>Judul Kesaksian</th>
              <th class="text-center">Penulis</th>
              <th class="text-center">Tanggal Dibuat</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($reportedKesaksian as $kesaksian)
              <tr>
                <td>
                  <a href="{{ route('admin.kesaksian.show', $kesaksian->id_kesaksian) }}"
                     class="text-decoration-none">
                    {{ Str::limit($kesaksian->judul, 60) }}
                  </a>
                </td>

                <td class="text-center">
                  <small class="text-muted">{{ $kesaksian->user->nama ?? 'Anonim' }}</small>
                </td>

                <td class="text-center">
                  <small class="text-muted">{{ $kesaksian->created_at?->format('d M Y') ?? '-' }}</small>
                </td>

                <td class="text-center">
                  <a href="{{ route('admin.kesaksian.show', $kesaksian->id_kesaksian) }}" 
                     class="btn btn-sm btn-outline-primary">
                    Tinjau
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="p-3 d-lg-none">
        @foreach($reportedKesaksian as $kesaksian)
          <div class="card shadow-sm mb-2">
            <div class="card-body p-3">
              <a href="{{ route('admin.kesaksian.show', $kesaksian->id_kesaksian) }}" class="text-decoration-none text-dark">
                <h6 class="fw-bold mb-2">{{ Str::limit($kesaksian->judul, 70) }}</h6>
              </a>
              <div class="mb-2 text-muted small">{{ $kesaksian->user->nama ?? 'Anonim' }} • {{ $kesaksian->created_at?->format('d M Y') ?? '-' }}</div>
              <a href="{{ route('admin.kesaksian.show', $kesaksian->id_kesaksian) }}" 
                 class="btn btn-sm btn-outline-primary">
                Tinjau Laporan
              </a>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <!-- Empty State -->
      <div class="text-center py-5 text-muted empty-soft">
        <div class="empty-icon mb-3">✅</div>
        <h6 class="fw-bold mb-2">Tidak ada kesaksian yang dilaporkan</h6>
        <p class="mb-0 small">Kesaksian yang dilaporkan user akan muncul di sini</p>
      </div>
    @endif
  </div>
</div>

<!-- Khotbah Menunggu Validasi Gembala -->
<div class="card soft-card mb-4">
  <div class="card-header soft-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Khotbah Menunggu Validasi Gembala</h5>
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
              <th class="text-center">Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pendingKhotbah as $khotbah)
              @php $statusDisplay = $khotbah->getStatusDisplay(); @endphp
              <tr>
                <td>
                  <a href="{{ route('admin.khotbah.show', $khotbah) }}"
                     class="text-decoration-none">
                    {{ Str::limit($khotbah->judul, 60) }}
                  </a>
                </td>

                <td class="text-center">
                  <small class="text-muted">{{ $khotbah->nama_pengkhotbah }}</small>
                </td>

                <td class="text-center">
                  <small class="text-muted">{{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->format('d M Y') }}</small>
                </td>

                <td class="text-center">
                  <span class="badge" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }}; border: none;">
                    {{ $statusDisplay['label'] }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="p-3 d-lg-none">
        @foreach($pendingKhotbah as $khotbah)
          @php $statusDisplay = $khotbah->getStatusDisplay(); @endphp
          <div class="card shadow-sm mb-2">
            <div class="card-body p-3">
              <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="text-decoration-none text-dark">
                <h6 class="fw-bold mb-2">{{ Str::limit($khotbah->judul, 70) }}</h6>
              </a>
              <div class="mb-2 text-muted small">{{ $khotbah->nama_pengkhotbah }} • {{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->format('d M Y') }}</div>
              <span class="badge" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }}; border: none;">
                {{ $statusDisplay['label'] }}
              </span>
            </div>
          </div>
        @endforeach
        <div class="text-center pt-2">
          <a href="{{ route('admin.khotbah.index') }}" class="text-decoration-none text-primary small fw-600">Lihat Semua →</a>
        </div>
      </div>
    @else
      <!-- Empty State -->
      <div class="text-center py-5 text-muted empty-soft">
        <div class="empty-icon mb-3">📖</div>
        <h6 class="fw-bold mb-2">Belum ada data tersedia</h6>
        <p class="mb-0 small">Khotbah yang diunggah admin akan muncul di sini</p>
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

  .card-accent { display: none; }

  .soft-icon {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #e7f3f0;
    color: #2f7f6f;
    font-size: 1.35rem;
  }

  .soft-card .card-body {
    padding: 16px;
  }

  .soft-card h5,
  .soft-card h6 { color: #134e4a; }

  /* Desktop table polish */
  .table-modern thead th {
    font-weight: 700;
    color: #134e4a;
    background: #f0f9f7;
    border-bottom: 1px solid #cfe6e0;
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

  .soft-hero-card {
    border: 1px solid #cfe6e0;
    border-radius: 16px;
    background: linear-gradient(135deg, #e7f3f0 0%, #f9fdfc 100%);
    box-shadow: 0 12px 32px rgba(47, 127, 111, 0.08);
  }

  .soft-hero-card .card-body {
    padding: 20px 24px;
  }

  .hero-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #e7f3f0;
    color: #2f7f6f;
    box-shadow: 0 10px 26px rgba(47, 127, 111, 0.15);
    font-size: 1.45rem;
  }

  .hero-title {
    color: #134e4a;
    font-weight: 700;
  }

  .hero-subtitle {
    color: #4b7c72;
    font-weight: 500;
  }

  .quick-link {
    background: #ffffff;
    border: 1px solid #e5f2ef;
    border-radius: 18px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    min-height: 140px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .quick-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(47, 127, 111, 0.12);
  }

  .quick-link .card-body {
    padding: 20px;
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

  .metric-validasi { border-top-color: #2f7f6f; }
  .metric-revisi { border-top-color: #f59e0b; }
  .metric-kesaksian { border-top-color: #14b8a6; }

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
  }

  .table-modern thead th {
    background: #f0f9f7;
    color: #134e4a;
    border-bottom: 1px solid #cfe6e0;
  }

  .table-modern tbody tr:hover {
    background: #f9fdfc;
  }

  .table-modern a:hover {
    color: #2f7f6f;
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
</style>
@endpush

<!-- Riwayat Validasi Gembala Terbaru -->
<div class="card soft-card mb-4">
  <div class="card-header soft-header">
    <h5 class="mb-0">Riwayat Validasi Gembala Terbaru</h5>
  </div>

  <div class="card-body p-0">
    @if(isset($riwayatValidasi) && $riwayatValidasi->count() > 0)
      <!-- Desktop Table -->
      <div class="table-responsive d-none d-lg-block">
        <table class="table table-sm align-middle mb-0 table-modern">
          <thead class="table-light">
            <tr>
              <th>Khotbah</th>
              <th class="text-center">Validator</th>
              <th class="text-center">Tanggal</th>
              <th class="text-center">Waktu</th>
              <th>Catatan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($riwayatValidasi as $validasi)
            <tr>
              <td>
                <a href="{{ route('admin.khotbah.show', $validasi->khotbah) }}"
                   class="text-decoration-none">
                  {{ Str::limit($validasi->khotbah->judul, 50) }}
                </a>
              </td>
              <td class="text-center"><small class="text-muted">{{ $validasi->user->nama ?? 'N/A' }}</small></td>
              <td class="text-center"><small class="text-muted">{{ \Carbon\Carbon::parse($validasi->tanggal_validasi)->format('d M Y') }}</small></td>
              <td class="text-center"><small class="text-muted">{{ \Carbon\Carbon::parse($validasi->tanggal_validasi)->format('H:i') }}</small></td>
              <td><small class="text-muted">{{ $validasi->catatan ? Str::limit($validasi->catatan, 70) : '-' }}</small></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="p-3 d-lg-none">
        @foreach($riwayatValidasi as $validasi)
        <div class="card shadow-sm mb-2" style="background:#f8f9fa;">
          <div class="card-body p-3">
            <a href="{{ route('admin.khotbah.show', $validasi->khotbah) }}" class="text-decoration-none text-dark">
              <h6 class="fw-bold mb-2">{{ Str::limit($validasi->khotbah->judul, 70) }}</h6>
            </a>
            <div class="mb-1 text-muted small">👤 {{ $validasi->user->nama ?? 'N/A' }}</div>
            <div class="mb-2 text-muted small">📅 {{ \Carbon\Carbon::parse($validasi->tanggal_validasi)->format('d M Y, H:i') }}</div>
            @if($validasi->catatan)
            <div class="border-top pt-2 mt-2 text-muted small">💬 {{ Str::limit($validasi->catatan, 100) }}</div>
            @endif
          </div>
        </div>
        @endforeach
      </div>
    @else
      <!-- Empty State -->
      <div class="text-center py-5 text-muted empty-soft">
        <div class="empty-icon mb-3">🕊️</div>
        <h6 class="fw-bold mb-2">Belum ada data tersedia</h6>
        <p class="mb-0 small">Riwayat validasi gembala akan ditampilkan di sini</p>
      </div>
    @endif
  </div>
</div>

@endsection
