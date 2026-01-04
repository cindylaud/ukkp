@extends('layouts.jemaat')

@section('title', 'Dashboard Jemaat')

@section('content')
@php
  $khotbahTotal = $totalKhotbah ?? 0;
  $khotbahSelesai = $khotbahSelesai ?? 0;
  $khotbahBelum = max($khotbahTotal - $khotbahSelesai, 0);
@endphp



<div class="dashboard-wrapper">

  {{-- Sambutan --}}
  <div class="welcome-card">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
      <div>
        <h3 class="welcome-title">Selamat datang, {{ Auth::user()->nama ?? 'Jemaat' }}</h3>
        <p class="welcome-desc">
          Mari luangkan waktu hari ini untuk merenungkan Firman Tuhan dan bertumbuh dalam iman.
        </p>
      </div>
    </div>
  </div>

  {{-- Statistik --}}
  <div class="row g-3 stat-row">
    <div class="col-lg-4 col-md-6">
      <div class="stat-card">
        <div class="stat-content">
          <p class="stat-label">Khotbah Belum Dibaca</p>
          <h2 class="stat-number">{{ $khotbahBelum }}</h2>
          <a href="{{ route('khotbah.index') }}?status=unread" class="stat-action">
            Lihat <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="stat-card">
        <div class="stat-content">
          <p class="stat-label">Khotbah Sudah Dibaca</p>
          <h2 class="stat-number">{{ $khotbahSelesai }}</h2>
          <a href="{{ route('khotbah.index') }}?status=read" class="stat-action">
            Lihat <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="stat-card">
        <div class="stat-content">
          <p class="stat-label">Kesaksian Dibagikan</p>
          <h2 class="stat-number">{{ $myKesaksian ?? 0 }}</h2>
          <a href="{{ route('kesaksian.index') }}?author=me" class="stat-action">
            Lihat <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- Menu Utama --}}
  <div class="card surface-card mt-4">
    <div class="card-body">
      <div class="mb-3">
        <h5 class="section-title mb-0">Menu Utama</h5>
      </div>

      <div class="menu-grid">
        <a href="{{ route('khotbah.index') }}" class="menu-item">
          <div class="menu-icon">📖</div>
          <h6 class="menu-title">Khotbah</h6>
          <p class="menu-desc">Renungkan Firman</p>
        </a>

        @if(Route::has('kesaksian.index'))
          <a href="{{ route('kesaksian.index') }}" class="menu-item">
            <div class="menu-icon">💬</div>
            <h6 class="menu-title">Kesaksian</h6>
            <p class="menu-desc">Kisah iman</p>
          </a>
        @endif

        @if(Route::has('kesaksian.create'))
          <a href="{{ route('kesaksian.create') }}" class="menu-item">
            <div class="menu-icon">✍️</div>
            <h6 class="menu-title">Tulis</h6>
            <p class="menu-desc">Bagikan cerita</p>
          </a>
        @endif

        @if(Route::has('profile.show'))
          <a href="{{ route('profile.show') }}" class="menu-item">
            <div class="menu-icon">👤</div>
            <h6 class="menu-title">Profil</h6>
            <p class="menu-desc">Akun saya</p>
          </a>
        @endif
      </div>
    </div>
  </div>

  {{-- Khotbah Populer & Kesaksian Terbaru --}}
  <div class="row g-3 mt-4">
    <div class="col-lg-6">
      <div class="card surface-card h-100">
        <div class="card-header surface-header d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2 min-w-0">
            <div class="min-w-0">
              <h5 class="section-title mb-0">Khotbah Populer</h5>
            </div>
          </div>
        </div>

        <div class="list-group list-group-flush">
          @forelse(($popularKhotbah ?? []) as $k)
            <a href="{{ route('khotbah.show', $k) }}" class="list-group-item list-group-item-action list-item-clean">
              <div class="d-flex w-100 justify-content-between mb-1 gap-2">
                <h6 class="item-title khotbah-title mb-0">
                  {{ $k->judul }}
                </h6>

                <small class="item-meta flex-shrink-0">
                  {{ $k->tanggal_khotbah ? $k->tanggal_khotbah->format('d M Y') : '' }}
                </small>
              </div>

              <div class="d-flex flex-wrap gap-2 align-items-center">
                <small class="item-meta">{{ $k->nama_pengkhotbah }}</small>
                @foreach($k->topiks->take(2) as $t)
                  <span class="pill">{{ $t->nama_topik }}</span>
                @endforeach
                <small class="item-meta ms-auto">
                  <i class="bi bi-heart-fill me-1" style="color: #FF6B9D;"></i>{{ $k->likes_count ?? 0 }}
                </small>
              </div>
            </a>
          @empty
            <div class="list-group-item text-center py-4 list-empty">
              <i class="bi bi-fire" aria-hidden="true"></i>
              <p class="mb-0">Belum ada khotbah populer. Mulai interaksi dengan khotbah!</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card surface-card h-100">
        <div class="card-header surface-header d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2 min-w-0">
            <div class="min-w-0">
              <h5 class="section-title mb-0">Kesaksian Terbaru</h5>
            </div>
          </div>
        </div>

        <div class="list-group list-group-flush">
          @forelse(($latestKesaksian ?? []) as $s)
            <a href="{{ route('kesaksian.show', $s) }}" class="list-group-item list-group-item-action list-item-clean">
              <div class="d-flex w-100 justify-content-between mb-1 gap-2">
                <h6 class="item-title kesaksian-title mb-0">
                  {{ $s->judul ?? 'Kesaksian' }}
                </h6>

                <small class="item-meta flex-shrink-0">{{ \Carbon\Carbon::parse($s->created_at)->locale('id')->diffForHumans() }}</small>
              </div>
              <div class="d-flex justify-content-between align-items-center gap-2">
                <small class="item-meta">oleh <strong>{{ $s->user->nama ?? 'Anonim' }}</strong></small>
                <small class="item-meta">
                  <i class="bi bi-heart-fill me-1 text-secondary"></i>{{ $s->likes_count ?? 0 }} suka
                </small>
              </div>
            </a>
          @empty
            <div class="list-group-item text-center py-4 list-empty">
              <i class="bi bi-chat-heart" aria-hidden="true"></i>
              <p class="mb-0">Belum ada kesaksian baru. Jadilah yang pertama!</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  {{-- Aktivitas Terbaru --}}
  <div class="card surface-card mt-4 mb-3">
    <div class="card-header surface-header d-flex align-items-center gap-2">
      <div>
        <h5 class="section-title mb-0">Aktivitas Terbaru</h5>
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

        <a href="{{ $url }}" class="list-group-item list-group-item-action list-item-clean activity-item">
          <div class="activity-content">
            <span class="item-text">
              @switch($a['type'])
                @case('like') <i class="bi bi-heart-fill me-1 text-secondary" aria-hidden="true"></i> @break
                @case('bookmark') <i class="bi bi-bookmark-fill me-1 text-primary" aria-hidden="true"></i> @break
                @case('done') <i class="bi bi-check-circle-fill me-1 text-accent" aria-hidden="true"></i> @break
                @case('refleksi') <i class="bi bi-pen me-1 text-purple" aria-hidden="true"></i> @break
                @case('report_kesaksian') <i class="bi bi-flag-fill me-1 text-dark" aria-hidden="true"></i> @break
                @default <i class="bi bi-dot me-1 text-dark" aria-hidden="true"></i>
              @endswitch

              {{ $a['title'] }}
              @if(isset($a['khotbah']))
                <strong>{{ $a['khotbah']->judul }}</strong>
              @elseif(isset($a['kesaksian']))
                <strong>{{ $a['kesaksian']->judul ?? 'Kesaksian' }}</strong>
              @endif
            </span>
            @php
              $createdAt = ($a['created_at'] instanceof \Carbon\Carbon) ? $a['created_at'] : \Carbon\Carbon::parse($a['created_at']);
            @endphp
            <small class="item-meta activity-time">
              {{ $createdAt->diffForHumans() }}
            </small>
          </div>
        </a>
      @empty
        <div class="list-group-item text-center py-4 list-empty">
          <i class="bi bi-clock-history" aria-hidden="true"></i>
          <p class="mb-0">Belum ada aktivitas. Mulai jelajahi khotbah dan kesaksian!</p>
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
  --card-radius: 16px;
}

