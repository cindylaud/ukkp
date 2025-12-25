@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="mb-3" style="width: 60px; height: 60px; border-radius: 16px; background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                            ✦
                        </div>
                        <h3 class="fw-bold mb-2" style="color: #2D3436;">Daftar Akun UKKP</h3>
                        <p class="text-muted small mb-0">Buat akun jemaat. Bisa dipromosikan ke Gembala/Admin oleh pengelola.</p>
                    </div>

                    <form method="POST" action="{{ route('register.submit') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold" style="color: #2D3436;">Nama Lengkap</label>
                            <input id="nama" type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" required autocomplete="name" autofocus style="border-radius: 10px; padding: 0.75rem;" placeholder="Nama lengkap">
                            @error('nama')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold" style="color: #2D3436;">Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" style="border-radius: 10px; padding: 0.75rem;" placeholder="nama@email.com">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold" style="color: #2D3436;">Username</label>
                            <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" style="border-radius: 10px; padding: 0.75rem;" placeholder="mis. johndoe">
                            @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_telp" class="form-label fw-semibold" style="color: #2D3436;">No. Telepon</label>
                            <input id="no_telp" type="text" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp" value="{{ old('no_telp') }}" required style="border-radius: 10px; padding: 0.75rem;" placeholder="08xxxxxxxxxx">
                            @error('no_telp')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold" style="color: #2D3436;">Password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" style="border-radius: 10px; padding: 0.75rem;" placeholder="Minimal 8 karakter">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold" style="color: #2D3436;">Konfirmasi Password</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" style="border-radius: 10px; padding: 0.75rem;" placeholder="Ulangi password">
                        </div>

                        <button type="submit" class="btn w-100 mb-3" style="background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); border: none; color: #2D3436; font-weight: 700; padding: 0.8rem; border-radius: 10px;">
                            <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
                        </button>

                        <div class="text-center">
                            <p class="text-muted small mb-0">Sudah punya akun? <a href="{{ route('login') }}" style="color: #F39C12; font-weight: 700; text-decoration: none;">Masuk</a></p>
                        </div>
                    </form>

                    <div class="alert alert-info mt-4 mb-0 border-0" style="background: #E7F3FF; border-radius: 10px; padding: 1rem;">
                        <small style="color: #01579B;">
                            <i class="bi bi-info-circle me-1"></i>
                            Akun baru otomatis menjadi Jemaat. Pengelola dapat meningkatkan peran ke Gembala atau Admin.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection