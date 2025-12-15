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
  <div class="col-md-4">
    <div class="card border-primary">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <h6 class="text-muted mb-2">Menunggu Validasi</h6>
            <h2 class="mb-0">{{ $menungguGembala ?? 0 }}</h2>
            <small class="text-muted">Khotbah menunggu gembala</small>
          </div>
          <div class="fs-1">📋</div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card border-warning">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <h6 class="text-muted mb-2">Perlu Revisi</h6>
            <h2 class="mb-0">{{ $perluRevisi ?? 0 }}</h2>
            <small class="text-muted">Khotbah perlu diperbaiki</small>
          </div>
          <div class="fs-1">⚠️</div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card border-success">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <h6 class="text-muted mb-2">Kesaksian Baru</h6>
            <h2 class="mb-0">{{ $kesaksianBaru ?? 0 }}</h2>
            <small class="text-muted">Menunggu moderasi</small>
          </div>
          <div class="fs-1">💬</div>
        </div>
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
      <div class="col-md-3">
        <a href="{{ route('admin.khotbah.index') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow">
            <div class="card-body">
              <div class="fs-1 mb-2">📖</div>
              <h6 class="card-title">Kelola Khotbah</h6>
              <p class="card-text small text-muted">Lihat & validasi khotbah</p>
            </div>
          </div>
        </a>
      </div>
      
      <div class="col-md-3">
        <a href="{{ route('admin.khotbah.create') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow">
            <div class="card-body">
              <div class="fs-1 mb-2">➕</div>
              <h6 class="card-title">Unggah Khotbah</h6>
              <p class="card-text small text-muted">Tambah khotbah baru</p>
            </div>
          </div>
        </a>
      </div>
      
      <div class="col-md-3">
        <a href="{{ route('admin.kesaksian.index') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow">
            <div class="card-body">
              <div class="fs-1 mb-2">💭</div>
              <h6 class="card-title">Kelola Kesaksian</h6>
              <p class="card-text small text-muted">Moderasi kesaksian jemaat</p>
            </div>
          </div>
        </a>
      </div>
      
      <div class="col-md-3">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
          <div class="card text-center h-100 hover-shadow">
            <div class="card-body">
              <div class="fs-1 mb-2">👥</div>
              <h6 class="card-title">Kelola Pengguna</h6>
              <p class="card-text small text-muted">Manajemen user & role</p>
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
    <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Judul Khotbah</th>
            <th>Pengkhotbah</th>
            <th>Tanggal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pendingKhotbah as $khotbah)
          @php
              $statusDisplay = $khotbah->getStatusDisplay();
          @endphp
          <tr>
            <td>
              <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="text-decoration-none">
                {{ Str::limit($khotbah->judul, 50) }}
              </a>
            </td>
            <td>{{ $khotbah->nama_pengkhotbah }}</td>
            <td>{{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->format('d M Y') }}</td>
            <td>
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
</div>
@endif

<!-- Riwayat Validasi Gembala Terbaru -->
@if(isset($riwayatValidasi) && $riwayatValidasi->count() > 0)
<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">Riwayat Validasi Gembala Terbaru</h5>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Khotbah</th>
            <th>Validator</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($riwayatValidasi as $validasi)
          <tr>
            <td>
              <a href="{{ route('admin.khotbah.show', $validasi->khotbah) }}" class="text-decoration-none">
                {{ Str::limit($validasi->khotbah->judul, 40) }}
              </a>
            </td>
            <td>{{ $validasi->user->nama ?? 'N/A' }}</td>
            <td>{{ \Carbon\Carbon::parse($validasi->tanggal_validasi)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($validasi->tanggal_validasi)->format('H:i') }}</td>
            <td>
              @if($validasi->catatan)
                {{ Str::limit($validasi->catatan, 50) }}
              @else
                <span class="text-muted">-</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif

    <h5 class="mb-0">Aktivitas Terbaru</h5>
    <a href="#" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body">
    <div class="text-center py-5">
      <div class="display-1 mb-3">📊</div>
      <h5>Belum ada aktivitas terbaru</h5>
      <p class="text-muted">Aktivitas sistem akan muncul di sini</p>
    </div>
  </div>
</div>

@endsection
