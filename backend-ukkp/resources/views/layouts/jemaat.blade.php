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
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm" style="border-bottom: 3px solid #FFD93D;">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('jemaat.dashboard') }}" style="color: #2D3436;">
        <span style="font-size: 1.5rem;">✨</span>
        <span style="background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Light of Generation</span>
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
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;font-weight:700;background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 100%);color:#fff;box-shadow: 0 2px 8px rgba(255, 217, 61, 0.4);">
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

  <main class="container py-4">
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
          bg: 'linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%)',
          shadow: '0 8px 24px rgba(78, 205, 196, 0.4)'
        },
        error: {
          icon: '❌',
          bg: 'linear-gradient(135deg, #FF6B9D 0%, #E74C3C 100%)',
          shadow: '0 8px 24px rgba(255, 107, 157, 0.4)'
        },
        info: {
          icon: 'ℹ️',
          bg: 'linear-gradient(135deg, #FFD93D 0%, #F39C12 100%)',
          shadow: '0 8px 24px rgba(255, 217, 61, 0.4)'
        },
        warning: {
          icon: '⚠️',
          bg: 'linear-gradient(135deg, #F39C12 0%, #E67E22 100%)',
          shadow: '0 8px 24px rgba(243, 156, 18, 0.4)'
        }
      };
      
      const style = styles[type] || styles.success;
      toastIcon.textContent = style.icon;
      toastMessage.textContent = message;
      toastBody.style.background = style.bg;
      toastBody.style.color = '#fff';
      toastBody.style.fontWeight = '500';
      toastBody.style.padding = '1rem 1.5rem';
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