/* Header atas konten */
.page-header{
  margin-bottom: 8px;
  padding-bottom: 8px;
  border-bottom: 1px solid rgba(0,0,0,0.06);
}
.page-logo{
  width: 52px;
  height: 52px;
  object-fit: contain;
  flex-shrink: 0;
}
.page-brand-title{
  font-weight: 800;
  color: var(--dark);
  font-size: 1.25rem;
  line-height: 1.2;
}
.page-brand-sub{
  font-size: 0.85rem;
  color: var(--muted);
  font-weight: 500;
}

.dashboard-wrapper{
  background: transparent;
  padding: 0;
  overflow: visible;
}

/* Soft Card Style (match admin dashboard) */
.soft-card {
  border: none;
  border-radius: 16px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.06);
  background: #fff;
  overflow: hidden;
}

.soft-header {
  background: #fffbea;
  border-bottom: 1px solid rgba(255, 217, 61, 0.2);
  color: #134e4a;
  padding: 16px;
}

.soft-card h5,
.soft-card h6 {
  color: #134e4a;
}

/* Welcome */
.welcome-card{
  background: linear-gradient(135deg, #fffbea 0%, rgba(255, 217, 61, 0.2) 100%);
  border: 1px solid rgba(255, 217, 61, 0.3);
  border-radius: var(--card-radius);
  padding: 20px 24px;
  box-shadow: 0 12px 32px rgba(255, 217, 61, 0.08);
  margin-bottom: 16px;
}

.eyebrow-text{
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--muted);
  margin-bottom: 6px;
  font-weight: 600;
}
.welcome-title{
  color: #134e4a;
  font-weight: 700;
  margin: 0 0 6px;
  font-size: 1.5rem;
}
.welcome-desc{
  color: #4b7c72;
  margin: 0;
  line-height: 1.6;
  font-size: 0.95rem;
  font-weight: 500;
}

