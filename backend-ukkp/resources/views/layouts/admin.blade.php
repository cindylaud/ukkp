<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Admin') - Light of Generation</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.4/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.4/dist/sweetalert2.all.min.js"></script>

  <style>
    :root {
      --header-height: 64px;
      --bg: #FDFCF6;
      --dark: #2D3436;
    }

    body {
      margin: 0;
      font-family: Inter, system-ui, sans-serif;
      background: #ffffff;
      color: var(--dark);
    }
    .admin-layout {
      background-color: #FDFCF6; /* KUNING FULL AREA KONTEN */
      min-height: 100vh;
    }
    /* ================= MOBILE HEADER ================= */
    .mobile-navbar {
      display: none;
      align-items: center;
      justify-content: space-between;
      height: var(--header-height);
      padding: 0 16px;
      background: linear-gradient(135deg, #2F3E46, #354F52);
      position: sticky;
      top: 0;
      z-index: 1100;
    }

    .mobile-navbar .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 800;
      font-size: .95rem;
      color: #fff;
    }

    .logo-wrap {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: #fff;
      display: grid;
      place-items: center;
    }

    .header-logo {
      width: 26px;
      height: 26px;
    }

    .menu-btn {
      width: 40px;
      height: 40px;
      border: none;
      border-radius: 12px;
      background: rgba(255, 255, 255, .2);
      color: #fff;
      font-size: 1.5rem;
    }

    /* ================= DESKTOP LAYOUT ================= */
    .admin-layout {
      display: flex;
      min-height: 100vh;
    }

    aside.sidebar-wrapper {
      width: 260px;
      background: #fff;
      border-right: 1px solid rgba(0, 0, 0, .06);
      position: sticky;
      top: 0;
      height: 100vh;
    }

    main.admin-content {
      flex: 1;
      width: 100%;
      background-color: #FDFCF6; /* Full-width soft yellow background */
      padding: 0;
    }

    .admin-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 24px;
      width: 100%;
    }


    /* ================= MOBILE SIDEBAR (CUSTOM, AMAN) ================= */
    .admin-sidebar-mobile {
      position: fixed;
      top: var(--header-height);
      left: 0;
      width: 260px;
      height: calc(100vh - var(--header-height));
      background: #fff;
      z-index: 1050;
      transform: translateX(-100%);
      transition: .25s ease;
      overflow-y: auto;
      box-shadow: 4px 0 24px rgba(0, 0, 0, .12);
    }

    .admin-sidebar-mobile.show {
      transform: translateX(0);
    }

    /* ================= RESPONSIVE ================= */
    @media(max-width:991px) {
      .sidebar-wrapper {
        display: none;
      }

      .mobile-navbar {
        display: flex;
      }

      .admin-inner {
        padding: 16px;
      }
    }
  </style>

  @stack('styles')
</head>

<body>

  <!-- ================= MOBILE HEADER ================= -->
  <header class="mobile-navbar d-lg-none">
    <div class="brand">
      <div class="logo-wrap">
        <img src="{{ asset('images/Logo_LG.png') }}" class="header-logo">
      </div>
      <span>Light of Generation</span>
    </div>

    <button class="menu-btn" id="toggleAdminSidebar">
      <i class="bi bi-list"></i>
    </button>
  </header>

  <!-- ================= MOBILE SIDEBAR ================= -->
  <div id="adminSidebarMobile" class="admin-sidebar-mobile d-lg-none">
    @include('components.admin-sidebar')
  </div>

  <!-- ================= DESKTOP ================= -->
  <div class="admin-layout">
    <aside class="sidebar-wrapper d-none d-lg-block">
      @include('components.admin-sidebar')
    </aside>

    <main class="admin-content @yield('page-class')">
      <div class="admin-inner">
        @yield('content')
      </div>
    </main>

  </div>

  <!-- ================= GLOBAL NOTIFICATIONS ================= -->
  @include('components.notifications')

  <script>
    document.getElementById('toggleAdminSidebar')
      ?.addEventListener('click', () => {
        document
          .getElementById('adminSidebarMobile')
          .classList.toggle('show');
      });
  </script>

  @stack('scripts')
</body>

</html>