@extends('layouts.admin')

@section('title', 'Kelola Pengguna - UKKP Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Kelola Pengguna</h1>
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
    + Tambah Pengguna
  </a>
  
</div>

@if(isset($newUsersCount) && $newUsersCount > 0)
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>Pengumuman:</strong> Ada <strong>{{ $newUsersCount }}</strong> pengguna baru belum diverifikasi.
    <a href="{{ route('admin.users.index', array_merge(request()->all(), ['unverified' => 1])) }}" class="ms-2">Tampilkan hanya yang belum diverifikasi</a>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="card">
  <div class="card-body">
    <!-- Filters -->
    <form method="GET" action="{{ route('admin.users.index') }}">
      <div class="row g-2 mb-3">
        <div class="col-md-5">
          <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..." value="{{ request('search') }}" />
        </div>
        <div class="col-md-3">
          <select name="role" class="form-select">
            <option value="">Semua Role</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="gembala" {{ request('role') === 'gembala' ? 'selected' : '' }}>Gembala</option>
            <option value="jemaat" {{ request('role') === 'jemaat' ? 'selected' : '' }}>Jemaat</option>
          </select>
        </div>
        <div class="col-md-2 d-flex align-items-center">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="unverifiedCheck" name="unverified" {{ request('unverified') ? 'checked' : '' }}>
            <label class="form-check-label" for="unverifiedCheck">
              Belum diverifikasi
            </label>
          </div>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-2">
          <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
      </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
      @if(isset($users) && $users->count() > 0)
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Pengguna</th>
            <th>Username</th>
            <th>Telepon</th>
            <th>Role</th>
            <th class="text-end" style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;font-weight:600;">
                  {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>
                <div>
                  <a href="{{ route('admin.users.show', $user->id_user) }}" class="fw-semibold text-decoration-none">{{ $user->nama }}</a>
                  <div class="text-muted small">{{ $user->email }}</div>
                </div>
              </div>
            </td>
            <td class="text-muted">{{ $user->username }}</td>
            <td class="text-muted">{{ $user->no_telp }}</td>
            <td>
              @if($user->role === 'admin')
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Admin</span>
              @elseif($user->role === 'gembala')
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Gembala</span>
              @else
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Jemaat</span>
              @endif
            </td>
            <td class="text-end">
              <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Aksi
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="{{ route('admin.users.show', $user->id_user) }}">Detail</a></li>
                  <li><a class="dropdown-item" href="{{ route('admin.users.edit', $user->id_user) }}">Edit</a></li>
                  @if($user->id_user !== auth()->user()->id_user)
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Yakin hapus pengguna ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="dropdown-item text-danger">Hapus</button>
                    </form>
                  </li>
                  @endif
                </ul>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
      <div class="text-center py-5">
        <div class="display-1 mb-3">👥</div>
        <h4>Tidak ada pengguna ditemukan</h4>
        <p class="text-muted">Coba ubah filter pencarian Anda</p>
      </div>
      @endif
    </div>

    <!-- Pagination -->
    @if(isset($users) && $users->count() > 0)
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="text-muted small">
        Menampilkan {{ $users->firstItem() }}-{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
      </div>
      <div>
        {{ $users->links() }}
      </div>
    </div>
    @endif
  </div>
</div>

@endsection
