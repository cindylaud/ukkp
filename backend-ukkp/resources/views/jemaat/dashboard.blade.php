@extends('layouts.jemaat')

@section('title', 'Dashboard Jemaat')

@section('content')
@php
  $khotbahTotal = $totalKhotbah ?? 0;
  $khotbahSelesai = $khotbahSelesai ?? 0;
  $khotbahBelum = max($khotbahTotal - $khotbahSelesai, 0);
@endphp

<div class="dashboard-wrapper">
  <div class="brand-header">
    <div class="d-flex align-items-center gap-3">
      <div class="brand-icon">
        <i class="bi bi-stars"></i>
      </div>
      <div>
        <div class="brand-kicker">Dashboard Jemaat</div>
        <h1 class="brand-title">Light of Generation</h1>
        <p class="brand-subtitle">Menjadi terang bagi generasi ini</p>
      </div>
    </div>
    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('logout') }}" class="btn btn-outline-dark btn-sm logout-btn"
         onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
      </form>
    </div>
  </div>

  <div class="welcome-card">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
      <div>
        <p class="eyebrow-text">Hari baru, kasih-Nya sama</p>
        <h3 class="welcome-title">Selamat datang, {{ Auth::user()->nama ?? 'Jemaat' }}</h3>
        <p class="welcome-desc">Mari luangkan waktu hari ini untuk merenungkan Firman Tuhan dan bertumbuh dalam iman bersama.</p>
      </div>
      <div class="mini-highlights">
        <div class="mini-pill">
          <span class="dot primary"></span> Khotbah terbaru siap dibaca
        </div>
        <div class="mini-pill">
          <span class="dot accent"></span> Kesaksian hangat dari jemaat
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 stat-row">
    <div class="col-lg-4 col-md-6">
      <div class="stat-card">
        <div class="stat-icon icon-primary"><i class="bi bi-book"></i></div>
        <div>
          <p class="stat-label">Khotbah Belum Dibaca</p>
          <h2 class="stat-number">{{ $khotbahBelum }}</h2>
          <p class="stat-sub">Firman yang menunggumu hari ini</p>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6">
      <div class="stat-card">
        <div class="stat-icon icon-accent"><i class="bi bi-check-circle"></i></div>
        <div>
          <p class="stat-label">Khotbah Sudah Dibaca</p>
          <h2 class="stat-number">{{ $khotbahSelesai }}</h2>
          <p class="stat-sub">Langkah iman yang sudah kamu jalani</p>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-6">
      <div class="stat-card">
        <div class="stat-icon icon-secondary"><i class="bi bi-heart"></i></div>
        <div>
          <p class="stat-label">Kesaksian Dibagikan</p>
          <h2 class="stat-number">{{ $myKesaksian ?? 0 }}</h2>
          <p class="stat-sub">Berkat yang kamu bagikan ke sesama</p>
        </div>
      </div>
    </div>
  </div>

  <div class="card surface-card mt-4">
    <div class="card-body">
      <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
          <p class="section-kicker mb-1">Akses cepat</p>
          <h5 class="section-title mb-0">Menu Utama</h5>
        </div>
      </div>
      <div class="row row-cols-1 row-cols-sm-2 g-3">
        <div class="col">
          <a href="{{ route('khotbah.index') }}" class="feature-card">
            <div class="feature-icon icon-primary"><i class="bi bi-journal-text"></i></div>
            <div>
              <h6 class="feature-title">Khotbah</h6>
              <p class="feature-desc">Renungkan Firman Tuhan</p>
            </div>
          </a>
        </div>
        <div class="col">
          @if(Route::has('kesaksian.index'))
            <a href="{{ route('kesaksian.index') }}" class="feature-card">
              <div class="feature-icon icon-secondary"><i class="bi bi-chat-heart"></i></div>
              <div>
                <h6 class="feature-title">Kesaksian</h6>
                <p class="feature-desc">Bagikan kisah imanmu</p>
              </div>
            </a>
          @endif
        </div>
        <div class="col">
          @if(Route::has('kesaksian.create'))
            <a href="{{ route('kesaksian.create') }}" class="feature-card">
              <div class="feature-icon icon-accent"><i class="bi bi-pencil-square"></i></div>
              <div>
                <h6 class="feature-title">Tulis</h6>
                <p class="feature-desc">Cerita iman hari ini</p>
              </div>
            </a>
          @endif
        </div>
        <div class="col">
          @if(Route::has('profile.show'))
            <a href="{{ route('profile.show') }}" class="feature-card">
              <div class="feature-icon icon-purple"><i class="bi bi-person"></i></div>
              <div>
                <h6 class="feature-title">Profil</h6>
                <p class="feature-desc">Akun & perjalanan rohanimu</p>
              </div>
            </a>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 mt-4">
    <div class="col-lg-6">
      <div class="card surface-card h-100">
        <div class="card-header surface-header d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2">
            <div class="header-icon icon-primary subtle-bg"><i class="bi bi-book"></i></div>
            <div>
              <h5 class="section-title mb-0">Khotbah Terbaru</h5>
              <p class="section-sub mb-0">Firman yang baru dipublikasikan</p>
            </div>
          </div>
          <a href="{{ route('khotbah.index') }}" class="btn btn-ghost">Lihat Semua</a>
        </div>
        <div class="list-group list-group-flush">
          @forelse(($latestKhotbah ?? []) as $k)
            <a href="{{ route('khotbah.show', $k) }}" class="list-group-item list-group-item-action list-item-clean">
              <div class="d-flex w-100 justify-content-between mb-1">
                <h6 class="item-title mb-0">{{ $k->judul }}</h6>
                <small class="item-meta">{{ $k->tanggal_khotbah ? $k->tanggal_khotbah->format('d M Y') : '' }}</small>
              </div>
              <div class="d-flex flex-wrap gap-2 align-items-center">
                <small class="item-meta">{{ $k->nama_pengkhotbah }}</small>
                @foreach($k->topiks->take(2) as $t)
                  <span class="pill">{{ $t->nama_topik }}</span>
                @endforeach
              </div>
            </a>
          @empty
            <div class="list-group-item text-center py-4 list-empty">
              <i class="bi bi-book" aria-hidden="true"></i>
              <p class="mb-0">Belum ada khotbah. Nantikan segera!</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card surface-card h-100">
        <div class="card-header surface-header d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2">
            <div class="header-icon icon-secondary subtle-bg"><i class="bi bi-heart"></i></div>
            <div>
              <h5 class="section-title mb-0">Kesaksian Populer</h5>
              <p class="section-sub mb-0">Kisah iman yang menginspirasi</p>
            </div>
          </div>
          <a href="{{ route('kesaksian.index') }}" class="btn btn-ghost">Lihat Semua</a>
        </div>
        <div class="list-group list-group-flush">
          @forelse(($popularKesaksian ?? []) as $s)
            <div class="list-group-item list-item-clean">
              <div class="d-flex w-100 justify-content-between mb-1">
                <h6 class="item-title mb-0">{{ $s->judul ?? 'Kesaksian' }}</h6>
                <small class="item-meta">oleh {{ $s->user->nama ?? 'Anonim' }}</small>
              </div>
              <div class="d-flex gap-3 align-items-center small">
                <span class="item-meta"><i class="bi bi-heart-fill me-1 text-secondary"></i>{{ $s->likes_count }} suka</span>
              </div>
            </div>
          @empty
            <div class="list-group-item text-center py-4 list-empty">
              <i class="bi bi-heart" aria-hidden="true"></i>
              <p class="mb-0">Belum ada kesaksian. Jadilah yang pertama!</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <div class="card surface-card mt-4 mb-3">
    <div class="card-header surface-header d-flex align-items-center gap-2">
      <div class="header-icon icon-purple subtle-bg"><i class="bi bi-clock-history"></i></div>
      <div>
        <h5 class="section-title mb-0">Aktivitas Terbaru</h5>
        <p class="section-sub mb-0">Jejak perjalanan imanmu</p>
      </div>
    </div>
    <div class="list-group list-group-flush">
      @forelse(($recentActivities ?? []) as $a)
        @php
          $url = '#';
          if (isset($a['khotbah'])) {
            $url = route('khotbah.show', $a['khotbah']);
          } elseif (isset($a['kesaksian']) && \Illuminate\Support\Facades\Route::has('kesaksian.show')) {
            $url = route('kesaksian.show', $a['kesaksian']);
          }
        @endphp
        <a href="{{ $url }}" class="list-group-item list-group-item-action list-item-clean">
          <div class="d-flex w-100 justify-content-between">
            <span class="item-text">
              @switch($a['type'])
                @case('refleksi') <i class="bi bi-pen me-1 text-purple"></i> @break
                @case('like') <i class="bi bi-heart-fill me-1 text-secondary"></i> @break
                @case('like_kesaksian') <i class="bi bi-heart-fill me-1 text-secondary"></i> @break
                @case('bookmark') <i class="bi bi-bookmark-fill me-1 text-primary"></i> @break
                @case('done') <i class="bi bi-check-circle-fill me-1 text-accent"></i> @break
                @case('start') <i class="bi bi-play-circle-fill me-1 text-dark"></i> @break
                @case('report_kesaksian') <i class="bi bi-flag-fill me-1 text-dark"></i> @break
                @case('save_kesaksian') <i class="bi bi-bookmark-fill me-1 text-primary"></i> @break
                @default <i class="bi bi-dot me-1 text-dark"></i>
              @endswitch
              {{ $a['title'] }}
              @if(isset($a['khotbah']))
                <strong>{{ $a['khotbah']->judul }}</strong>
              @elseif(isset($a['kesaksian']))
                <strong>{{ $a['kesaksian']->judul ?? 'Kesaksian' }}</strong>
              @endif
            </span>
            <small class="item-meta">{{ optional($a['created_at'])->diffForHumans() }}</small>
          </div>
        </a>
      @empty
        <div class="list-group-item text-center py-4 list-empty">
          <i class="bi bi-clock-history" aria-hidden="true"></i>
          <p class="mb-0">Belum ada aktivitas. Mulai jelajahi!</p>
        </div>
      @endforelse
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  :root {
    --primary: #FFD93D;
    --secondary: #FF6B9D;
    --accent: #4ECDC4;
    --purple: #6C5CE7;
    --dark: #2D3436;
    --light: #F8F9FA;
    --muted: #6B7280;
  }

  .dashboard-wrapper {
    background: var(--light);
    padding: 12px;
    overflow: visible;
    position: relative;
  }

  .brand-header {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 18px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
  }

  .brand-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(255, 217, 61, 0.4) 0%, rgba(108, 92, 231, 0.4) 100%);
    display: grid;
    place-items: center;
    color: var(--dark);
    font-size: 1.4rem;
  }

  .brand-kicker {
    color: var(--muted);
    letter-spacing: 0.04em;
    font-size: 0.85rem;
    text-transform: uppercase;
    margin-bottom: 2px;
  }

  .brand-title {
    margin: 0;
    color: var(--dark);
    font-weight: 800;
    font-size: 1.6rem;
  }

  .brand-subtitle {
    margin: 2px 0 0;
    color: var(--muted);
    font-size: 0.95rem;
  }

  .logout-btn {
    border-color: #dfe6e9;
    color: var(--dark);
    font-weight: 600;
    padding: 0.35rem 0.9rem;
    border-radius: 10px;
    background: #fff;
  }

  .welcome-card {
    margin-top: 18px;
    background: linear-gradient(135deg, #fffaf0 0%, rgba(255, 217, 61, 0.18) 100%);
    border: 1px solid rgba(255, 217, 61, 0.35);
    border-radius: 18px;
    padding: 22px 24px;
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.04);
  }

  .eyebrow-text {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--muted);
    margin-bottom: 6px;
  }

  .welcome-title {
    color: var(--dark);
    font-weight: 800;
    margin: 0 0 6px;
  }

  .welcome-desc {
    color: #4b5563;
    margin: 0;
    max-width: 680px;
    line-height: 1.6;
  }

  .mini-highlights {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .mini-pill {
    background: #fff;
    border: 1px solid #e9ecef;
    padding: 10px 12px;
    border-radius: 12px;
    color: var(--dark);
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.04);
  }

  .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
  }

  .dot.primary { background: var(--primary); }
  .dot.secondary { background: var(--secondary); }
  .dot.accent { background: var(--accent); }
  .dot.purple { background: var(--purple); }

  .stat-row { margin-top: 18px; }

  .stat-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    padding: 16px;
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 12px;
    align-items: center;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
  }

  .stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    font-size: 1.4rem;
    color: var(--dark);
    background: #f1f3f5;
  }

  .icon-primary { color: var(--dark); }
  .icon-secondary { color: var(--secondary); }
  .icon-accent { color: var(--accent); }
  .icon-purple { color: var(--purple); }

  .stat-label {
    margin: 0;
    color: var(--muted);
    font-weight: 600;
    font-size: 0.95rem;
  }

  .stat-number {
    margin: 2px 0;
    font-weight: 800;
    color: var(--dark);
    font-size: 2rem;
    line-height: 1.2;
  }

  .stat-sub {
    margin: 0;
    color: #4b5563;
    font-size: 0.92rem;
  }

  .surface-card {
    border: 1px solid #e9ecef;
    border-radius: 16px;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.05);
  }

  .surface-header {
    background: #fff;
    border-bottom: 1px solid #f0f0f0;
    padding: 14px 16px;
  }

  .section-kicker {
    color: var(--muted);
    letter-spacing: 0.04em;
    text-transform: uppercase;
    font-size: 0.8rem;
  }

  .section-title {
    color: var(--dark);
    font-weight: 750;
    font-size: 1rem;
  }

  .section-sub {
    color: var(--muted);
    font-size: 0.9rem;
  }

  .feature-card {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 12px;
    align-items: center;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 14px;
    padding: 14px;
    text-decoration: none;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    color: inherit;
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.04);
  }

  .feature-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.07);
  }

  .feature-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    line-height: 1;
    width: auto;
    height: auto;
    background: transparent;
    padding: 0;
  }

  .feature-title {
    margin: 0;
    color: var(--dark);
    font-weight: 700;
  }

  .feature-desc {
    margin: 2px 0 0;
    color: #4b5563;
    font-size: 0.9rem;
  }

  .header-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 1rem;
  }

  .subtle-bg {
    background: #f4f6fb;
  }

  .btn-ghost {
    border: 1px solid #e9ecef;
    background: #fff;
    color: var(--dark);
    padding: 6px 12px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.9rem;
  }

  .list-item-clean {
    border-color: #f3f4f6;
    padding: 14px 16px;
  }

  .item-title {
    color: var(--dark);
    font-weight: 700;
    font-size: 0.95rem;
  }

  .item-meta {
    color: var(--muted);
    font-size: 0.85rem;
  }

  .item-text { color: var(--dark); font-size: 0.92rem; }

  .pill {
    background: #f1f5f9;
    color: var(--dark);
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 0.78rem;
    border: 1px solid #e2e8f0;
  }

  .list-empty {
    color: var(--muted);
  }

  .list-empty i {
    font-size: 1.8rem;
    color: #dfe4ea;
  }

  .text-primary { color: var(--primary) !important; }
  .text-secondary { color: var(--secondary) !important; }
  .text-accent { color: var(--accent) !important; }
  .text-purple { color: var(--purple) !important; }
  .text-dark { color: var(--dark) !important; }

  @media (max-width: 992px) {
    .brand-header { flex-direction: column; align-items: flex-start; }
    .welcome-card { padding: 18px; }
  }

  @media (max-width: 768px) {
    .dashboard-wrapper { padding: 8px; }
    .row { margin-right: 0; margin-left: 0; }
    .feature-card { grid-template-columns: 1fr; text-align: left; }
  }
</style>
@endpush
