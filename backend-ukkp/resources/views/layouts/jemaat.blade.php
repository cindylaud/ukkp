<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Jemaat') - UKKP</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @stack('styles')
  <style>
    /* Light theme using UKKP palette */
    body.jemaat {
      background: linear-gradient(135deg, #FDFCF6 0%, #FFF8E5 50%, #F3FFFB 100%);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Poppins', sans-serif;
      color: #2D3436;
      min-height: 100vh;
      overflow-x: hidden; /* Hanya horizontal yang hidden */
      overflow-y: auto; /* Vertical tetap scroll */
    }
    .jemaat .navbar {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 217, 61, 0.25);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
      position: relative;
      z-index: 1050;
    }
    .jemaat .navbar-toggler {
      border: 2px solid rgba(45, 52, 54, 0.1);
      padding: 0.5rem 0.75rem;
      border-radius: 8px;
      transition: all 0.2s ease;
    }
    .jemaat .navbar-toggler:focus {
      box-shadow: 0 0 0 0.2rem rgba(255, 217, 61, 0.5);
      border-color: #FFD93D;
    }
    .jemaat .navbar-toggler:hover {
      background: rgba(255, 217, 61, 0.1);
      border-color: #FFD93D;
    }
    /* Back Button Container */
    .back-button-container {
      background: transparent;
      padding: 12px 0 0 0;
    }
    .btn-back {
      background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%);
      border: none;
      color: #2D3436;
      padding: 0.5rem 1.25rem;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 0.95rem;
      box-shadow: 0 4px 12px rgba(255, 217, 61, 0.3);
      transition: all 0.2s ease;
    }
    .btn-back:hover {
      background: linear-gradient(135deg, #F39C12 0%, #FFD93D 100%);
      transform: translateX(-3px);
      box-shadow: 0 6px 16px rgba(255, 217, 61, 0.4);
      color: #2D3436;
    }
    .btn-back:active {
      transform: translateX(-3px) scale(0.95);
    }
    .btn-back i {
      font-size: 1.1rem;
    }
    .jemaat .navbar-collapse {
      position: relative;
      z-index: 1060;
      transition: height 0.35s ease;
    }
    .jemaat .navbar-collapse.collapsing {
      height: 0;
      overflow: hidden;
      transition: height 0.35s ease;
    }
    .jemaat .navbar-collapse.show {
      height: auto;
    }
    @media (max-width: 991.98px) {
      .jemaat .navbar-collapse {
        background: rgba(255, 255, 255, 0.98);
        padding: 1rem;
        margin-top: 0.5rem;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
      }
      .jemaat .navbar-nav {
        gap: 0.5rem;
      }
      .jemaat .nav-link {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        transition: all 0.2s ease;
      }
      .jemaat .nav-link:hover {
        background: rgba(255, 217, 61, 0.1);
      }
    }
    .jemaat .navbar-brand {
      color: #2D3436;
    }
    .jemaat .navbar-brand .logo-mark {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: #2D3436;
      box-shadow: 0 4px 12px rgba(255, 217, 61, 0.35);
    }
    .jemaat .navbar-brand .logo-text {
      font-weig12px 32px ht: 700;
      letter-spacing: 0.3px;
      color: #2D3436;
    }
    .jemaat-main {
      max-width: 1200px;
      margin: 0 auto;
      padding: 24px 32px;
      overflow: visible;
      position: relative;
      z-index: 1;
    }
    .jemaat .card {
      background: #FFFFFF;
      border: 1px solid rgba(0, 0, 0, 0.04);
      border-radius: 18px;
      box-shadow: 0 10px 28px rgba(0, 0, 0, 0.06);
      color: #2D3436;
    }
    .jemaat .btn,
    .jemaat .form-control,
    .jemaat .form-select {
      border-radius: 12px;
    }
    .jemaat .form-control:focus,
    .jemaat .form-select:focus {
      border-color: #FFD93D;
      box-shadow: 0 0 0 0.2rem rgba(255, 217, 61, 0.25);
      background-color: #FFFFFF;
      color: #2D3436;
    }
    .jemaat .btn-primary,
    .jemaat .btn-ukkp {
      background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%);
      border: none;
      color: #2D3436;
      font-weight: 600;
    }
    .jemaat .btn-ukkp-secondary {
      background: linear-gradient(135deg, #FF6B9D 0%, #E74C3C 100%);
      border: none;
      color: #FFFFFF;
      font-weight: 600;
    }
    .jemaat .btn-outline-ukkp,
    .jemaat .btn-outline-secondary {
      border-color: rgba(0, 0, 0, 0.12);
      color: #2D3436;
      background: #FFFFFF;
    }
    .jemaat .btn-outline-ukkp:hover,
    .jemaat .btn-outline-secondary:hover {
      background: #FFD93D;
      border-color: #FFD93D;
      color: #2D3436;
    }
    .jemaat .badge {
      border-radius: 8px;
    }
  </style>
</head>
<body class="jemaat">
  <nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ auth()->check() ? route('jemaat.dashboard') : route('landing') }}">
        <span class="logo-mark">✦</span>
        <span class="logo-text">Light of Generation</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarJemaat" aria-controls="navbarJemaat" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarJemaat">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          @auth
            <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('jemaat.dashboard') ? 'active' : '' }}" href="{{ route('jemaat.dashboard') }}"><i class="bi bi-house"></i> Dashboard</a></li>
          @endauth
          <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('khotbah.*') ? 'active' : '' }}" href="{{ route('khotbah.index') }}"><i class="bi bi-book"></i> Khotbah</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('kesaksian.*') ? 'active' : '' }}" href="{{ route('kesaksian.index') }}"><i class="bi bi-heart"></i> Kesaksian</a></li>
          @auth
            <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}"><i class="bi bi-person"></i> Profil</a></li>
          @endauth
        </ul>
        <div class="d-flex align-items-center gap-3">
          @auth
            <a href="{{ route('profile.show') }}" class="text-decoration-none text-muted">
              <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;font-weight:700;background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%);color:#2D3436;box-shadow: 0 4px 12px rgba(255, 217, 61, 0.35);">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
              </div>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
              @csrf
              <button type="submit" class="btn btn-outline-ukkp btn-sm">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
              </button>
            </form>
          @endauth
          
          @guest
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
              <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </a>
          @endguest
        </div>
      </div>
    </div>
  </nav>

  <!-- Back Button - Di bawah navbar -->
  <div class="back-button-container">
    <div class="container-fluid" style="max-width: 1200px;">
      <button onclick="window.history.back()" class="btn btn-back" title="Kembali">
        <i class="bi bi-arrow-left me-2"></i>
        <span>Kembali</span>
      </button>
    </div>
  </div>

  <main class="jemaat-main">
    @yield('content')
  </main>

  <!-- Toast Notification Container -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
    <div id="liveToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center gap-2">
          <span class="toast-icon"></span>
          <span class="toast-message"></span>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  @stack('scripts')
  
  <script>
    // Global Toast Function
    window.showToast = function(message, type = 'success') {
      const toastEl = document.getElementById('liveToast');
      const toastIcon = toastEl.querySelector('.toast-icon');
      const toastMessage = toastEl.querySelector('.toast-message');
      const toastBody = toastEl.querySelector('.toast-body');
      
      // Reset classes
      toastEl.className = 'toast align-items-center border-0';
      
      // Set icon and style based on type
      const styles = {
        success: {
          icon: '✅',
          bg: 'linear-gradient(135deg, #4ECDC4 0%, rgba(78, 205, 196, 0.85) 100%)',
          shadow: '0 8px 20px rgba(78, 205, 196, 0.3)'
        },
        error: {
          icon: '❌',
          bg: 'linear-gradient(135deg, #FF6B9D 0%, rgba(255, 107, 157, 0.85) 100%)',
          shadow: '0 8px 20px rgba(255, 107, 157, 0.3)'
        },
        info: {
          icon: 'ℹ️',
          bg: 'linear-gradient(135deg, #FFD93D 0%, rgba(255, 217, 61, 0.85) 100%)',
          shadow: '0 8px 20px rgba(255, 217, 61, 0.3)'
        },
        warning: {
          icon: '⚠️',
          bg: 'linear-gradient(135deg, #6C5CE7 0%, rgba(108, 92, 231, 0.85) 100%)',
          shadow: '0 8px 20px rgba(108, 92, 231, 0.3)'
        }
      };
      
      const style = styles[type] || styles.success;
      toastIcon.textContent = style.icon;
      toastMessage.textContent = message;
      toastBody.style.background = style.bg;
      toastBody.style.color = '#FFFFFF';
      toastBody.style.fontWeight = '600';
      toastBody.style.padding = '1rem 1.25rem';
      toastBody.style.borderRadius = '12px';
      toastBody.style.boxShadow = style.shadow;
      
      const toast = new bootstrap.Toast(toastEl, {
        animation: true,
        autohide: true,
        delay: 3000
      });
      toast.show();
    };

    // Show Laravel session messages
    @if(session('success'))
      showToast('{{ session('success') }}', 'success');
    @endif
    
    @if(session('error'))
      showToast('{{ session('error') }}', 'error');
    @endif
    
    @if(session('info'))
      showToast('{{ session('info') }}', 'info');
    @endif
    
    @if(session('warning'))
      showToast('{{ session('warning') }}', 'warning');
    @endif

    // ============================================
    // ENSURE BOOTSTRAP COLLAPSE WORKS - Fix hamburger menu
    // ============================================
    // Wait for Bootstrap to be fully loaded
    const initNavbar = function() {
      const navbarToggler = document.querySelector('.navbar-toggler');
      const navbarCollapse = document.querySelector('#navbarJemaat');
      
      if (!navbarToggler || !navbarCollapse) {
        console.warn('⚠️ Navbar elements not found');
        return;
      }

      console.log('🔍 Initializing navbar...');
      
      // Coba gunakan Bootstrap Collapse jika tersedia
      if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
        try {
          // Cek apakah sudah punya instance
          let bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
          
          if (!bsCollapse) {
            // Buat instance baru
            bsCollapse = new bootstrap.Collapse(navbarCollapse, {
              toggle: false
            });
          }
          
          console.log('✅ Bootstrap Collapse ready');
        } catch (error) {
          console.error('❌ Bootstrap Collapse error:', error);
          // Fallback ke manual
          setupManualToggle(navbarToggler, navbarCollapse);
        }
      } else {
        console.warn('⚠️ Bootstrap not loaded, using manual toggle');
        setupManualToggle(navbarToggler, navbarCollapse);
      }
    };

    // Manual toggle fallback
    const setupManualToggle = function(toggler, collapse) {
      toggler.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isOpen = collapse.classList.contains('show');
        
        if (isOpen) {
          collapse.classList.remove('show');
          toggler.setAttribute('aria-expanded', 'false');
        } else {
          collapse.classList.add('show');
          toggler.setAttribute('aria-expanded', 'true');
        }
        
        console.log('🔄 Manual toggle:', !isOpen ? 'opened' : 'closed');
      });
      
      console.log('✅ Manual toggle setup complete');
    };

    // Initialize setelah DOM ready
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initNavbar);
    } else {
      // DOM sudah ready, jalankan langsung
      initNavbar();
    }

    // Fallback: retry setelah 500ms jika Bootstrap belum load
    setTimeout(function() {
      if (typeof bootstrap === 'undefined') {
        console.log('🔄 Retrying navbar init...');
        initNavbar();
      }
    }, 500);
  </script>
</body>
</html>
