@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand text-center">
            <div class="brand-mark">
                <img src="{{ asset('images/Logo_LG.png') }}" alt="Light of Generation" class="brand-logo">
            </div>
            <h2 class="auth-title">Daftar Akun</h2>
            <p class="auth-subtitle">Buat akun jemaat untuk mulai bergabung</p>
        </div>

        <form method="POST" action="{{ route('register.submit') }}" class="auth-form">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input id="nama" type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" required autocomplete="name" autofocus placeholder="Nama lengkap">
                @error('nama')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
                @error('email')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" placeholder="mis. johndoe">
                @error('username')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_telp" class="form-label">No. Telepon</label>
                <input id="no_telp" type="text" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp" value="{{ old('no_telp') }}" required placeholder="08xxxxxxxxxx">
                @error('no_telp')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                @error('password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
            </div>

            <button type="submit" class="btn auth-btn w-100">
                <i class="bi bi-person-plus me-2"></i> Daftar
            </button>
        </form>

        <div class="auth-link text-center mt-3">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --auth-bg: #FFFBEA;
    --auth-card: #ffffff;
    --auth-border: #E5E7EB;
    --auth-text: #1F2937;
    --auth-muted: #6B7280;
    --auth-accent: #FFD93D;
    --auth-accent-2: #F3B93C;
}

body {
    background:
        radial-gradient(circle at 18% 22%, rgba(255, 217, 61, 0.14), transparent 36%),
        radial-gradient(circle at 82% 8%, rgba(243, 185, 60, 0.16), transparent 40%),
        var(--auth-bg);
}

.auth-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.auth-card {
    width: 100%;
    max-width: 480px;
    background: var(--auth-card);
    border: 1px solid var(--auth-border);
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 16px 50px rgba(0,0,0,0.06);
}

.auth-brand {
    margin-bottom: 20px;
}

.brand-mark {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    background: linear-gradient(135deg, #FFF6CC, #FFE9A8);
    display: grid;
    place-items: center;
    margin: 0 auto 12px;
    box-shadow: 0 10px 30px rgba(243, 185, 60, 0.18);
}

.brand-logo {
    width: 34px;
    height: 34px;
    object-fit: contain;
}

.auth-title {
    font-weight: 800;
    color: var(--auth-text);
    margin-bottom: 6px;
}

.auth-subtitle {
    color: var(--auth-muted);
    font-size: 0.95rem;
    margin: 0;
}

.form-label {
    font-weight: 600;
    color: var(--auth-text);
    margin-bottom: 6px;
}

.form-control {
    border-radius: 12px;
    padding: 12px 14px;
    border: 1px solid var(--auth-border);
    background: #FCFEFF;
}

.form-control:focus {
    border-color: var(--auth-accent);
    box-shadow: 0 0 0 3px rgba(42, 179, 168, 0.18);
}

.auth-btn {
    background: linear-gradient(135deg, var(--auth-accent), var(--auth-accent-2));
    border: none;
    color: #1F2937;
    font-weight: 700;
    padding: 12px 14px;
    border-radius: 12px;
    box-shadow: 0 12px 30px rgba(243, 185, 60, 0.25);
}

.auth-btn:hover {
    filter: brightness(0.98);
}

.auth-link {
    color: var(--auth-muted);
    font-size: 0.95rem;
}

.auth-link a {
    color: var(--auth-accent);
    font-weight: 700;
    text-decoration: none;
}

.auth-link a:hover {
    text-decoration: underline;
}

@media (max-width: 576px) {
    .auth-card {
        padding: 24px;
        border-radius: 14px;
    }
    .auth-wrapper {
        padding: 16px;
    }
}
</style>
@endpush