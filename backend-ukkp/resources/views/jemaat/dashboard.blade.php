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
        <p class="eyebrow-text">Dashboard Jemaat</p>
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
        <div class="stat-icon icon-primary"><i class="bi bi-book"></i></div>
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
        <div class="stat-icon icon-accent"><i class="bi bi-check-circle"></i></div>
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
        <div class="stat-icon icon-secondary"><i class="bi bi-heart"></i></div>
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
        <p class="section-kicker mb-1">Akses cepat</p>
        <h5 class="section-title mb-0">Menu Utama</h5>
      </div>

      <div class="menu-grid">
        <a href="{{ route('khotbah.index') }}" class="menu-item">
          <div class="menu-icon icon-primary"><i class="bi bi-journal-text"></i></div>
          <h6 class="menu-title">Khotbah</h6>
          <p class="menu-desc">Renungkan Firman</p>
        </a>

        @if(Route::has('kesaksian.index'))
          <a href="{{ route('kesaksian.index') }}" class="menu-item">
            <div class="menu-icon icon-secondary"><i class="bi bi-chat-heart"></i></div>
            <h6 class="menu-title">Kesaksian</h6>
            <p class="menu-desc">Kisah iman</p>
          </a>
        @endif

        @if(Route::has('kesaksian.create'))
          <a href="{{ route('kesaksian.create') }}" class="menu-item">
            <div class="menu-icon icon-accent"><i class="bi bi-pencil-square"></i></div>
            <h6 class="menu-title">Tulis</h6>
            <p class="menu-desc">Bagikan cerita</p>
          </a>
        @endif

        @if(Route::has('profile.show'))
          <a href="{{ route('profile.show') }}" class="menu-item">
            <div class="menu-icon icon-purple"><i class="bi bi-person"></i></div>
            <h6 class="menu-title">Profil</h6>
            <p class="menu-desc">Akun saya</p>
          </a>
        @endif
      </div>
    </div>
  </div>

  {{-- Khotbah Terbaru & Kesaksian Populer --}}
  <div class="row g-3 mt-4">
    <div class="col-lg-6">
      <div class="card surface-card h-100">
        <div class="card-header surface-header d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2 min-w-0">
            <div class="header-icon icon-primary"><i class="bi bi-book"></i></div>
            <div class="min-w-0">
              <h5 class="section-title mb-0">Khotbah Terbaru</h5>
              
            </div>
          </div>
          <a href="{{ route('khotbah.index') }}" class="btn btn-ghost">Lihat Semua</a>
        </div>

        <div class="list-group list-group-flush">
          @forelse(($latestKhotbah ?? []) as $k)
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
          <div class="d-flex align-items-center gap-2 min-w-0">
            <div class="header-icon icon-secondary"><i class="bi bi-heart"></i></div>
            <div class="min-w-0">
              <h5 class="section-title mb-0">Kesaksian Populer</h5>
            </div>
          </div>
          <a href="{{ route('kesaksian.index') }}" class="btn btn-ghost">Lihat Semua</a>
        </div>

        <div class="list-group list-group-flush">
          @forelse(($popularKesaksian ?? []) as $s)
            <div class="list-group-item list-item-clean">
              <div class="d-flex w-100 justify-content-between mb-1 gap-2">
                <h6 class="item-title kesaksian-title mb-0">
  {{ $s->judul ?? 'Kesaksian' }}
</h6>

                <small class="item-meta flex-shrink-0">oleh {{ $s->user->nama ?? 'Anonim' }}</small>
              </div>
              <div class="d-flex gap-3 align-items-center small">
                <span class="item-meta">
                  <i class="bi bi-heart-fill me-1 text-secondary"></i>{{ $s->likes_count }} suka
                </span>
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

  {{-- Aktivitas Terbaru --}}
  <div class="card surface-card mt-4 mb-3">
    <div class="card-header surface-header d-flex align-items-center gap-2">
      <div class="header-icon icon-purple"><i class="bi bi-clock-history"></i></div>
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

/* Welcome */
.welcome-card{
  background: linear-gradient(135deg, #fffaf0 0%, rgba(255, 217, 61, 0.15) 100%);
  border: 1px solid rgba(255, 217, 61, 0.3);
  border-radius: var(--card-radius);
  padding: 18px 18px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.04);
  margin-bottom: 16px;
}

.eyebrow-text{
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--muted);
  margin-bottom: 6px;
  font-weight: 600;
}
.welcome-title{
  color: var(--dark);
  font-weight: 800;
  margin: 0 0 6px;
  font-size: 1.5rem;
}
.welcome-desc{
  color: #4b5563;
  margin: 0;
  line-height: 1.6;
  font-size: 0.95rem;
}

/* Statistik */
.stat-row{ margin-top: 10px; }
.stat-card{
  background: #fff;
  border: 1px solid #e9ecef;
  border-radius: var(--card-radius);
  padding: 14px 14px;
  display: flex;
  gap: 12px;
  align-items: flex-start;
  box-shadow: 0 4px 12px rgba(0,0,0,0.04);
  height: 100%;
}
.stat-icon{
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: grid;
  place-items: center;
  font-size: 1.25rem;
  background: #f4f6fb;
  flex-shrink: 0;
}
.stat-content{ flex: 1; min-width: 0; }
.stat-label{
  margin: 0 0 4px;
  color: var(--muted);
  font-weight: 600;
  font-size: 0.85rem;
}
.stat-number{
  margin: 0 0 8px;
  font-weight: 800;
  color: var(--dark);
  font-size: 1.8rem;
  line-height: 1.2;
}
.stat-action{
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: var(--dark);
  font-weight: 700;
  font-size: 0.85rem;
  text-decoration: none;
  padding: 6px 12px;
  border-radius: 10px;
  background: #f4f6fb;
  transition: transform .15s ease, background .15s ease;
}
.stat-action:hover{
  background: rgba(255, 217, 61, 0.25);
  transform: translateX(2px);
}

