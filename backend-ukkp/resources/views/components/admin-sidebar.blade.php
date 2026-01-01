<div class="admin-sidebar">

  {{-- BRAND --}}
  <div class="sidebar-brand">
    <img src="{{ asset('images/Logo_LG.png') }}" alt="Light of Generation" class="brand-logo-img" />
    <div class="brand-text">Light of Generation</div>
  </div>


  {{-- USER INFO: Avatar + Name + Role (Mobile Only) --}}
  <div class="sidebar-user-info d-lg-none">
    <div class="d-flex align-items-center gap-3">
      <div class="user-avatar">
        {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
      </div>
      <div class="user-details">
        <div class="user-name">{{ auth()->user()->nama }}</div>
        <div class="user-role">Administrator</div>
      </div>
    </div>
  </div>

  {{-- MAIN NAVIGATION --}}
  <nav class="sidebar-nav">
    <ul class="sidebar-menu">

      <li>
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <i class="bi bi-speedometer2"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li>
        <a href="{{ route('admin.khotbah.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.khotbah.*') ? 'active' : '' }}">
          <i class="bi bi-journal-text"></i>
          <span>Khotbah</span>
        </a>
      </li>

      <li>
        <a href="{{ route('admin.kesaksian.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.kesaksian.*') ? 'active' : '' }}">
          <i class="bi bi-chat-left-quote"></i>
          <span>Kesaksian</span>
        </a>
      </li>

      <li>
        <a href="{{ route('admin.users.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
          <i class="bi bi-people-fill"></i>
          <span>Pengguna</span>
        </a>
      </li>

    </ul>
  </nav>

  {{-- BOTTOM MENU: Profile + Logout --}}
  <div class="sidebar-bottom">
    <ul class="sidebar-menu">
      <li>
        <a href="{{ route('profile.show') }}"
           class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
          <i class="bi bi-person-circle"></i>
          <span>Profil</span>
        </a>
      </li>

      <li>
        <form action="{{ route('logout') }}" method="POST" class="w-100">
          @csrf
          <button type="submit" class="sidebar-link logout-link w-100 text-start">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
          </button>
        </form>
      </li>
    </ul>
  </div>

</div>

<style>
  /* ===== ADMIN SIDEBAR - MIRROR JEMAAT, PALETTE GELAP (HEADER) ===== */

.admin-sidebar {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: #ffffff;
  color: #2f3436;
  border-right: 1px solid rgba(0,0,0,0.06);
}

/* ===== BRAND ===== */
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

/* ===== USER INFO (Mobile Only) ===== */
.sidebar-user-info {
  padding: 14px 16px;
  background: rgba(0,0,0,0.02);
  border-bottom: 1px solid rgba(0,0,0,0.05);
}

.user-avatar {
  width: 46px;
  height: 46px;
  background: linear-gradient(135deg, #9CA3AF, #CBD5E1);
  color: #1f2937;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.05rem;
  font-weight: 700;
  flex-shrink: 0;
}

.user-details { flex: 1; min-width: 0; }
.user-name {
  font-size: 0.95rem;
  font-weight: 600;
  color: #111827;
  margin-bottom: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.user-role {
  font-size: 0.74rem;
  font-weight: 500;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.4px;
}

/* ===== NAVIGATION ===== */
.sidebar-nav {
  flex: 1;
  padding: 10px 0;
  overflow-y: auto;
}

.sidebar-menu {
  list-style: none;
  margin: 0;
  padding: 0 10px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.sidebar-menu li { margin-bottom: 2px; }

/* ===== SIDEBAR LINK ===== */
.sidebar-link {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 12px;
  border-radius: 10px;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.94rem;
  color: #2f3436;
  background: transparent;
  border: none;
  cursor: pointer;
  transition: all 0.16s ease;
  width: 100%;
}

.sidebar-link i {
  width: 22px;
  text-align: center;
  font-size: 1.12rem;
  flex-shrink: 0;
  color: #6b7280;
}

.sidebar-link span { flex: 1; }

/* Hover State */
.sidebar-link:hover {
  background: linear-gradient(135deg, #2F3E46, #354F52);
  color: #f8fafc;
}

.sidebar-link:hover i { color: #f8fafc; }

/* Active State */
.sidebar-link.active {
  background: linear-gradient(135deg, #2F3E46, #354F52);
  color: #ffffff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.12);
}

.sidebar-link.active i { color: #ffffff; }

/* ===== BOTTOM MENU ===== */
.sidebar-bottom {
  padding: 12px 0 14px;
  border-top: 1px solid rgba(0,0,0,0.05);
  background: rgba(0,0,0,0.02);
}

/* Logout Link */

.logout-link {
  color: #dc2626;
  font-weight: 600;
}

.logout-link i { color: #dc2626; }

.logout-link:hover {
  background: rgba(248,113,113,0.12);
  color: #b91c1c;
}

.logout-link:hover i { color: #b91c1c; }

/* ===== DESKTOP SPECIFIC ===== */
@media (min-width: 992px) {
  .sidebar-header { padding: 22px 16px; }
  .sidebar-nav { padding: 14px 0; }
  .sidebar-user-info { display: none; }
}

/* ===== MOBILE SPECIFIC ===== */
@media (max-width: 991px) {
  .sidebar-header { padding: 18px 16px; }
  .sidebar-link { padding: 13px 14px; font-size: 0.96rem; }
  .sidebar-link i { font-size: 1.18rem; }
  .sidebar-menu li { margin-bottom: 6px; }
}

/* ===== SCROLLBAR STYLING ===== */
.sidebar-nav::-webkit-scrollbar { width: 6px; }
.sidebar-nav::-webkit-scrollbar-track { background: transparent; }
.sidebar-nav::-webkit-scrollbar-thumb { background: rgba(203,213,225,0.5); border-radius: 10px; }
.sidebar-nav::-webkit-scrollbar-thumb:hover { background: rgba(226,232,240,0.9); }
</style>
