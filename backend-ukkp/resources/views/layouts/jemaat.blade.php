<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Jemaat') - UKKP</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-semibold" href="{{ route('jemaat.dashboard') }}">UKKP</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarJemaat" aria-controls="navbarJemaat" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarJemaat">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('jemaat.dashboard') ? 'active' : '' }}" href="{{ route('jemaat.dashboard') }}">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('khotbah.*') ? 'active' : '' }}" href="{{ route('khotbah.index') }}">Khotbah</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('kesaksian.*') ? 'active' : '' }}" href="{{ route('kesaksian.index') }}">Kesaksian</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}">Profile</a></li>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <a href="{{ route('profile.show') }}" class="text-decoration-none text-muted">
            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;font-weight:600;">
              {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
          </a>
          <form action="{{ route('logout') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    @yield('content')
  </main>

  @stack('scripts')
</body>
</html>
