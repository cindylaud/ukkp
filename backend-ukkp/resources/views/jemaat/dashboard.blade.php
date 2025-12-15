@extends('layouts.jemaat')

@section('title', 'Dashboard Jemaat')

@section('content')
<!-- Welcome Header - Light Gradient -->
<div class="welcome-header mb-5">
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <h3 class="greeting-title mb-2">🙏 Selamat datang, {{ Auth::user()->nama ?? 'Jemaat' }}!</h3>
      <p class="greeting-subtitle">Renungkan Firman Tuhan hari ini</p>
    </div>
    <div class="search-icon">
      <i class="bi bi-search"></i>
    </div>
  </div>
</div>

<!-- KPI Cards - Desktop 3 Column -->
<div class="row g-4 mb-5">
  <div class="col-lg-4 col-md-6">
    <div class="stat-card">
      <div class="stat-header yellow">
        <div class="stat-icon">
          <i class="bi bi-book-fill"></i>
        </div>
        <div class="stat-content">
          <h2 class="stat-number">{{ $totalKhotbah ?? 0 }}</h2>
          <h6 class="stat-title">Khotbah Tersedia</h6>
        </div>
      </div>
      <p class="stat-desc">Siap memperkaya imanmu</p>
    </div>
  </div>

  <div class="col-lg-4 col-md-6">
    <div class="stat-card">
      <div class="stat-header pink">
        <div class="stat-icon">
          <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="stat-content">
          <h2 class="stat-number">{{ $khotbahSelesai ?? 0 }}</h2>
          <h6 class="stat-title">Selesai Dibaca</h6>
        </div>
      </div>
      <p class="stat-desc">Pencapaian perjalananmu</p>
    </div>
  </div>

  <div class="col-lg-4 col-md-6">
    <div class="stat-card">
      <div class="stat-header turquoise">
        <div class="stat-icon">
          <i class="bi bi-chat-heart-fill"></i>
        </div>
        <div class="stat-content">
          <h2 class="stat-number">{{ $myKesaksian ?? 0 }}</h2>
          <h6 class="stat-title">Kesaksian Saya</h6>
        </div>
      </div>
      <p class="stat-desc">Berkat yang kamu bagikan</p>
    </div>
  </div>
</div>

