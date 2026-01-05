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
    /* ========== JEMAAT DESIGN SYSTEM - MODERN CARD EDITION ========== */
    :root {
      /* Golden Warm Yellow System */
      --jemaat-primary: #F4C430;
      --jemaat-primary-dark: #D4A500;
      --jemaat-primary-soft: #FFF4CC;
      --jemaat-primary-gradient: linear-gradient(135deg, #F4C430, #FFD700);

      /* Background & Surface */
      --jemaat-bg: #FDFCF6;
      --jemaat-surface: #FFFFFF;
      --jemaat-surface-warm: #FFFDF6;
      --jemaat-surface-hover: #FFFEF9;
      
      /* Accent Colors */
      --jemaat-accent: #4ECDC4;
      --jemaat-accent-soft: #E0F7F6;
      --jemaat-danger: #EF4444;
      --jemaat-success: #10B981;
      --jemaat-warning: #F59E0B;
      --jemaat-purple: #8B5CF6;

      /* Text Colors */
      --jemaat-text-main: #2D3436;
      --jemaat-text-muted: #6B7280;
      --jemaat-text-light: #9CA3AF;

      /* Border & Shadow */
      --jemaat-border: #E5E7EB;
      --jemaat-border-soft: #F3F4F6;
      --jemaat-border-light: rgba(0, 0, 0, 0.06);
      
      /* Border Radius - UPGRADED */
      --jemaat-radius-sm: 8px;
      --jemaat-radius-md: 12px;
      --jemaat-radius-lg: 16px;
      --jemaat-radius-xl: 20px;
      --jemaat-radius-card: 16px; /* Standard card radius */

      /* Shadows - UPGRADED with depth */
      --jemaat-shadow-xs: 0 1px 3px rgba(0,0,0,.04);
      --jemaat-shadow-sm: 0 2px 8px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.03);
      --jemaat-shadow-md: 0 8px 24px rgba(0,0,0,.08), 0 2px 6px rgba(0,0,0,.04);
      --jemaat-shadow-lg: 0 14px 36px rgba(0,0,0,.12), 0 4px 12px rgba(0,0,0,.06);
      --jemaat-shadow-xl: 0 20px 48px rgba(0,0,0,.15), 0 8px 16px rgba(0,0,0,.08);
      --jemaat-shadow-primary: 0 8px 24px rgba(244,196,48,.15);
      --jemaat-shadow-card: 0 8px 24px rgba(0,0,0,.08), 0 2px 6px rgba(0,0,0,.04);
      --jemaat-shadow-card-hover: 0 14px 36px rgba(0,0,0,.12), 0 4px 12px rgba(0,0,0,.06);

      /* Layout */
      --header-height: 64px;
      --content-max-width: 1200px;

      /* Legacy compatibility */
      --radius-sm: var(--jemaat-radius-sm);
      --radius-md: var(--jemaat-radius-md);
      --radius-lg: var(--jemaat-radius-lg);
      --radius-xl: var(--jemaat-radius-xl);
      --shadow-xs: var(--jemaat-shadow-xs);
      --shadow-sm: var(--jemaat-shadow-sm);
      --shadow-md: var(--jemaat-shadow-md);
      --shadow-lg: var(--jemaat-shadow-lg);
      --ukkp-primary: var(--jemaat-primary);
      --ukkp-secondary: #FF6B9D;
      --ukkp-accent: var(--jemaat-accent);
      --ukkp-dark: var(--jemaat-text-main);
      --ukkp-light: var(--jemaat-bg);
      --border: var(--jemaat-border);
    }

    /* ========== BASE CARD SYSTEM ========== */
    .jemaat-card {
      background: var(--jemaat-surface);
      border-radius: var(--jemaat-radius-card);
      border: 1px solid var(--jemaat-border-light);
      box-shadow: var(--jemaat-shadow-card);
      position: relative;
      overflow: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .jemaat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--jemaat-primary), #FFE9A8);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .jemaat-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--jemaat-shadow-card-hover);
      border-color: rgba(244, 196, 48, 0.15);
    }

    .jemaat-card:hover::before {
      opacity: 1;
    }

    /* Card with left accent */
    .jemaat-card-accent-left {
      border-left: 4px solid var(--jemaat-primary);
    }

    /* Card with gradient background */
    .jemaat-card-gradient {
      background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
    }

    /* Card hover clickable */
    .jemaat-card-clickable {
      cursor: pointer;
    }

    .jemaat-card-clickable:active {
      transform: translateY(0);
    }

    body {
      margin: 0;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
      background: var(--jemaat-bg);
      color: var(--jemaat-text-main);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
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
