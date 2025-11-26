@extends('layouts.admin')

@section('title', 'Laporan Kesaksian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Laporan Kesaksian</h1>
  <a href="{{ route('admin.kesaksian.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-body">
    @if($kesaksians->count())
      <div class="list-group">
        @foreach($kesaksians as $k)
          <div class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <div class="fw-semibold">{{ $k->judul }}</div>
              <div class="small text-muted">oleh {{ optional($k->user)->nama ?? 'Anonim' }} — {{ $k->created_at ? $k->created_at->format('d M Y') : '-' }}</div>
              <div class="mt-2 text-truncate" style="max-width:60ch;">{{ Str::limit($k->isi_kesaksian, 200) }}</div>
              <div class="mt-2">
                <span class="badge bg-warning">Laporan: {{ $k->reviews->whereNotNull('report')->count() }}</span>
                <span class="badge bg-secondary">Status: {{ optional($k->statusKesaksian)->nama_status ?? 'Belum' }}</span>
              </div>
            </div>
            <div class="text-end">
              <a href="{{ route('admin.kesaksian.show', $k->id_kesaksian) }}" class="btn btn-sm btn-primary mb-2">Pratinjau & Komentar</a>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-3">{{ $kesaksians->links() }}</div>
    @else
      <div class="text-center py-5">
        <h4>Tidak ada laporan</h4>
        <p class="text-muted">Belum ada kesaksian yang dilaporkan.</p>
      </div>
    @endif
  </div>
</div>

@endsection
