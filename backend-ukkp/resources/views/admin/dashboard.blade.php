@extends('layouts.admin')

@section('title', 'Dashboard Admin - UKKP')

@section('content')

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3 mb-1">Dashboard</h1>
    <p class="text-muted mb-0">Selamat datang kembali, {{ auth()->user()->nama }}</p>
  </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
  <div class="col-md-4 col-12">
    <div class="card border-primary h-100">
      <div class="card-body text-center py-3">
        <h6 class="text-muted mb-1">Menunggu Validasi</h6>
        <h2 class="fw-bold mb-1">{{ $menungguGembala ?? 0 }}</h2>
        <small class="text-muted">Khotbah menunggu gembala</small>
      </div>
    </div>
  </div>

  <div class="col-md-4 col-12">
    <div class="card border-warning h-100">
      <div class="card-body text-center py-3">
        <h6 class="text-muted mb-1">Perlu Revisi</h6>
        <h2 class="fw-bold mb-1">{{ $perluRevisi ?? 0 }}</h2>
        <small class="text-muted">Khotbah perlu diperbaiki</small>
      </div>
    </div>
  </div>

  <div class="col-md-4 col-12">
    <div class="card border-success h-100">
      <div class="card-body text-center py-3">
        <h6 class="text-muted mb-1">Kesaksian Baru</h6>
        <h2 class="fw-bold mb-1">{{ $kesaksianBaru ?? 0 }}</h2>
        <small class="text-muted">Menunggu moderasi</small>
      </div>
    </div>
  </div>

</div>


<!-- Quick Actions -->
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">Aksi Cepat</h5>
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-3 col-6">
        <a href="{{ route('admin.khotbah.index') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow border-0 shadow-sm">
            <div class="card-body">
              <div class="fs-1 mb-2">📖</div>
              <h6 class="card-title">Kelola Khotbah</h6>
              <p class="card-text small text-muted d-none d-md-block">Lihat & validasi khotbah</p>
            </div>
          </div>
        </a>
      </div>
      
      <div class="col-md-3 col-6">
        <a href="{{ route('admin.khotbah.create') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow border-0 shadow-sm">
            <div class="card-body">
              <div class="fs-1 mb-2">➕</div>
              <h6 class="card-title">Unggah Khotbah</h6>
              <p class="card-text small text-muted d-none d-md-block">Tambah khotbah baru</p>
            </div>
          </div>
        </a>
      </div>
      
      <div class="col-md-3 col-6">
        <a href="{{ route('admin.kesaksian.index') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow border-0 shadow-sm">
            <div class="card-body">
              <div class="fs-1 mb-2">💭</div>
              <h6 class="card-title">Kelola Kesaksian</h6>
              <p class="card-text small text-muted d-none d-md-block">Moderasi kesaksian jemaat</p>
            </div>
          </div>
        </a>
      </div>
      
      <div class="col-md-3 col-6">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow border-0 shadow-sm">
            <div class="card-body">
              <div class="fs-1 mb-2">👥</div>
              <h6 class="card-title">Kelola Pengguna</h6>
              <p class="card-text small text-muted d-none d-md-block">Manajemen user & role</p>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Khotbah Menunggu Validasi Gembala -->
@if(isset($pendingKhotbah) && $pendingKhotbah->count() > 0)

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Khotbah Menunggu Validasi Gembala</h5>
    <a href="{{ route('admin.khotbah.index') }}"
       class="btn btn-sm btn-outline-primary d-none d-lg-inline-block">
      Lihat Semua
    </a>
  </div>

  <!-- Desktop Table -->
  <div class="card-body p-0 d-none d-lg-block">
    <div class="table-responsive">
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
  </div>

  <!-- Mobile Cards -->
  <div class="card-body p-3 d-lg-none">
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
</div>

@endif

@push('styles')
<style>
  /* Desktop table polish */
  .table-modern thead th {
    font-weight: 700;
    color: #334155;
    background: #f8fafc;
    border-bottom: 1px solid #e5e7eb;
    padding: 12px 14px;
  }

  .table-modern tbody td {
    padding: 12px 14px;
    border-top: 1px solid #eef2f7;
  }

  .table-modern tbody tr:hover {
    background: #f8fafc;
  }

  .table-modern a {
    color: #0f172a;
    font-weight: 600;
  }

  .table-modern a:hover {
    color: #1d4ed8;
  }

  .table-modern .text-muted {
    color: #6b7280 !important;
  }
</style>
@endpush

<!-- Riwayat Validasi Gembala Terbaru -->
@if(isset($riwayatValidasi) && $riwayatValidasi->count() > 0)
<div class="section">
  <div class="card mb-4">
    <div class="card-header section-header">
      <h5 class="section-title">Riwayat Validasi Gembala Terbaru</h5>
    </div>

    <!-- Desktop Table -->
    <div class="card-body p-0 d-none d-lg-block">
      <div class="table-responsive">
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
    </div>

    <!-- Mobile Cards -->
    <div class="card-body p-3 d-lg-none">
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
  </div>
</div>
@endif

<!-- Aktivitas Terbaru -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Aktivitas Terbaru</h5>
    <a href="#" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    @if(isset($aktivitasTerbaru) && $aktivitasTerbaru->count() > 0)
      <ul class="list-group list-group-flush">
        @foreach($aktivitasTerbaru as $aktivitas)
        <li class="list-group-item">
          <div class="d-flex justify-content-between align-items-start">
            <div class="flex-grow-1">
              <div class="d-flex align-items-center mb-1">
                <span class="me-2">
                  @if($aktivitas->tipe == 'validasi_khotbah')
                    ✅
                  @elseif($aktivitas->tipe == 'revisi_khotbah')
                    ⚠️
                  @elseif($aktivitas->tipe == 'unggah_khotbah')
                    📝
                  @elseif($aktivitas->tipe == 'kesaksian_baru')
                    💬
                  @elseif($aktivitas->tipe == 'user_baru')
                    👤
                  @else
                    📌
                  @endif
                </span>
                <div>
                  <strong>{{ $aktivitas->user_nama ?? 'Sistem' }}</strong>
                  <span class="text-muted">{{ $aktivitas->deskripsi }}</span>
                  @if(isset($aktivitas->khotbah_judul))
                    <a href="{{ route('admin.khotbah.show', $aktivitas->khotbah_id) }}" class="text-decoration-none">
                      "{{ Str::limit($aktivitas->khotbah_judul, 40) }}"
                    </a>
                  @endif
                </div>
              </div>
              @if(isset($aktivitas->catatan) && $aktivitas->catatan)
                <small class="text-muted d-block ms-4">{{ Str::limit($aktivitas->catatan, 80) }}</small>
              @endif
            </div>
            <small class="text-muted text-nowrap ms-3">
              {{ \Carbon\Carbon::parse($aktivitas->created_at)->locale('id')->diffForHumans() }}
            </small>
          </div>
        </li>
        @endforeach
      </ul>
    @else
      <div class="text-center py-5">
        <div class="display-1 mb-3">📊</div>
        <h5>Belum ada aktivitas terbaru</h5>
        <p class="text-muted">Aktivitas sistem akan muncul di sini</p>
      </div>
    @endif
  </div>
</div>

@endsection