/* Statistik */
.stat-row{ margin-top: 10px; }
.stat-card{
  background: #fff;
  border: none;
  border-radius: 18px;
  border-top: 4px solid #FFD93D;
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  align-items: center;
  text-align: center;
  box-shadow: 0 8px 24px rgba(0,0,0,0.06);
  height: 100%;
  min-height: 140px;
}
.stat-icon{
  width: 50px;
  height: 50px;
  border-radius: 14px;
  display: grid;
  place-items: center;
  font-size: 1.35rem;
  background: #fffbea;
  color: #FFD93D;
  flex-shrink: 0;
}
.stat-content{ flex: 1; min-width: 0; }
.stat-label{
  margin: 0 0 6px;
  color: #4b5563;
  font-weight: 600;
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.08em;
}
.stat-number{
  margin: 0 0 8px;
  font-weight: 700;
  color: #0f172a;
  font-size: 2rem;
  line-height: 1.2;
}
.stat-action{
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: #134e4a;
  font-weight: 700;
  font-size: 0.85rem;
  text-decoration: none;
  padding: 6px 12px;
  border-radius: 10px;
  background: #f9fdfc;
  transition: transform .15s ease, background .15s ease;
}
.stat-action:hover{
  background: rgba(255, 217, 61, 0.25);
  transform: translateX(2px);
}

