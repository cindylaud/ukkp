@extends('layouts.admin')

@section('title', 'Kelola Kesaksian - UKKP Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Daftar Kesaksian</h1>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-body">
    <!-- Filters - 3 kolom grid -->
    <form method="GET" action="{{ route('admin.kesaksian.index') }}">
      <div class="row g-2 mb-3">
        <div class="col-md-4">
          <input type="text" name="search" class="form-control" placeholder="Cari kesaksian..." value="{{ request('search') }}" />
        </div>
        <div class="col-md-3">
          <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="Dipublikasikan" {{ request('status') === 'Dipublikasikan' ? 'selected' : '' }}>Dipublikasikan</option>
            <option value="Dilaporkan" {{ request('status') === 'Dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
            <option value="Dihapus" {{ request('status') === 'Dihapus' ? 'selected' : '' }}>Dihapus</option>
          </select>
        </div>
        <div class="col-md-3">
          <select name="sort" class="form-select">
            <option value="terbaru" {{ request('sort') === 'terbaru' || !request('sort') ? 'selected' : '' }}>Urutkan: Terbaru</option>
            <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama</option>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
      </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
      @if(isset($kesaksians) && $kesaksians->count() > 0)
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Pengguna</th>
            <th>Judul</th>
            <th style="white-space:nowrap;">Tanggal</th>
            <th>Status</th>
            <th style="width:150px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($kesaksians as $kesaksian)
          <tr>
            <td>
              <div class="fw-semibold">{{ $kesaksian->user->nama ?? 'Anonim' }}</div>
              <small class="text-muted">{{ $kesaksian->user->email ?? '' }}</small>
            </td>
            <td>
              <div class="fw-medium">{{ Str::limit($kesaksian->judul, 50) }}</div>
              <small class="text-muted">{{ Str::limit($kesaksian->isi_kesaksian, 80) }}</small>
            </td>
            <td>{{ $kesaksian->created_at ? $kesaksian->created_at->translatedFormat('d M Y') : '-' }}</td>
            <td>
              @if(isset($kesaksian->statusKesaksian))
                @php
                  $statusName = $kesaksian->statusKesaksian->nama_status;
                @endphp
                @if($statusName === 'Dipublikasikan')
                  <span class="badge bg-success">Dipublikasikan</span>
                @elseif($statusName === 'Dilaporkan')
                  <span class="badge bg-warning text-dark">Dilaporkan</span>
                @elseif($statusName === 'Dihapus')
                  <span class="badge bg-secondary">Dihapus</span>
                @else
                  <span class="badge bg-info">{{ $statusName }}</span>
                @endif
              @else
                <span class="badge bg-secondary">Belum Diproses</span>
              @endif
            </td>
            <td>
              <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('admin.kesaksian.show', $kesaksian->id_kesaksian) }}" class="btn btn-outline-primary">Lihat</a>
                @if($kesaksian->statusKesaksian && $kesaksian->statusKesaksian->nama_status !== 'Dihapus')
                <form action="{{ route('admin.kesaksian.destroy', $kesaksian->id_kesaksian) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kesaksian ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
                @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
      <div class="text-center py-5">
        <div class="display-1 mb-3">💬</div>
        <h4>Belum Ada Kesaksian</h4>
        <p class="text-muted">Kesaksian dari jemaat akan muncul di sini</p>
      </div>
      @endif
    </div>

    <!-- Pagination -->
    @if(isset($kesaksians) && $kesaksians->count() > 0)
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="text-muted small">
        Menampilkan {{ $kesaksians->firstItem() }}-{{ $kesaksians->lastItem() }} dari {{ $kesaksians->total() }} kesaksian
      </div>
      <div>
        {{ $kesaksians->links() }}
      </div>
    </div>
    @endif
  </div>
</div>

@endsection
