@extends('layouts.admin')

@section('title', 'Tambah Pengguna - UKKP Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Tambah Pengguna Baru</h1>
  <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card">
  <div class="card-body">
    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.users.store') }}" method="POST">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
          @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
          <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required>
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="no_telp" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
          <input type="text" class="form-control @error('no_telp') is-invalid @enderror" id="no_telp" name="no_telp" value="{{ old('no_telp') }}" required>
          @error('no_telp')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">Lihat</button>
          </div>
          @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
          <small class="text-muted">Minimal 8 karakter</small>
        </div>

        <div class="col-md-6">
          <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_confirmation">Lihat</button>
          </div>
        </div>

        <div class="col-md-6">
          <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
          <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
            <option value="">Pilih Role</option>
            <option value="jemaat" {{ old('role') === 'jemaat' ? 'selected' : '' }}>Jemaat</option>
            <option value="gembala" {{ old('role') === 'gembala' ? 'selected' : '' }}>Gembala</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
          </select>
          @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('toggle-password')) {
      const input = document.querySelector(e.target.getAttribute('data-target'));
      if (!input) return;
      const isPassword = input.getAttribute('type') === 'password';
      input.setAttribute('type', isPassword ? 'text' : 'password');
      e.target.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
    }
  });
</script>
@endpush