<!-- Menu Utama - Clean Grid -->
<div class="card mt-4 border-0" style="border-radius: 18px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center mb-4">
      <div class="d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #6C5CE7 0%, rgba(108, 92, 231, 0.85) 100%); box-shadow: 0 6px 18px rgba(108, 92, 231, 0.3);">
        <i class="bi bi-grid" style="font-size: 1.3rem; color: #fff;"></i>
      </div>
      <div>
        <h5 class="mb-1 fw-semibold" style="color: #2D3436; font-size: 1.1rem;">Menu Utama</h5>
        <small style="color: #636e72; font-size: 0.85rem;">Akses cepat ke fitur utama</small>
      </div>
    </div>
    <div class="row g-3">
      <div class="col-6">
        <a href="{{ route('khotbah.index') }}" class="text-decoration-none">
          <div class="menu-card" style="border-radius: 14px; padding: 1.25rem; text-align: center; background: #FFFFFF; border: 2px solid #f0f0f0; transition: all 0.2s;">
            <div class="d-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px; margin: 0 auto; border-radius: 12px; background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); box-shadow: 0 6px 18px rgba(255, 217, 61, 0.35);">
              <i class="bi bi-book-fill" style="font-size: 1.5rem; color: #2D3436;"></i>
            </div>
            <h6 class="mb-1 fw-semibold" style="color: #2D3436; font-size: 0.95rem;">Khotbah</h6>
            <small style="color: #636e72; font-size: 0.75rem;">Renungkan Firman</small>
          </div>
        </a>
      </div>
      <div class="col-6">
        @if(Route::has('kesaksian.index'))
          <a href="{{ route('kesaksian.index') }}" class="text-decoration-none">
            <div class="menu-card" style="border-radius: 14px; padding: 1.25rem; text-align: center; background: #FFFFFF; border: 2px solid #f0f0f0; transition: all 0.2s;">
              <div class="d-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px; margin: 0 auto; border-radius: 12px; background: linear-gradient(135deg, #FF6B9D 0%, #E74C3C 100%); box-shadow: 0 6px 18px rgba(255, 107, 157, 0.35);">
                <i class="bi bi-heart-fill" style="font-size: 1.5rem; color: #fff;"></i>
              </div>
              <h6 class="mb-1 fw-semibold" style="color: #2D3436; font-size: 0.95rem;">Kesaksian</h6>
              <small style="color: #636e72; font-size: 0.75rem;">Kisah iman</small>
            </div>
          </a>
        @endif
      </div>
      <div class="col-6">
        @if(Route::has('kesaksian.create'))
          <a href="{{ route('kesaksian.create') }}" class="text-decoration-none">
            <div class="menu-card" style="border-radius: 14px; padding: 1.25rem; text-align: center; background: #FFFFFF; border: 2px solid #f0f0f0; transition: all 0.2s;">
              <div class="d-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px; margin: 0 auto; border-radius: 12px; background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%); box-shadow: 0 6px 18px rgba(78, 205, 196, 0.35);">
                <i class="bi bi-pencil-square" style="font-size: 1.5rem; color: #fff;"></i>
              </div>
              <h6 class="mb-1 fw-semibold" style="color: #2D3436; font-size: 0.95rem;">Tulis</h6>
              <small style="color: #636e72; font-size: 0.75rem;">Bagikan berkat</small>
            </div>
          </a>
        @endif
      </div>
      <div class="col-6">
        @if(Route::has('profile.show'))
          <a href="{{ route('profile.show') }}" class="text-decoration-none">
            <div class="menu-card" style="border-radius: 14px; padding: 1.25rem; text-align: center; background: #FFFFFF; border: 2px solid #f0f0f0; transition: all 0.2s;">
              <div class="d-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px; margin: 0 auto; border-radius: 12px; background: linear-gradient(135deg, #6C5CE7 0%, rgba(108, 92, 231, 0.85) 100%); box-shadow: 0 6px 18px rgba(108, 92, 231, 0.3);">
                <i class="bi bi-person-circle" style="font-size: 1.5rem; color: #fff;"></i>
              </div>
              <h6 class="mb-1 fw-semibold" style="color: #2D3436; font-size: 0.95rem;">Profil</h6>
              <small style="color: #636e72; font-size: 0.75rem;">Akun saya</small>
            </div>
          </a>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Khotbah Terbaru -->
<div class="card mt-3 border-0" style="box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); border-radius: 12px;">
  <div class="card-header bg-white d-flex align-items-center justify-content-between border-0" style="padding: 1rem 1.25rem; background: #FAFAFA !important;">
    <div class="d-flex align-items-center">
      <div class="d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; border-radius: 8px; background: #F5C542;">
        <i class="bi bi-book" style="font-size: 0.9rem; color: #2D2D2D;"></i>
      </div>
      <div>
        <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 0.95rem;">Khotbah Terbaru</h5>
        <small style="color: #6B7280; font-size: 0.8rem;">Firman yang baru dipublikasikan</small>
      </div>
    </div>
    <a href="{{ route('khotbah.index') }}" class="btn btn-sm" style="background: #6B9080; color: #fff; border-radius: 6px; padding: 0.35rem 0.9rem; font-weight: 600; font-size: 0.85rem;">Lihat Semua</a>
  </div>
  <div class="list-group list-group-flush">
    @forelse(($latestKhotbah ?? []) as $k)
      <a href="{{ route('khotbah.show', $k) }}" class="list-group-item list-group-item-action" style="border-left: 3px solid transparent; transition: all 0.2s;">
        <div class="d-flex w-100 justify-content-between mb-1">
          <h6 class="mb-1 fw-semibold" style="color: #2D2D2D; font-size: 0.95rem;">{{ $k->judul }}</h6>
          <small style="color: #6B7280; font-size: 0.8rem;">{{ $k->tanggal_khotbah ? $k->tanggal_khotbah->format('d M Y') : '' }}</small>
        </div>
        <div class="d-flex gap-2 align-items-center">
          <small style="color: #6B7280; font-size: 0.85rem;">{{ $k->nama_pengkhotbah }}</small>
          @foreach($k->topiks->take(2) as $t)
            <span class="badge" style="background: #EAE6DF; color: #2D2D2D; font-size: 0.75rem; padding: 0.25rem 0.6rem;">{{ $t->nama_topik }}</span>
          @endforeach
        </div>
      </a>
    @empty
      <div class="list-group-item text-center py-4" style="background: #FAFAFA;">
        <i class="bi bi-book text-muted" style="font-size: 2.5rem; color: #E5E7EB;"></i>
        <p class="text-muted mt-2 mb-0" style="font-size: 0.9rem;">Belum ada khotbah. Nantikan segera!</p>
      </div>
    @endforelse
  </div>
