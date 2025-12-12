@extends('layouts.jemaat')
@section('title','Dashboard Gembala')
@section('content')
<div class="container py-3">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row g-3">
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="text-muted mb-2">Total Khotbah</h6>
          <h2 class="mb-0">{{ $myKhotbah ?? 0 }}</h2>
          <small class="text-muted">Semua khotbah dalam sistem</small>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="text-muted mb-2">Menunggu Validasi</h6>
          <h2 class="mb-0">{{ $menungguValidasi ?? 0 }}</h2>
          <small class="text-muted">Perlu ditinjau oleh gembala</small>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="text-muted mb-2">Dipublikasikan</h6>
          <h2 class="mb-0">{{ $published ?? 0 }}</h2>
          <small class="text-muted">Sudah dapat dibaca jemaat</small>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-body d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('khotbah.index') }}" class="btn btn-primary">Lihat Khotbah</a>
        @if(Route::has('admin.khotbah.index'))
          <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-primary">Kelola Khotbah (Admin)</a>
        @endif
      </div>
      <form action="{{ route('logout') }}" method="POST" class="mb-0">
        @csrf
        <button type="submit" class="btn btn-outline-danger">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
            <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
          </svg>
          Logout
        </button>
      </form>
    </div>
  </div>

  <!-- Khotbah Menunggu Validasi -->
  <div class="card mt-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Khotbah Menunggu Validasi</h5>
      <small class="text-muted">Status: Edit Admin</small>
    </div>
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead>
          <tr>
            <th style="width:30%">Judul</th>
            <th style="width:25%">Pengkhotbah</th>
            <th style="width:20%">Tanggal</th>
            <th style="width:25%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse(($pendingKhotbah ?? []) as $k)
            <tr>
              <td><strong>{{ $k->judul }}</strong></td>
              <td class="text-muted">{{ $k->nama_pengkhotbah }}</td>
              <td class="text-muted">{{ optional($k->tanggal_khotbah)->format('d M Y') }}</td>
              <td>
                <a href="{{ route('gembala.khotbah.show', $k->id_khotbah) }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-eye"></i> Lihat Khotbah
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-muted">Tidak ada khotbah yang menunggu validasi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Riwayat Validasi Terbaru -->
  <div class="card mt-3 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Riwayat Validasi Terbaru</h5>
      <small class="text-muted">10 terakhir</small>
    </div>
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Judul Khotbah</th>
            <th>Validator</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          @forelse(($riwayatValidasi ?? []) as $rv)
            <tr>
              <td class="text-muted">{{ optional($rv->tanggal_validasi)->format('d M Y H:i') }}</td>
              <td>{{ optional($rv->khotbah)->judul ?? '—' }}</td>
              <td class="text-muted">{{ optional($rv->user)->nama ?? '—' }}</td>
              <td class="text-muted" style="max-width:280px">{{ \Illuminate\Support\Str::limit($rv->catatan, 120) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-muted">Belum ada riwayat validasi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

@endsection
