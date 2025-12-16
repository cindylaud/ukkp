@extends('layouts.app')

@section('content')
<div class="container">
        <div class="row justify-content-center">
                <div class="col-md-5">
                        <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                                <div class="card-body p-5">
                                        <!-- Logo & Title -->
                                        <div class="text-center mb-4">
                                                <div class="mb-3" style="width: 60px; height: 60px; border-radius: 16px; background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                                                        ✦
                                                </div>
                                                <h3 class="fw-bold mb-2" style="color: #2D3436;">Login ke UKKP</h3>
                                                <p class="text-muted small mb-0">Masuk sebagai Jemaat, Gembala, atau Admin</p>
                                        </div>

                                        <form method="POST" action="{{ route('login.submit') }}">
                                                @csrf

                                                <div class="mb-3">
                                                        <label for="email" class="form-label fw-semibold" style="color: #2D3436;">Email</label>
                                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus style="border-radius: 10px; padding: 0.75rem;" placeholder="nama@email.com">

                                                        @error('email')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                </span>
                                                        @enderror
                                                </div>

                                                <div class="mb-3">
                                                        <label for="password" class="form-label fw-semibold" style="color: #2D3436;">Password</label>
                                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" style="border-radius: 10px; padding: 0.75rem;" placeholder="Masukkan password">

                                                        @error('password')
                                                                <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                </span>
                                                        @enderror
                                                </div>

                                                <div class="mb-4">
                                                        <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="remember" style="color: #6B7280; font-size: 0.9rem;">
                                                                        Ingat saya
                                                                </label>
                                                        </div>
                                                </div>

                                                <button type="submit" class="btn w-100 mb-3" style="background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); border: none; color: #2D3436; font-weight: 600; padding: 0.75rem; border-radius: 10px;">
                                                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                                                </button>

                                                <div class="text-center">
                                                        <p class="text-muted small mb-0" style="color: #6B7280;">Belum punya akun? <a href="{{ route('register') }}" style="color: #F39C12; font-weight: 700; text-decoration: none;">Daftar Sekarang</a></p>
                                                </div>
                                        </form>

                                        <!-- Info Box -->
                                        <div class="alert alert-info mt-4 mb-0 border-0" style="background: #E7F3FF; border-radius: 10px; padding: 1rem;">
                                                <small style="color: #01579B;">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        <strong>Login terpadu:</strong> Satu akun untuk Jemaat, Gembala, atau Admin. Sistem otomatis mengarahkan ke dashboard sesuai peran.
                                                </small>
                                        </div>

                                        <p class="text-muted small mt-2 mb-0" style="color: #6B7280;">Jika belum punya akun, silakan daftar—akun baru langsung bisa dipakai setelah aktivasi.</p>
                                </div>
                        </div>

                        <!-- Back to Home -->
                        <div class="text-center mt-3">
                                <a href="{{ route('landing') }}" class="text-muted small" style="text-decoration: none;">
                                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                                </a>
                        </div>
                </div>
        </div>
</div>
@endsection