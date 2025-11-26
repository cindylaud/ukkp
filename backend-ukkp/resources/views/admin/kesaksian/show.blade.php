@extends('layouts.admin')

@section('title', 'Detail Laporan Kesaksian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Pratinjau Kesaksian</h1>
  <a href="{{ route('admin.kesaksian.reports') }}" class="btn btn-sm btn-secondary">Kembali ke Laporan</a>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <h4 class="card-title">{{ $kesaksian->judul }}</h4>
        <div class="small text-muted mb-2">oleh {{ optional($kesaksian->user)->nama ?? 'Anonim' }} • {{ $kesaksian->created_at?->format('d M Y') ?? '-' }}</div>
        <p class="card-text">{!! nl2br(e($kesaksian->isi_kesaksian)) !!}</p>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">Daftar Pelaporan ({{ $totalReports }})</div>
      <div class="card-body">
        @foreach($kesaksian->reviews->whereNotNull('report') as $r)
          <div class="mb-3">
            <div class="fw-semibold">Pelapor: {{ $r->user?->nama ?? $r->user?->username ?? 'Anonim' }}</div>
            <div class="small text-muted">{{ $r->created_at?->format('d M Y H:i') }}</div>
            <div class="mt-1">Alasan: <span class="text-danger">{{ $r->report }}</span></div>
            @if($r->komentar)
              <div class="mt-1">Komentar: {{ $r->komentar }}</div>
            @endif
          </div>
          <hr />
        @endforeach
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <form action="{{ route('admin.kesaksian.moderate', $kesaksian->id_kesaksian) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label">Catatan Admin (opsional)</label>
            <textarea name="alasan_admin" class="form-control" rows="3" placeholder="Tambahkan catatan untuk jemaat..."></textarea>
          </div>
          <div class="d-flex gap-2">
            <button name="action" value="pertahankan" class="btn btn-success">Pertahankan</button>
            <button name="action" value="hapus" class="btn btn-danger" onclick="return confirm('Yakin ingin menandai sebagai dihapus?')">Hapus / Tandai Dihapus</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5>Status</h5>
        <p>{{ optional($kesaksian->statusKesaksian)->nama_status ?? 'Belum diproses' }}</p>
        <h6>Jumlah Laporan</h6>
        <p>{{ $totalReports }}</p>
        <h6>Informasi Penulis</h6>
        <p>{{ optional($kesaksian->user)->nama ?? 'Anonim' }}<br>{{ optional($kesaksian->user)->email ?? '' }}</p>
      </div>
    </div>
  </div>
</div>

@endsection
