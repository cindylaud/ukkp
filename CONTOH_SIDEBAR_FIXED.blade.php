<div class="ukkp-sidebar">

  {{-- BRAND --}}
  <div class="sidebar-brand">
    <img src="{{ asset('images/Logo_LG.png') }}" alt="Light of Generation" class="brand-logo-img" />
    <div class="brand-text">Light of Generation</div>
  </div>

  {{-- NAVIGATION --}}
  <ul class="sidebar-menu">

    {{-- DASHBOARD --}}
    <li>
      <a href="{{ route('jemaat.dashboard') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-fill"></i>
        <span>Dashboard</span>
      </a>
    </li>

    {{-- KHOTBAH --}}
    <li>
      <a href="{{ route('khotbah.index') }}"
         class="sidebar-link {{ request()->routeIs('khotbah.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i>
        <span>Khotbah</span>
      </a>
    </li>

    {{-- KESAKSIAN --}}
    <li>
      <a href="{{ route('kesaksian.index') }}"
         class="sidebar-link {{ request()->routeIs('kesaksian.*') ? 'active' : '' }}">
        <i class="bi bi-chat-heart-fill"></i>
        <span>Kesaksian</span>
      </a>
    </li>

    {{-- DIVIDER --}}
    <li class="sidebar-divider"></li>

    {{-- REFLEKSI --}}
    <li>
      <a href="{{ route('jemaat.refleksi.index') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.refleksi.*') ? 'active' : '' }}">
        <i class="bi bi-pen"></i>
        <span>Refleksi</span>
      </a>
    </li>

    {{-- TERSIMPAN --}}
    <li>
      <a href="{{ route('jemaat.bookmarks.index') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.bookmarks.*') ? 'active' : '' }}">
        <i class="bi bi-bookmark-fill"></i>
        <span>Tersimpan</span>
      </a>
    </li>

    {{-- PROFIL --}}
    <li>
      <a href="{{ route('profile.show') }}"
         class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <i class="bi bi-person-circle"></i>
        <span>Profil</span>
      </a>
    </li>

    {{-- LOGOUT --}}
    <li class="sidebar-logout">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="sidebar-link logout-link w-100 text-start">
          <i class="bi bi-box-arrow-right"></i>
          <span>Logout</span>
        </button>
      </form>
    </li>

  </ul>
</div>

<style>
  /* ===== SIDEBAR STYLING FIX – ACTIVE vs HOVER JELAS ===== */

  .ukkp-sidebar {
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
  }

  /* ===== BRAND SECTION ===== */
  .sidebar-brand {
    text-align: center;
    padding: 22px 16px 18px;
    border-bottom: 1px solid #f0f0f0;
    margin-bottom: 12px;
  }

  .brand-logo-img {
    width: 64px;
    height: auto;
    margin: 0 auto 8px;
    display: block;
  }

  .brand-text {
    font-size: 1rem;
    font-weight: 800;
    color: #2D3436;
  }

  /* ===== MENU SECTION ===== */
  .sidebar-menu {
    list-style: none;
    margin: 0;
    padding: 6px 8px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
  }

  /* ===== LINK - BASE STATE ===== */
  .sidebar-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.94rem;
    color: #374151;
    background: transparent;
    border: none;
    cursor: pointer;
    transition: background-color 0.2s ease, color 0.2s ease;
  }

  .sidebar-link i {
    width: 20px;
    text-align: center;
    font-size: 1.1rem;
    flex-shrink: 0;
    color: inherit;
    transition: color 0.2s ease;
  }

  /* ===== HOVER - LIGHT BACKGROUND (BUKAN ACTIVE) ===== */
  .sidebar-link:hover:not(.active) {
    background: rgba(47, 62, 70, 0.08);
    color: #2F3E46;
  }

  /* ===== ACTIVE - SOLID GRADIENT BACKGROUND ===== */
  .sidebar-link.active {
    background: linear-gradient(135deg, #2F3E46, #354F52);
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(47, 62, 70, 0.15);
  }

  .sidebar-link.active i {
    color: #ffffff;
  }

  /* ===== DIVIDER ===== */
  .sidebar-divider {
    height: 1px;
    background: #f0f0f0;
    margin: 6px 10px;
  }

  /* ===== LOGOUT SECTION ===== */
  .sidebar-logout {
    margin-top: auto;
  }

  .logout-link {
    color: #DC2626 !important;
    font-weight: 500;
  }

  .logout-link:hover {
    background: rgba(220, 38, 38, 0.08) !important;
    color: #DC2626 !important;
  }

  /* ===== MOBILE RESPONSIVE ===== */
  @media (max-width: 991px) {
    .sidebar-brand {
      padding: 20px 14px 16px;
    }

    .brand-logo-img {
      width: 60px;
    }

    .sidebar-link {
      padding: 11px 14px;
      font-size: 0.96rem;
    }
  }
</style>
