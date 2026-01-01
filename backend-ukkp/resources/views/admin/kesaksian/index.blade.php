@extends('layouts.admin')

@section('title', 'Kelola Kesaksian - UKKP Admin')

@section('content')

<!-- ================= PAGE TITLE ================= -->
<div class="mb-3">
  <h1 class="h3 mb-0">Daftar Kesaksian</h1>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- ================= FILTER ================= -->
<div class="card mb-3">
  <div class="card-body">
    <form method="GET" action="{{ route('admin.kesaksian.index') }}">
      <div class="row g-2">
        <div class="col-12 col-md-4">
          <input type="text"
                 name="search"
                 class="form-control"
                 placeholder="Cari kesaksian..."
                 value="{{ request('search') }}">
        </div>

        <div class="col-6 col-md-3">
          <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="Dipublikasikan" @selected(request('status')==='Dipublikasikan')>
              Dipublikasikan
            </option>
            <option value="Dilaporkan" @selected(request('status')==='Dilaporkan')>
              Dilaporkan
            </option>
            <option value="Dihapus" @selected(request('status')==='Dihapus')>
              Dihapus
            </option>
          </select>
        </div>

        <div class="col-6 col-md-3">
          <select name="sort" class="form-select">
            <option value="terbaru" @selected(!request('sort') || request('sort')==='terbaru')>
              Urutkan: Terbaru
            </option>
            <option value="terlama" @selected(request('sort')==='terlama')>
              Terlama
            </option>
          </select>
        </div>

        <div class="col-12 col-md-2">
          <button type="submit" class="btn btn-primary w-100">
            Filter
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

@if($kesaksians->count())

<!-- ================================================= -->
<!-- ================= DESKTOP TABLE ================= -->
<!-- ================================================= -->
<div class="card d-none d-md-block">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Pengguna</th>
          <th>Judul</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kesaksians as $k)
        @php $status = optional($k->statusKesaksian)->nama_status; @endphp
        <tr>
          <td>
            <div class="fw-semibold">{{ $k->user->nama ?? 'Anonim' }}</div>
            <small class="text-muted">{{ $k->user->email ?? '-' }}</small>
          </td>

          <td>{{ Str::limit($k->judul, 50) }}</td>

          <td>{{ $k->created_at?->translatedFormat('d M Y') ?? '-' }}</td>

          <td>
            <span class="badge
              @if($status==='Dipublikasikan') badge-status-publish
              @elseif($status==='Dilaporkan') badge-status-lapor
              @elseif($status==='Dihapus') badge-status-hapus
              @else badge-status-belum
              @endif">
              {{ $status ?? 'Belum Diproses' }}
            </span>
          </td>

          <td>
            <a href="{{ route('admin.kesaksian.show',$k->id_kesaksian) }}"
               class="btn btn-sm btn-outline-primary">
              Lihat
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- ================================================= -->
<!-- ================= MOBILE CARD =================== -->
<!-- ================================================= -->
<div class="d-md-none">
  @foreach($kesaksians as $k)
  @php $status = optional($k->statusKesaksian)->nama_status; @endphp

  <div class="card mb-2">
    <div class="card-body p-3">

      <div class="fw-semibold mb-1">
        {{ $k->judul }}
      </div>

      <div class="text-muted small mb-2">
        {{ $k->user->nama ?? 'Anonim' }}
      </div>

      <div class="d-flex justify-content-between align-items-center">
        <span class="badge
          @if($status==='Dipublikasikan') badge-status-publish
          @elseif($status==='Dilaporkan') badge-status-lapor
          @elseif($status==='Dihapus') badge-status-hapus
          @else badge-status-belum
          @endif">
          {{ $status ?? 'Belum Diproses' }}
        </span>

        <a href="{{ route('admin.kesaksian.show',$k->id_kesaksian) }}"
           class="btn btn-sm btn-outline-secondary">
          Detail
        </a>
      </div>

    </div>
  </div>
  @endforeach
</div>

<!-- ================= PAGINATION ================= -->
<div class="d-flex justify-content-between align-items-center mt-3">
  <div class="text-muted small">
    Menampilkan {{ $kesaksians->firstItem() }}–{{ $kesaksians->lastItem() }}
    dari {{ $kesaksians->total() }} kesaksian
  </div>
  {{ $kesaksians->links() }}
</div>

@else
<div class="text-center py-5">
  <div class="display-1 mb-3">💬</div>
  <h4>Belum Ada Kesaksian</h4>
  <p class="text-muted">Kesaksian dari jemaat akan muncul di sini</p>
</div>
@endif

@endsection
