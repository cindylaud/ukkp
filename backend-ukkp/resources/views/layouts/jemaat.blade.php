<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'Jemaat') - Light of Generation</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
<!-- Bootstrap Icons (GLOBAL) -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
/>

  {{-- ===== GLOBAL THEME ===== --}}
  <style>
    :root {
      --ukkp-primary: #FFD93D;
      --ukkp-secondary: #FF6B9D;
      --ukkp-accent: #4ECDC4;
      --ukkp-highlight: #FFA07A;
      --ukkp-dark: #2D3436;
      --ukkp-light: #FDFCF6;
      --border: #ECECEC;
    }

    body {
      margin: 0;
      font-family: Inter, system-ui, sans-serif;
      background: var(--ukkp-light);
      color: var(--ukkp-dark);
    }

    /* ===== MOBILE NAVBAR ===== */
    .mobile-navbar {
      display: none;
      align-items: center;
      justify-content: space-between;
      padding: 12px 16px;
      background: linear-gradient(
        135deg,
        var(--ukkp-primary),
        #FFE9A8
      );
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 1050;
    }

    .mobile-navbar .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 800;
    }

    .menu-btn {
      padding: 8px 14px;
      border-radius: 10px;
      border: 1px solid #ddd;
      background: #fff;
      font-weight: 600;
      cursor: pointer;
    }

    /* ===== LAYOUT ===== */
    .jemaat-layout {
      display: flex;
      min-height: 100vh;
    }

    .sidebar-wrapper {
      width: 260px;
      background: #fff;
      border-right: 1px solid var(--border);
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
      flex-shrink: 0;
    }

    main.jemaat-content {
      flex: 1;
      padding: 24px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .offcanvas {
      width: 260px !important;
      background: #fff;
    }

    .offcanvas-body {
      padding: 0;
      overflow-y: auto;
    }

    @media (max-width: 991px) {
      .sidebar-wrapper { display: none; }
      .mobile-navbar { display: flex; }
      main.jemaat-content { padding: 16px; }
    }
  </style>

  {{-- ===== PAGE STYLES ===== --}}
  @stack('styles')
</head>

<body>

  {{-- MOBILE NAVBAR --}}
  <header class="mobile-navbar d-lg-none">
    <div class="brand">
      <div class="logo-mark">✦</div>
      <span>Light of Generation</span>
    </div>
    <button class="menu-btn"
            data-bs-toggle="offcanvas"
            data-bs-target="#sidebarMobile">
      Menu
    </button>
  </header>

  {{-- MOBILE SIDEBAR --}}
  <div class="offcanvas offcanvas-start d-lg-none"
       tabindex="-1"
       id="sidebarMobile">
    <div class="offcanvas-body">
      @include('components.sidebar')
    </div>
  </div>

  <div class="jemaat-layout">

    {{-- DESKTOP SIDEBAR --}}
    <aside class="sidebar-wrapper d-none d-lg-block">
      @include('components.sidebar')
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="jemaat-content">
      @yield('content')
    </main>

  </div>

  {{-- SWIPE TO OPEN SIDEBAR --}}
  <script>
    let startX = 0;
    document.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    });
    document.addEventListener('touchend', e => {
      const endX = e.changedTouches[0].clientX;
      if (startX < 40 && endX - startX > 80) {
        const sidebar = document.getElementById('sidebarMobile');
        if (sidebar) new bootstrap.Offcanvas(sidebar).show();
      }
    });
  </script>

  @stack('scripts')
</body>
</html>
