@extends('layouts.admin')

@section('title', 'Detail Pengguna - UKKP Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Detail Pengguna</h1>
  <div>
    <a href="{{ route('admin.users.edit', $user->id_user) }}" class="btn btn-warning me-2">Edit</a>
    @if(!$user->is_verified)
      <form action="{{ route('admin.users.verify', $user->id_user) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-success me-2">Verifikasi Pengguna</button>
      </form>
    @endif
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="row g-4">
  <!-- User Info Card -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <div class="mb-3">
          <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: 600;">
            {{ strtoupper(substr($user->nama, 0, 1)) }}
          </div>
        </div>
        <h4 class="mb-1">{{ $user->nama }}</h4>
        <p class="text-muted mb-3">{{ $user->email }}</p>
        
        @if($user->role === 'admin')
          <span class="badge bg-danger fs-6">Admin</span>
        @elseif($user->role === 'gembala')
          <span class="badge bg-primary fs-6">Gembala</span>
        @else
          <span class="badge bg-secondary fs-6">Jemaat</span>
        @endif

        <hr class="my-3">

        <div class="text-start">
          <p class="mb-2">
            <strong>Username:</strong><br>
            <span class="text-muted">{{ $user->username }}</span>
          </p>
          <p class="mb-2">
            <strong>Telepon:</strong><br>
            <span class="text-muted">{{ $user->no_telp }}</span>
          </p>
          <p class="mb-2">
            <strong>Status Verifikasi:</strong><br>
            @if($user->is_verified)
              <span class="badge bg-success">Terverifikasi</span>
              @if($user->verified_at)
                <span class="text-muted small">({{ $user->verified_at->format('d M Y H:i') }})</span>
              @endif
            @else
              <span class="badge bg-warning text-dark">Belum diverifikasi</span>
            @endif
          </p>
          <p class="mb-0">
            <strong>Bergabung:</strong><br>
            <span class="text-muted">{{ $user->tanggal_join?->format('d M Y') }}</span>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Activity & Stats -->
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="mb-0">Statistik Aktivitas</h5>
      </div>
      <div class="card-body">
        <div class="row text-center">
          <div class="col-md-4">
            <h3 class="text-primary mb-0">0</h3>
            <small class="text-muted">Khotbah Dilihat</small>
          </div>
          <div class="col-md-4">
            <h3 class="text-success mb-0">0</h3>
            <small class="text-muted">Kesaksian Dibuat</small>
          </div>
          <div class="col-md-4">
            <h3 class="text-warning mb-0">0</h3>
            <small class="text-muted">Refleksi</small>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Aktivitas Terbaru</h5>
      </div>
      <div class="card-body">
        <div class="text-center py-5">
          <div class="display-1 mb-3">📊</div>
          <h5>Belum ada aktivitas</h5>
          <p class="text-muted">Aktivitas pengguna akan muncul di sini</p>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
