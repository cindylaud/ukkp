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
    <!-- Filters -->
    <div class="row g-2 mb-3">
      <div class="col-md-4">
        <input type="text" class="form-control" placeholder="Cari kesaksian..." />
      </div>
      <div class="col-md-3">
        <select class="form-select">
          <option value="">Semua Status</option>
          <option value="menunggu">Menunggu</option>
          <option value="dipublikasikan">Dipublikasikan</option>
          <option value="ditolak">Ditolak</option>
        </select>
      </div>
      <div class="col-md-3">
        <select class="form-select">
          <option value="">Urutkan: Terbaru</option>
          <option value="oldest">Terlama</option>
          <option value="popular">Terpopuler</option>
        </select>
      </div>
    </div>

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
            <td>{{ $kesaksian->created_at ? $kesaksian->created_at->format('d M Y') : '-' }}</td>
            <td>
              @if(isset($kesaksian->statusKesaksian))
                @if($kesaksian->statusKesaksian->nama_status === 'Menunggu')
                  <span class="badge bg-warning text-dark">Menunggu</span>
                @elseif($kesaksian->statusKesaksian->nama_status === 'Dipublikasikan')
                  <span class="badge bg-success">Dipublikasikan</span>
                @else
                  <span class="badge bg-danger">Ditolak</span>
                @endif
              @else
                <span class="badge bg-secondary">Belum Diproses</span>
              @endif
            </td>
            <td>
              <div class="btn-group btn-group-sm" role="group">
                <a href="#" class="btn btn-outline-primary">Lihat</a>
                <form action="#" method="POST" onsubmit="return confirm('Yakin hapus kesaksian ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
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
