<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title','Admin') - Light of Generation</title>

  @vite(['resources/css/app.css','resources/js/app.js'])

  <!-- Bootstrap Icons -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

  <style>
    :root{
      --header-height:64px;
      --bg:#FDFCF6;
      --dark:#2D3436;
      --border:#ECECEC;
    }

    body{
      margin:0;
      font-family:Inter,system-ui,sans-serif;
      background:var(--bg);
      color:var(--dark);
    }

    /* ================= MOBILE NAVBAR (SAMA PERSIS JEMAAT) ================= */
    .mobile-navbar{
      display:none;
      align-items:center;
      justify-content:space-between;
      height:var(--header-height);
      padding:0 16px;
      background:linear-gradient(135deg,#2F3E46,#354F52);
      border-bottom:1px solid rgba(255,255,255,.1);
      position:sticky;
      top:0;
      z-index:1050;
    }

    .mobile-navbar .brand{
      display:flex;
      align-items:center;
      gap:10px;
      font-weight:800;
      font-size:.95rem;
      color:#fff;
      white-space:nowrap;
      overflow:hidden;
    }

    .logo-wrap{
      width:40px;
      height:40px;
      border-radius:12px;
      background:#fff;
      display:grid;
      place-items:center;
      box-shadow:0 6px 16px rgba(0,0,0,.12);
      flex-shrink:0;
    }

    .header-logo{
      width:26px;
      height:26px;
      object-fit:contain;
    }

    .menu-btn{
      width:40px;
      height:40px;
      border-radius:12px;
      border:none;
      background:rgba(255,255,255,.2);
      display:grid;
      place-items:center;
      font-size:1.5rem;
      color:#fff;
      cursor:pointer;
      flex-shrink:0;
    }

    /* ================= LAYOUT ================= */
    .admin-layout{
      display:flex;
      min-height:100vh;
    }

    aside.sidebar-wrapper{
      width:260px;
      background:#ffffff;
      border-right:1px solid rgba(0,0,0,.06);
      position:sticky;
      top:0;
      height:100vh;
      flex-shrink:0;
      overflow-y:auto;
    }

    main.admin-content{
      flex:1;
      padding:24px;
      max-width:1200px;
      margin:0 auto;
      width:100%;
    }

    /* ================= OFFCANVAS (JANGAN PAKE PADDING-TOP) ================= */
    .offcanvas{
      width:260px!important;
      background:#fff;
    }

    /* ================= RESPONSIVE ================= */
    @media(max-width:991px){
      .sidebar-wrapper{display:none;}
      .mobile-navbar{display:flex;}
      main.admin-content{padding:16px;}
    }
    /* ================= DASHBOARD SPACING FIX (FINAL) ================= */

/* Jarak antar section */
.section {
  margin-bottom: 20px;
}

/* Card dalam section */
.section > .card {
  margin-bottom: 28px;
}

/* Stats cards */
.section .row > [class*="col-"] {
  margin-bottom: 12px;
}

/* Mobile lebih lega */
@media (max-width: 768px) {
  .section {
    margin-bottom: 20px;
  }

  .section > .card {
    margin-bottom: 16px;
  }
}

/* Mobile list / card view */
.card.shadow-sm {
  margin-bottom: 18px;
}

/* List aktivitas */
.list-group-item {
  padding-top: 16px;
  padding-bottom: 16px;
}

  </style>

  @stack('styles')
</head>

<body>

<!-- ================= MOBILE HEADER ================= -->
<header class="mobile-navbar d-lg-none">
  <div class="brand">
    <div class="logo-wrap">
      <img src="{{ asset('images/Logo_LG.png') }}" class="header-logo" alt="Logo">
    </div>
    <span>Light of Generation</span>
  </div>

  <button class="menu-btn"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#sidebarAdminMobile">
    <i class="bi bi-list"></i>
  </button>
</header>

<!-- ================= MOBILE SIDEBAR ================= -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarAdminMobile">
  <div class="offcanvas-body p-0">
    @include('components.admin-sidebar')
  </div>
</div>

<!-- ================= DESKTOP LAYOUT ================= -->
<div class="admin-layout">
  <aside class="sidebar-wrapper d-none d-lg-block">
    @include('components.admin-sidebar')
  </aside>

  <main class="admin-content">
    @yield('content')
  </main>
</div>

@stack('scripts')
</body>
</html>