</div>

<!-- Kesaksian Populer -->
<div class="card mt-3 border-0" style="box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); border-radius: 12px;">
  <div class="card-header bg-white d-flex justify-content-between align-items-center border-0" style="padding: 1rem 1.25rem; background: #FAFAFA !important;">
    <div class="d-flex align-items-center">
      <div class="d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; border-radius: 8px; background: #6B9080;">
        <i class="bi bi-heart" style="font-size: 0.9rem; color: #fff;"></i>
      </div>
      <div>
        <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 0.95rem;">Kesaksian Populer</h5>
        <small style="color: #6B7280; font-size: 0.8rem;">Kisah iman yang menginspirasi</small>
      </div>
    </div>
    <a href="{{ route('kesaksian.index') }}" class="btn btn-sm" style="background: #6B9080; color: #fff; border-radius: 6px; padding: 0.35rem 0.9rem; font-weight: 600; font-size: 0.85rem;">Lihat Semua</a>
  </div>
  <div class="list-group list-group-flush">
    @forelse(($popularKesaksian ?? []) as $s)
      <div class="list-group-item">
        <div class="d-flex w-100 justify-content-between mb-1">
          <h6 class="mb-1 fw-semibold" style="color: #2D2D2D; font-size: 0.95rem;">{{ $s->judul ?? 'Kesaksian' }}</h6>
          <small style="color: #6B7280; font-size: 0.8rem;">oleh {{ $s->user->nama ?? 'Anonim' }}</small>
        </div>
        <div class="d-flex gap-3 align-items-center small">
          <span style="color: #6B7280; font-size: 0.85rem;"><i class="bi bi-heart-fill me-1" style="color: #F5C542;"></i>{{ $s->likes_count }} suka</span>
        </div>
      </div>
    @empty
      <div class="list-group-item text-center py-4" style="background: #FAFAFA;">
        <i class="bi bi-heart text-muted" style="font-size: 2.5rem; color: #E5E7EB;"></i>
        <p class="text-muted mt-2 mb-0" style="font-size: 0.9rem;">Belum ada kesaksian. Jadilah yang pertama!</p>
      </div>
    @endforelse
  </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="card mt-3 mb-4 border-0" style="box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); border-radius: 12px;">
  <div class="card-header bg-white border-0" style="padding: 1rem 1.25rem; background: #FAFAFA !important;">
    <div class="d-flex align-items-center">
      <div class="d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; border-radius: 8px; background: #EAE6DF;">
        <i class="bi bi-clock-history" style="font-size: 0.9rem; color: #2D2D2D;"></i>
      </div>
      <div>
        <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 0.95rem;">Aktivitas Terbaru</h5>
        <small style="color: #6B7280; font-size: 0.8rem;">Jejak perjalanan imanmu</small>
      </div>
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
      <a href="{{ $url }}" class="list-group-item list-group-item-action">
        <div class="d-flex w-100 justify-content-between">
          <span style="color: #2D2D2D; font-size: 0.9rem;">
            @switch($a['type'])
              @case('refleksi') <i class="bi bi-pen me-1" style="color: #6B9080;"></i> @break
              @case('like') <i class="bi bi-heart-fill me-1" style="color: #F5C542;"></i> @break
              @case('like_kesaksian') <i class="bi bi-heart-fill me-1" style="color: #F5C542;"></i> @break
              @case('bookmark') <i class="bi bi-bookmark-fill me-1" style="color: #6B9080;"></i> @break
              @case('done') <i class="bi bi-check-circle-fill me-1" style="color: #6B9080;"></i> @break
              @case('start') <i class="bi bi-play-circle-fill me-1" style="color: #6B7280;"></i> @break
              @case('report_kesaksian') <i class="bi bi-flag-fill me-1" style="color: #6B7280;"></i> @break
              @case('save_kesaksian') <i class="bi bi-bookmark-fill me-1" style="color: #6B9080;"></i> @break
              @default <i class="bi bi-circle-fill me-1" style="color: #6B7280;"></i>
            @endswitch
            {{ $a['title'] }}
            @if(isset($a['khotbah']))
              <strong>{{ $a['khotbah']->judul }}</strong>
            @elseif(isset($a['kesaksian']))
              <strong>{{ $a['kesaksian']->judul ?? 'Kesaksian' }}</strong>
            @endif
          </span>
          <small style="color: #6B7280; font-size: 0.8rem;">{{ optional($a['created_at'])->diffForHumans() }}</small>
        </div>
      </a>
    @empty
      <div class="list-group-item text-center py-4" style="background: #FAFAFA;">
        <i class="bi bi-clock-history text-muted" style="font-size: 2.5rem; color: #E5E7EB;"></i>
        <p class="text-muted mt-2 mb-0" style="font-size: 0.9rem;">Belum ada aktivitas. Mulai jelajahi!</p>
      </div>
    @endforelse
  </div>
