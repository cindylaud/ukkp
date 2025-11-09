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

<!-- Activity Overview -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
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
