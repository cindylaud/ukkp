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
    }
    .jemaat .navbar {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 217, 61, 0.25);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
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
      font-weight: 700;
      letter-spacing: 0.3px;
      color: #2D3436;
    }
    .jemaat-main {
      max-width: 1200px;
      margin: 0 auto;
      padding: 24px 32px;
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
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('jemaat.dashboard') }}">
        <span class="logo-mark">✦</span>
        <span class="logo-text">Light of Generation</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarJemaat" aria-controls="navbarJemaat" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarJemaat">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('jemaat.dashboard') ? 'active' : '' }}" href="{{ route('jemaat.dashboard') }}">🏠 Dashboard</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('khotbah.*') ? 'active' : '' }}" href="{{ route('khotbah.index') }}">📖 Khotbah</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('kesaksian.*') ? 'active' : '' }}" href="{{ route('kesaksian.index') }}">💖 Kesaksian</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}">👤 Profile</a></li>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <a href="{{ route('profile.show') }}" class="text-decoration-none text-muted">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;font-weight:700;background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%);color:#2D3436;box-shadow: 0 4px 12px rgba(255, 217, 61, 0.35);">
              {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
          </a>
          <form action="{{ route('logout') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-outline-ukkp btn-sm">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
              </svg>
              Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </nav>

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
  </script>
</body>
</html>