</div>
@endsection

@push('styles')
<style>
  /* Welcome Header */
  .welcome-header {
    background: linear-gradient(135deg, rgba(255, 217, 61, 0.15) 0%, rgba(78, 205, 196, 0.12) 100%);
    border: 1px solid rgba(255, 217, 61, 0.25);
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
  }

  .greeting-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2D3436;
    margin: 0;
  }

  .greeting-subtitle {
    font-size: 0.95rem;
    color: #555;
    margin: 0;
  }

  .search-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2D3436;
    font-size: 1.2rem;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(255, 217, 61, 0.35);
    transition: all 0.3s ease;
  }

  .search-icon:hover {
    transform: translateY(-2px);
  }

  /* Stat Cards */
  .stat-card {
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.04);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    cursor: pointer;
    height: 100%;
  }

  .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 36px rgba(0, 0, 0, 0.12);
  }

  .stat-header {
    padding: 20px;
    display: flex;
    gap: 16px;
    align-items: center;
    color: #2D3436;
    position: relative;
    overflow: hidden;
  }

  .stat-header::before {
    content: '';
    position: absolute;
    top: -18px;
    right: -18px;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.25);
  }

  .stat-header.yellow {
    background: linear-gradient(135deg, #FFD93D 0%, #F8C440 100%);
  }

  .stat-header.pink {
    background: linear-gradient(135deg, #FF6B9D 0%, #F0657C 100%);
  }

  .stat-header.turquoise {
    background: linear-gradient(135deg, #4ECDC4 0%, #44BFAE 100%);
  }

  .stat-icon {
    width: 56px;
    height: 56px;
    min-width: 56px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.28);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    position: relative;
    z-index: 1;
  }

  .stat-content {
    flex: 1;
  }

  .stat-number {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
    color: #2D3436;
  }

  .stat-title {
    font-size: 0.9rem;
    font-weight: 600;
    margin: 0;
    color: #2D3436;
  }

  .stat-desc {
    padding: 16px 20px;
    color: #555;
    font-size: 0.9rem;
    margin: 0;
    line-height: 1.5;
    background: #FFFFFF;
  }

  /* Menu card rounding consistency */
  .card {
    border-radius: 18px !important;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .greeting-title {
      font-size: 1.4rem;
    }

    .stat-number {
      font-size: 1.8rem;
    }

    .jemaat-main {
      padding: 16px;
    }
  }
</style>
@endpush
