<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- ✅ WAJIB: CSRF TOKEN UNTUK FETCH --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Jemaat') - Light of Generation</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <!-- Bootstrap Icons -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"/>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --ukkp-primary: #FFD93D;
      --ukkp-secondary: #FF6B9D;
      --ukkp-accent: #4ECDC4;
      --ukkp-dark: #2D3436;
      --ukkp-light: #FDFCF6;
      --border: #ECECEC;
      --header-height: 64px;
    }

    body {
      margin: 0;
      font-family: Inter, system-ui, sans-serif;
      background: var(--ukkp-light);
      color: var(--ukkp-dark);
    }

    /* ================= MOBILE NAVBAR ================= */
    .mobile-navbar {
      display: none;
      align-items: center;
      justify-content: space-between;
      height: var(--header-height);
      padding: 0 16px;
      background: linear-gradient(135deg, var(--ukkp-primary), #FFE9A8);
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
      font-size: .95rem;
    }

    .logo-wrap{
      width:40px;height:40px;
      border-radius:12px;
      background:linear-gradient(135deg,#fff,#FFF6CC);
      display:grid;
      place-items:center;
      box-shadow:0 6px 16px rgba(0,0,0,.12);
    }

    .header-logo{
      width:26px;height:26px;
      object-fit:contain;
    }

    .menu-btn{
      width:40px;height:40px;
      border-radius:12px;
      border:none;
      background:rgba(255,255,255,.7);
      display:grid;
      place-items:center;
      font-size:1.5rem;
      cursor:pointer;
    }

    /* ================= LAYOUT ================= */
    .jemaat-layout{
      display:flex;
      min-height:100vh;
    }

    .sidebar-wrapper{
      width:260px;
      background:#fff;
      border-right:1px solid var(--border);
      position:sticky;
      top:0;
      height:100vh;
      flex-shrink:0;
    }

    main.jemaat-content{
      flex:1;
      padding:24px;
      max-width:1200px;
      margin:0 auto;
    }

    /* ================= OFFCANVAS ================= */
    .offcanvas{
      width:260px!important;
      background:#fff;
      padding-top:var(--header-height);
    }

    @media(max-width:991px){
      .sidebar-wrapper{display:none}
      .mobile-navbar{display:flex}
      main.jemaat-content{padding:16px}
    }

    /* ================= TOAST ================= */
    .toast-container{
      position:fixed;
      top:20px;
      right:20px;
      z-index:9999;
      max-width:360px;
    }

    @media(max-width:768px){
      .toast-container{
        left:12px;
        right:12px;
        top:12px;
        max-width:none;
      }
    }

    .toast{
      background:#fff;
      border-left:4px solid #4ECDC4;
      padding:14px 18px;
      margin-bottom:10px;
      border-radius:12px;
      box-shadow:0 10px 30px rgba(0,0,0,.15);
      display:flex;
      gap:10px;
      align-items:flex-start;
      animation:slideIn .25s ease;
      font-size:.9rem;
    }

    .toast.error{border-left-color:#FF6B6B}
    .toast.warning{border-left-color:#F4B400}

    .toast-close{
      background:none;
      border:none;
      font-size:1.2rem;
      cursor:pointer;
      margin-left:auto;
      color:#999;
    }

    @keyframes slideIn{
      from{transform:translateX(40px);opacity:0}
      to{transform:translateX(0);opacity:1}
    }
  </style>

  @stack('styles')
</head>

<body>

<!-- ================= MOBILE HEADER ================= -->
<header class="mobile-navbar d-lg-none">
  <div class="brand">
    <div class="logo-wrap">
      <img src="{{ asset('images/Logo_LG.png') }}"
           alt="Light of Generation"
           class="header-logo">
    </div>
    <span>Light of Generation</span>
  </div>

  <button class="menu-btn"
          data-bs-toggle="offcanvas"
          data-bs-target="#sidebarMobile">
    <i class="bi bi-list"></i>
  </button>
</header>

<!-- ================= MOBILE SIDEBAR ================= -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarMobile">
  <div class="offcanvas-body p-0">
    @include('components.sidebar')
  </div>
</div>

<!-- ================= DESKTOP LAYOUT ================= -->
<div class="jemaat-layout">

  <aside class="sidebar-wrapper d-none d-lg-block">
    @include('components.sidebar')
  </aside>

  <main class="jemaat-content">
    @yield('content')
  </main>

</div>

<!-- ================= TOAST CONTAINER (WAJIB) ================= -->
<div id="toastContainer" class="toast-container"></div>

<!-- ================= SWIPE OPEN SIDEBAR ================= -->
<script>
let startX=0;
document.addEventListener('touchstart',e=>{
  startX=e.touches[0].clientX;
});
document.addEventListener('touchend',e=>{
  const endX=e.changedTouches[0].clientX;
  if(startX<40 && endX-startX>80){
    const sidebar=document.getElementById('sidebarMobile');
    if(sidebar && window.bootstrap){
      new bootstrap.Offcanvas(sidebar).show();
    }
  }
});
</script>

@stack('scripts')
</body>
</html>
