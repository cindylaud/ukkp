<div class="admin-sidebar">

  {{-- BRAND --}}
  <div class="sidebar-brand">
    <img src="{{ asset('images/Logo_LG.png') }}" class="brand-logo-img">
    <div class="brand-text">Light of Generation</div>
  </div>

  {{-- USER --}}
  <div class="sidebar-user-info">
    <div class="user-avatar">
      {{ strtoupper(substr(auth()->user()->nama,0,1)) }}
    </div>
    <div class="user-name">{{ auth()->user()->nama }}</div>
  </div>

  {{-- MENU --}}
  <ul class="sidebar-menu">

    <li>
      <a href="{{ route('admin.dashboard') }}"
         class="sidebar-link {{ request()->routeIs('admin.dashboard')?'active':'' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.khotbah.index') }}"
         class="sidebar-link {{ request()->routeIs('admin.khotbah.*')?'active':'' }}">
        <i class="bi bi-journal-text"></i>
        <span>Khotbah</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.kesaksian.index') }}"
         class="sidebar-link {{ request()->routeIs('admin.kesaksian.*')?'active':'' }}">
        <i class="bi bi-chat-left-quote"></i>
        <span>Kesaksian</span>
      </a>
    </li>

    <li>
      <a href="{{ route('admin.users.index') }}"
         class="sidebar-link {{ request()->routeIs('admin.users.*')?'active':'' }}">
        <i class="bi bi-people-fill"></i>
        <span>Pengguna</span>
      </a>
    </li>

    <li class="sidebar-footer-spacer"></li>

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
.admin-sidebar{
  display:flex;
  flex-direction:column;
  height:100%;
}

/* BRAND */
.sidebar-brand{
  text-align:center;
  padding:22px 16px 18px;
  border-bottom:1px solid #f0f0f0;
}

.brand-logo-img{
  width:64px;
  margin:0 auto 8px;
  display:block;
}

.brand-text{
  font-weight:800;
  font-size:1rem;
}

/* USER */
.sidebar-user-info{
  text-align:center;
  padding:14px 16px;
  border-bottom:1px solid #f0f0f0;
}

.user-avatar{
  width:48px;
  height:48px;
  border-radius:50%;
  background:#CBD5E1;
  display:grid;
  place-items:center;
  font-weight:700;
  margin:0 auto 6px;
}

.user-name{
  font-weight:600;
  font-size:.95rem;
}

/* MENU */
.sidebar-menu{
  list-style:none;
  padding:6px 10px;
  margin:0;
  display:flex;
  flex-direction:column;
  gap:4px;
  flex:1;
}

.sidebar-link{
  display:flex;
  align-items:center;
  gap:10px;
  padding:10px 12px;
  border-radius:10px;
  font-weight:600;
  font-size:.94rem;
  color:#2D3436;
  text-decoration:none;
}

.sidebar-link:hover{
  background:rgba(47,62,70,.08);
}

.sidebar-link.active{
  background:linear-gradient(135deg,#2F3E46,#354F52);
  color:#fff;
}

/* FOOTER */
.sidebar-footer-spacer{
  margin-top:auto;
  height:1px;
  background:#f0f0f0;
}

.logout-link{
  color:#DC2626;
}
</style>