/* Card umum */
.surface-card{
  border: 1px solid #e9ecef;
  border-radius: var(--card-radius);
  box-shadow: 0 4px 12px rgba(0,0,0,0.04);
  background: #fff;
}
.surface-header{
  background: #fff;
  border-bottom: 1px solid #f0f0f0;
  padding: 14px 16px;
}
.section-kicker{
  color: var(--muted);
  letter-spacing: 0.04em;
  text-transform: uppercase;
  font-size: 0.75rem;
  font-weight: 600;
}
.section-title{
  color: var(--dark);
  font-weight: 750;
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
  border: 1px solid #e9ecef;
  border-radius: var(--card-radius);
  padding: 16px 12px;
  text-decoration: none;
  transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
  color: inherit;
}
.menu-item:hover{
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
  border-color: rgba(255, 217, 61, 0.5);
}
.menu-icon{
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: grid;
  place-items: center;
  font-size: 1.35rem;
  margin-bottom: 10px;
  background: #f4f6fb;
}
.menu-title{
  margin: 0 0 4px;
  color: var(--dark);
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
  background: #f4f6fb;
  flex-shrink: 0;
}
.btn-ghost{
  border: 1px solid #e9ecef;
  background: #fff;
  color: var(--dark);
  padding: 6px 12px;
  border-radius: 10px;
  font-weight: 700;
  font-size: 0.85rem;
  text-decoration: none;
  transition: background .15s ease, border-color .15s ease;
  white-space: nowrap;
}
.btn-ghost:hover{
  background: rgba(255, 217, 61, 0.15);
  border-color: rgba(255, 217, 61, 0.5);
}

/* List item */
.list-item-clean{
  border-color: #f3f4f6;
  padding: 12px 16px;
}
.item-title{
  color: var(--dark);
  font-weight: 700;
  font-size: 0.95rem;
}
.item-meta{
  color: var(--muted);
  font-size: 0.85rem;
}
.item-text{
  color: var(--dark);
  font-size: 0.92rem;
}
.pill{
  background: #f1f5f9;
  color: var(--dark);
  border-radius: 999px;
  padding: 3px 8px;        /* ⬅️ lebih kecil */
  font-size: 0.65rem;      /* ⬅️ lebih kecil */
  border: 1px solid #e2e8f0;
  line-height: 1;
  white-space: nowrap;
}
.khotbah-title{
  font-size: 0.95rem;
  font-weight: 700;
  color: var(--dark);
  line-height: 1.4;

  display: -webkit-box;
  -webkit-line-clamp: 2;        /* ⬅️ maksimal 2 baris */
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.kesaksian-title{
  font-size: 0.95rem;
  font-weight: 700;
  color: var(--dark);
  line-height: 1.4;

  display: -webkit-box;
  -webkit-line-clamp: 2;      /* maksimal 2 baris */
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
}
.activity-time{
  flex-shrink: 0;
  white-space: nowrap;
  font-size: 0.78rem;
  color: #9CA3AF; /* waktu dibuat lebih “meta” */
}

/* Color helpers */
.icon-primary { color: var(--dark); }
.icon-secondary { color: var(--secondary); }
.icon-accent { color: var(--accent); }
.icon-purple { color: var(--purple); }

.text-primary { color: var(--primary) !important; }
.text-secondary { color: var(--secondary) !important; }
.text-accent { color: var(--accent) !important; }
.text-purple { color: var(--purple) !important; }
.text-dark { color: var(--dark) !important; }

/* RESPONSIVE */
@media (max-width: 768px){
  .page-logo{ width: 44px; height: 44px; }
  .page-brand-title{ font-size: 1.15rem; }
  .page-brand-sub{ font-size: 0.8rem; }

  .welcome-card{ padding: 16px; }
  .welcome-title{ font-size: 1.3rem; }

  .menu-grid{ grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .menu-item{ padding: 14px 10px; }
  .menu-icon{ width: 42px; height: 42px; font-size: 1.2rem; }
}

@media (max-width: 576px){
  /* Statistik dibuat rapi vertikal */
  .stat-card{
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 14px 12px;
  }
  .stat-icon{ width: 44px; height: 44px; margin-bottom: 4px; }
  .stat-number{ font-size: 1.55rem; margin-bottom: 6px; }
  .stat-action{ justify-content: center; }
.pill{
    font-size: 0.6rem;
    padding: 2px 6px;
  }
  .khotbah-title{
    font-size: 0.9rem;
  }
  .kesaksian-title{
    font-size: 0.9rem;
  }
  /* Header card: tetap rapi, tombol kanan */
  .surface-header{
    padding: 12px 12px;
    gap: 10px;
  }

  /* Aktivitas: waktu turun ke bawah dengan gaya meta */
  .activity-item .activity-content{
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
  }
  .activity-time{
    white-space: normal;
    font-size: 0.74rem;
  }

  .list-item-clean{ padding: 10px 12px; }
  .item-title{ font-size: 0.9rem; }
  .item-meta{ font-size: 0.78rem; }
}
</style>
@endpush
