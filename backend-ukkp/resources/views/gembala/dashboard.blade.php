@extends('layouts.jemaat')
@section('title','Dashboard Gembala')
@section('content')
<div class="container py-3">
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
    <div class="card-body d-flex flex-wrap gap-2">
      <a href="{{ route('khotbah.index') }}" class="btn btn-primary">Lihat Khotbah</a>
      @if(Route::has('admin.khotbah.index'))
        <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-primary">Kelola Khotbah (Admin)</a>
      @endif
    </div>
  </div>

  <!-- Khotbah Menunggu Validasi -->
  <div class="card mt-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Khotbah Menunggu Validasi</h5>
      <small class="text-muted">Status: Menunggu Gembala</small>
    </div>
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead>
          <tr>
            <th>Judul</th>
            <th>Pengkhotbah</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse(($pendingKhotbah ?? []) as $k)
            <tr>
              <td>{{ $k->judul }}</td>
              <td class="text-muted">{{ $k->nama_pengkhotbah }}</td>
              <td class="text-muted">{{ optional($k->tanggal_khotbah)->format('d M Y') }}</td>
              <td>
                <a href="{{ route('khotbah.show', $k) }}" class="btn btn-sm btn-outline-secondary">Buka</a>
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
</div>
@endsection
