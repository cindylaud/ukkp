<div class="ukkp-sidebar">

  {{-- BRAND --}}
  <div class="sidebar-brand">
    <img src="{{ asset('images/Logo_LG.png') }}" alt="Light of Generation" class="brand-logo-img" />
    <div class="brand-text">Light of Generation</div>
  </div>

  {{-- NAVIGATION --}}
  <ul class="sidebar-menu">

    <li>
      <a href="{{ route('jemaat.dashboard') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-fill"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li>
      <a href="{{ route('khotbah.index') }}"
         class="sidebar-link {{ request()->routeIs('khotbah.*') ? 'active' : '' }}">
        <i class="bi bi-journal-text"></i>
        <span>Khotbah</span>
      </a>
    </li>

    <li>
      <a href="{{ route('kesaksian.index') }}"
         class="sidebar-link {{ request()->routeIs('kesaksian.*') ? 'active' : '' }}">
        <i class="bi bi-chat-heart-fill"></i>
        <span>Kesaksian</span>
      </a>
    </li>

    <li class="sidebar-divider"></li>

    <li>
      <a href="{{ route('jemaat.refleksi.index') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.refleksi.*') ? 'active' : '' }}">
        <i class="bi bi-pen"></i>
        <span>Refleksi</span>
      </a>
    </li>

    <li>
      <a href="{{ route('jemaat.bookmarks.index') }}"
         class="sidebar-link {{ request()->routeIs('jemaat.bookmarks.*') ? 'active' : '' }}">
        <i class="bi bi-bookmark-fill"></i>
        <span>Tersimpan</span>
      </a>
    </li>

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
  /* ===== SIDEBAR FIX – FEEL LAMA, TIDAK KE KANAN ===== */
.ukkp-sidebar{
  display:flex;
  flex-direction:column;
  height:100%;
  overflow:hidden;
}

/* BRAND */
.sidebar-brand{
  text-align:center;
  padding:22px 16px 18px; /* ⬅️ LEBIH RINGKAS */
  border-bottom:1px solid #f0f0f0;
  margin-bottom:12px;
}

.brand-logo-img{
  width:64px; /* ⬅️ lebih kecil */
  height:auto;
  margin:0 auto 8px;
  display:block;
}

.brand-text{
  font-size:1rem;
  font-weight:800;
  color:#2D3436;
}

/* MENU */
.sidebar-menu{
  list-style:none;
  margin:0;
  padding:6px 8px;   /* ⬅️ INI KUNCI: JANGAN TERLALU BESAR */
  display:flex;
  flex-direction:column;
  gap:4px;
  flex:1;
}

/* LINK */
.sidebar-link{
  display:flex;
  align-items:center;
  gap:10px;
  padding:10px 12px; /* ⬅️ LEBIH NEMPEL */
  border-radius:10px;
  text-decoration:none;
  font-weight:600;
  font-size:.94rem;
  color:#2D3436;
  background:transparent;
  border:none;
  transition:.18s ease;
}

.sidebar-link i{
  width:20px;
  text-align:center;
  font-size:1.1rem;
  flex-shrink:0;
}

/* HOVER */
.sidebar-link:hover{
  background:rgba(255,217,61,.15);
}

/* ACTIVE */
.sidebar-link.active{
  background:linear-gradient(
    135deg,
    rgba(255,217,61,.28),
    rgba(78,205,196,.18)
  );
  box-shadow:0 2px 6px rgba(255,217,61,.18);
}

/* DIVIDER */
.sidebar-divider{
  height:1px;
  background:#f0f0f0;
  margin:6px 10px;
}

/* LOGOUT */
.sidebar-logout{
  margin-top:auto;
}

.logout-link{
  color:#DC2626;
}

.logout-link:hover{
  background:rgba(220,38,38,.08);
}

/* MOBILE */
@media (max-width:991px){
  .sidebar-brand{
    padding:20px 14px 16px;
  }

  .brand-logo-img{
    width:60px;
  }

  .sidebar-link{
    padding:11px 14px;
    font-size:.96rem;
  }
}

</style>