/* Card umum */
.surface-card{
  border: none;
  border-radius: 16px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.06);
  background: #fff;
}
.surface-header{
  background: linear-gradient(135deg, #fff6d9 0%, #ffe8a3 100%);
  border-bottom: 1px solid rgba(255, 217, 61, 0.25);
  color: #134e4a;
  padding: 16px;
}
.surface-header h5 {
  color: #134e4a;
  font-weight: 700;
}
.section-kicker{
  color: var(--muted);
  letter-spacing: 0.04em;
  text-transform: uppercase;
  font-size: 0.75rem;
  font-weight: 600;
}
.section-title{
  color: #134e4a;
  font-weight: 700;
  font-size: 1.05rem;
}
.section-sub{
  color: var(--muted);
  font-size: 0.9rem;
}

/* Menu grid */
.menu-grid{
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 12px;
}
.menu-item{
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  background: #fff;
  border: 1px solid #e5f2ef;
  border-radius: 18px;
  padding: 20px 12px;
  text-decoration: none;
  transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
  color: inherit;
}
.menu-item:hover{
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(47, 127, 111, 0.12);
  border-color: rgba(255, 217, 61, 0.5);
}
.menu-icon{
  width: 48px;
  height: 48px;
  display: grid;
  place-items: center;
  font-size: 2rem;
  margin-bottom: 10px;
}
.menu-title{
  margin: 0 0 4px;
  color: #134e4a;
  font-weight: 700;
  font-size: 0.95rem;
}
.menu-desc{
  margin: 0;
  color: #6b7280;
  font-size: 0.8rem;
}

/* Header icon dan button */
.header-icon{
  width: 36px;
  height: 36px;
  border-radius: 10px;
  display: grid;
  place-items: center;
  font-size: 1rem;
  background: #e7f3f0;
  color: #2f7f6f;
  flex-shrink: 0;
}
.btn-ghost{
  border: 1px solid #e5f2ef;
  background: #fff;
  color: #134e4a;
  padding: 6px 12px;
  border-radius: 10px;
  font-weight: 700;
  font-size: 0.85rem;
  text-decoration: none;
  transition: background .15s ease, border-color .15s ease;
  white-space: nowrap;
}
.btn-ghost:hover{
  background: #f9fdfc;
  border-color: rgba(255, 217, 61, 0.5);
}

/* List item */
.list-item-clean{
  border-color: #e5f2ef;
  padding: 12px 16px;
}
.list-group-item-action:hover {
  background: #f9fdfc;
}
.item-title{
  color: #134e4a;
  font-weight: 700;
  font-size: 0.95rem;
}
.item-meta{
  color: #6b7280;
  font-size: 0.85rem;
}
.item-text{
  color: #134e4a;
  font-size: 0.92rem;
}
.pill{
  background: #f0f9f7;
  color: #134e4a;
  border-radius: 999px;
  padding: 3px 8px;
  font-size: 0.65rem;
  border: 1px solid #cfe6e0;
  line-height: 1;
  white-space: nowrap;
}
.khotbah-title{
  font-size: 0.95rem;
  font-weight: 700;
  color: #134e4a;
  line-height: 1.4;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.kesaksian-title{
  font-size: 0.95rem;
  font-weight: 700;
  color: #134e4a;
  line-height: 1.4;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}


.list-empty{ color: var(--muted); }
.list-empty i{ font-size: 1.8rem; color: #dfe4ea; }

/* Aktivitas */
.activity-item .activity-content{
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 12px;
}
.activity-item .item-text{
  flex: 1;
  min-width: 0;
  color: #134e4a;
}
.activity-time{
  flex-shrink: 0;
  white-space: nowrap;
  font-size: 0.78rem;
  color: #9CA3AF;
}

/* Color helpers */
.icon-primary { color: #134e4a; }
.icon-secondary { color: var(--secondary); }
.icon-accent { color: var(--accent); }
.icon-purple { color: var(--purple); }

.text-primary { color: var(--primary) !important; }
.text-secondary { color: var(--secondary) !important; }
.text-accent { color: var(--accent) !important; }
.text-purple { color: var(--purple) !important; }
.text-dark { color: #134e4a !important; }

/* RESPONSIVE */
@media (max-width: 768px){
  .page-logo{ width: 44px; height: 44px; }
  .page-brand-title{ font-size: 1.15rem; }
  .page-brand-sub{ font-size: 0.8rem; }

  .welcome-card{ padding: 16px; }
  .welcome-title{ font-size: 1.3rem; }

  .menu-grid{ grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .menu-item{ padding: 14px 10px; }
  .menu-icon{ width: 42px; height: 42px; font-size: 1.8rem; }
}

@media (max-width: 576px){
  /* Welcome card - lebih compact */
  .welcome-card{ padding: 14px 16px; margin-bottom: 12px; }
  .welcome-title{ font-size: 1.15rem; margin-bottom: 4px; }
  .welcome-desc{ font-size: 0.85rem; line-height: 1.5; }

  /* Statistik dibuat rapi vertikal */
  .stat-row{ margin-top: 8px; }
  .stat-card{
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 12px 10px;
    min-height: auto;
  }
  .stat-icon{ width: 44px; height: 44px; margin-bottom: 4px; }
  .stat-label{ font-size: 0.7rem; margin-bottom: 4px; }
  .stat-number{ font-size: 1.4rem; margin-bottom: 4px; }
  .stat-action{ 
    justify-content: center;
    font-size: 0.75rem;
    padding: 4px 10px;
  }

  /* Menu grid - lebih compact */
  .menu-grid{ gap: 8px; }
  .menu-item{ padding: 12px 8px; }
  .menu-icon{ font-size: 1.6rem; margin-bottom: 6px; }
  .menu-title{ font-size: 0.85rem; margin-bottom: 2px; }
  .menu-desc{ font-size: 0.7rem; }

  /* Card section spacing */
  .surface-card{ margin-bottom: 12px; }
  .section-title{ font-size: 0.95rem; }

  /* Pills dan badges */
  .pill{
    font-size: 0.6rem;
    padding: 2px 6px;
  }

  /* Titles */
  .khotbah-title{ font-size: 0.85rem; }
  .kesaksian-title{ font-size: 0.85rem; }

  /* Header card: tetap rapi, tombol kanan */
  .surface-header{
    padding: 10px 12px;
    gap: 8px;
  }
  .btn-ghost{
    font-size: 0.75rem;
    padding: 4px 8px;
  }

  /* List items */
  .list-item-clean{ padding: 10px 12px; }
  .item-title{ font-size: 0.85rem; }
  .item-meta{ font-size: 0.75rem; }
  .item-text{ font-size: 0.85rem; }

  /* Aktivitas: waktu turun ke bawah dengan gaya meta */
  .activity-item .activity-content{
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
  }
  .activity-time{
    white-space: normal;
    font-size: 0.7rem;
  }

  /* Spacing adjustments for consistent card gaps in mobile */
  .row.g-3 { 
    margin-bottom: 1rem;
  }
  
  .dashboard-wrapper > .card.surface-card {
    margin-top: 1rem;
  }
}

</style>
@endpush
