<div class="ukkp-sidebar">

  {{-- BRAND --}}
  <div class="d-flex align-items-center gap-3 mb-4 px-3 pt-3">
    <div class="logo-mark">✦</div>
    <!-- <div class="fw-bold fs-5">Light of Generation</div> -->
  </div>

  {{-- USER INFO --}}
  @auth
    <div class="d-flex align-items-center gap-3 mb-4 px-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center"
           style="width:42px;height:42px;
           background:linear-gradient(135deg,#FFD93D,#F39C12);
           font-weight:700;">
        {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
      </div>
      <div class="lh-sm">
        <div class="fw-semibold">{{ auth()->user()->nama }}</div>
        <small class="text-muted text-capitalize">{{ auth()->user()->role }}</small>
      </div>
    </div>
  @endauth

  {{-- NAVIGATION --}}
  <ul class="list-unstyled d-flex flex-column gap-1 px-2">

    <li>
      <a href="{{ route('jemaat.dashboard') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.dashboard') ? 'active' : '' }}">
        Dashboard
      </a>
    </li>

    <li>
      <a href="{{ route('khotbah.index') }}"
         class="sidebar-link {{ request()->routeIs('khotbah.*') ? 'active' : '' }}">
        Khotbah
      </a>
    </li>

    <li>
      <a href="{{ route('kesaksian.index') }}"
         class="sidebar-link {{ request()->routeIs('kesaksian.*') ? 'active' : '' }}">
        Kesaksian
      </a>
    </li>

    <li class="mt-3 px-3 text-uppercase small text-muted fw-semibold">
      Aktivitas Saya
    </li>

    <li>
      <a href="{{ route('jemaat.refleksi.index') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.refleksi.*') ? 'active' : '' }}">
        Refleksi
      </a>
    </li>

    <li>
      <a href="{{ route('jemaat.bookmarks.index') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.bookmarks.*') ? 'active' : '' }}">
        Tersimpan
      </a>
    </li>

    <li>
      <a href="{{ route('profile.show') }}"
         class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        Profil
      </a>
    </li>

    <li class="mt-3">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="sidebar-link text-danger w-100 text-start">
          Logout
        </button>
      </form>
    </li>

  </ul>
</div>

<style>
  .sidebar-link {
    display: block;
    padding: 12px 14px;
    border-radius: 12px;
    text-decoration: none;
    color: #2D3436;
    font-weight: 600;
  }

  .sidebar-link:hover {
    background: rgba(255,217,61,.18);
  }

  .sidebar-link.active {
    background: linear-gradient(
      135deg,
      rgba(255,217,61,.35),
      rgba(78,205,196,.25)
    );
  }

  .logo-mark {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #FFD93D, #F39C12);
    display: grid;
    place-items: center;
    font-weight: 800;
  }
</style>
