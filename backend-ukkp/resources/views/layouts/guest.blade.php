<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Light of Generation')</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    /* navbar kamu */
    .navbar{
      background: linear-gradient(135deg, #F4C430, #FFE9A8);
      border-bottom: 1px solid rgba(0,0,0,0.06);
      position: sticky; top: 0; z-index: 1000;
      box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }
    .navbar-brand{
      display:flex; align-items:center; gap:10px;
      font-weight:800; font-size:1.05rem;
      color:#2D3436 !important;
    }
    .navbar-logo{
      width:40px;height:40px;border-radius:12px;
      background:linear-gradient(135deg,#fff,#FFF6CC);
      display:grid;place-items:center;
      box-shadow:0 6px 16px rgba(0,0,0,.12);
      overflow:hidden; flex-shrink:0;
    }
    .navbar-logo img{ width:26px;height:26px; object-fit:contain; display:block; }
  </style>

  @stack('styles')
</head>

<body>
@php
  $logoPath = 'images/Logo_LG.png';
  $logoAbs  = public_path($logoPath);
  $logoOk   = file_exists($logoAbs);
  $logoUrl  = $logoOk ? asset($logoPath).'?v='.filemtime($logoAbs) : null;
@endphp

<nav class="navbar">
  <div class="container-fluid px-3">
    <a class="navbar-brand" href="{{ route('landing') }}">
      <div class="navbar-logo">
        @if($logoOk)
          <img
            src="{{ $logoUrl }}"
            alt="Light of Generation"
            loading="lazy"
            decoding="async"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
          >
          <i class="bi bi-lightbulb-fill" style="font-size:24px;color:#F4C430;display:none;"></i>
        @else
          <i class="bi bi-lightbulb-fill" style="font-size:24px;color:#F4C430;"></i>
        @endif
      </div>
      <span>Light of Generation</span>
    </a>
  </div>
</nav>

<main style="padding:24px 16px;">
  <div style="max-width:1200px;margin:0 auto;">
    @yield('content')
  </div>
</main>

<!-- Global Auth-Required Handler for Guest Pages -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const authRequiredElements = document.querySelectorAll('[data-auth-required="1"]');

    authRequiredElements.forEach(el => {
      el.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        Swal.fire({
          title: 'Harap Login Terlebih Dahulu',
          text: 'Silakan masuk atau daftar untuk menggunakan fitur ini.',
          icon: 'warning',

          showConfirmButton: true,
          showCancelButton: true,
          showDenyButton: true,

          confirmButtonText: 'Masuk',
          cancelButtonText: 'Daftar',
          denyButtonText: 'Nanti saja',

          confirmButtonColor: '#FFD93D',
          cancelButtonColor: '#6c757d',
          denyButtonColor: '#adb5bd',

          allowOutsideClick: false,
          allowEscapeKey: true
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = '{{ route("login") }}';
          } else if (result.isDismissed && result.dismiss === Swal.DismissReason.cancel) {
            window.location.href = '{{ route("register") }}';
          }
          // ❗ deny (Nanti saja) → TIDAK melakukan apa-apa
        });
      });
    });
  });
</script>

@stack('scripts')

</body>
</html>