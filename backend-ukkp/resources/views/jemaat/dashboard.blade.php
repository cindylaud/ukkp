@extends('layouts.jemaat')

@section('title', 'Dashboard Jemaat')

@section('content')
<!-- Welcome Header - Elegant Gradient -->
<div class="p-4 mb-4" style="position: relative; border-radius: 24px; background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 50%, #4ECDC4 100%); overflow: hidden; box-shadow: 0 8px 32px rgba(255, 217, 61, 0.3);">
  <!-- Decorative elements -->
  <div class="position-absolute" style="top: -50px; right: -50px; width: 150px; height: 150px; border-radius: 50%; background: rgba(255, 255, 255, 0.1);"></div>
  <div class="position-absolute" style="bottom: -30px; left: -30px; width: 100px; height: 100px; border-radius: 50%; background: rgba(255, 255, 255, 0.1);"></div>
  
  <div class="d-flex justify-content-between align-items-center position-relative">
    <div>
      <h3 class="mb-2 text-white fw-bold" style="text-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);">✨ Selamat datang, {{ Auth::user()->nama ?? 'Jemaat' }}!</h3>
      <p class="text-white mb-0" style="font-size: 1.1rem; text-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);">Mari mendalami Firman Tuhan dan berbagi berkat hari ini</p>
    </div>
    <form method="POST" action="{{ route('logout') }}" class="d-inline">
      @csrf
      <button type="submit" class="btn btn-light shadow" style="border-radius: 16px; padding: 0.6rem 1.5rem; font-weight: 600;">
        <i class="bi bi-box-arrow-right me-1"></i>
        Logout
      </button>
    </form>
  </div>
</div>

<div class="row g-4">
  <!-- KPI Cards - Elegant & Modern -->
  <div class="col-md-4">
    <div class="card h-100 border-0 card-hover-lift" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); transition: all 0.3s;">
      <div class="position-relative" style="background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); padding: 1.5rem;">
        <div class="position-absolute" style="top: -20px; right: -20px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 255, 255, 0.15);"></div>
        <div class="d-flex align-items-center mb-3 position-relative">
          <div class="d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; border-radius: 14px; background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px);">
            <i class="bi bi-book-fill" style="font-size: 1.5rem; color: #fff;"></i>
          </div>
          <h6 class="mb-0 fw-bold text-white">Khotbah Tersedia</h6>
        </div>
        <h2 class="mb-2 fw-bold text-white position-relative" style="font-size: 2.5rem;">{{ $totalKhotbah ?? 0 }}</h2>
        <p class="mb-0 text-white" style="opacity: 0.9; font-size: 0.9rem;">Siap memperkaya imanmu</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 border-0 card-hover-lift" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); transition: all 0.3s;">
      <div class="position-relative" style="background: linear-gradient(135deg, #FF6B9D 0%, #E74C3C 100%); padding: 1.5rem;">
        <div class="position-absolute" style="top: -20px; right: -20px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 255, 255, 0.15);"></div>
        <div class="d-flex align-items-center mb-3 position-relative">
          <div class="d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; border-radius: 14px; background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px);">
            <i class="bi bi-check-circle-fill" style="font-size: 1.5rem; color: #fff;"></i>
          </div>
          <h6 class="mb-0 fw-bold text-white">Selesai Dibaca</h6>
        </div>
        <h2 class="mb-2 fw-bold text-white position-relative" style="font-size: 2.5rem;">{{ $khotbahSelesai ?? 0 }}</h2>
        <p class="mb-0 text-white" style="opacity: 0.9; font-size: 0.9rem;">Pencapaian perjalananmu</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 border-0 card-hover-lift" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); transition: all 0.3s;">
      <div class="position-relative" style="background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%); padding: 1.5rem;">
        <div class="position-absolute" style="top: -20px; right: -20px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 255, 255, 0.15);"></div>
        <div class="d-flex align-items-center mb-3 position-relative">
          <div class="d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; border-radius: 14px; background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px);">
            <i class="bi bi-chat-heart-fill" style="font-size: 1.5rem; color: #fff;"></i>
          </div>
          <h6 class="mb-0 fw-bold text-white">Kesaksian Saya</h6>
        </div>
        <h2 class="mb-2 fw-bold text-white position-relative" style="font-size: 2.5rem;">{{ $myKesaksian ?? 0 }}</h2>
        <p class="mb-0 text-white" style="opacity: 0.9; font-size: 0.9rem;">Berkat yang kamu bagikan</p>
      </div>
    </div>
  </div>
</div>

<!-- Menu Utama - Elegant & Modern -->
<div class="card mt-4 border-0" style="border-radius: 20px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
  <div class="card-body p-4">
    <div class="d-flex align-items-center mb-4">
      <div class="d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, rgba(255, 217, 61, 0.2), rgba(255, 107, 157, 0.2));">
        <span style="font-size: 1.5rem;">🎯</span>
      </div>
      <div>
        <h5 class="mb-1 fw-bold" style="color: #2D3436;">Menu Utama</h5>
        <small class="text-muted">Akses cepat ke fitur-fitur utama</small>
      </div>
    </div>
    <div class="row g-3">
      <div class="col-6 col-md-3">
        <a href="{{ route('khotbah.index') }}" class="text-decoration-none">
          <div class="menu-card" style="border-radius: 16px; padding: 1.5rem; text-align: center; background: linear-gradient(135deg, rgba(255, 217, 61, 0.15), rgba(255, 217, 61, 0.05)); border: 2px solid rgba(255, 217, 61, 0.3); transition: all 0.3s;">
            <div class="d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; margin: 0 auto; border-radius: 14px; background: linear-gradient(135deg, #FFD93D, #F39C12); box-shadow: 0 4px 12px rgba(255, 217, 61, 0.3);">
              <i class="bi bi-book-fill" style="font-size: 1.75rem; color: #fff;"></i>
            </div>
            <h6 class="mb-1 fw-bold" style="color: #2D3436;">Jelajahi Khotbah</h6>
            <small class="text-muted">Renungkan Firman</small>
          </div>
        </a>
      </div>
      <div class="col-6 col-md-3">
        @if(Route::has('kesaksian.index'))
          <a href="{{ route('kesaksian.index') }}" class="text-decoration-none">
            <div class="menu-card" style="border-radius: 16px; padding: 1.5rem; text-align: center; background: linear-gradient(135deg, rgba(255, 107, 157, 0.15), rgba(255, 107, 157, 0.05)); border: 2px solid rgba(255, 107, 157, 0.3); transition: all 0.3s;">
              <div class="d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; margin: 0 auto; border-radius: 14px; background: linear-gradient(135deg, #FF6B9D, #E74C3C); box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);">
                <i class="bi bi-heart-fill" style="font-size: 1.75rem; color: #fff;"></i>
              </div>
              <h6 class="mb-1 fw-bold" style="color: #2D3436;">Kisah Iman</h6>
              <small class="text-muted">Inspirasi sesama</small>
            </div>
          </a>
        @endif
      </div>
      <div class="col-6 col-md-3">
        @if(Route::has('kesaksian.create'))
          <a href="{{ route('kesaksian.create') }}" class="text-decoration-none">
            <div class="menu-card" style="border-radius: 16px; padding: 1.5rem; text-align: center; background: linear-gradient(135deg, rgba(78, 205, 196, 0.15), rgba(78, 205, 196, 0.05)); border: 2px solid rgba(78, 205, 196, 0.3); transition: all 0.3s;">
              <div class="d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; margin: 0 auto; border-radius: 14px; background: linear-gradient(135deg, #4ECDC4, #44A08D); box-shadow: 0 4px 12px rgba(78, 205, 196, 0.3);">
                <i class="bi bi-pencil-square" style="font-size: 1.75rem; color: #fff;"></i>
              </div>
              <h6 class="mb-1 fw-bold" style="color: #2D3436;">Bagikan Kesaksian</h6>
              <small class="text-muted">Berkatmu untuk sesama</small>
            </div>
          </a>
        @endif
      </div>
      <div class="col-6 col-md-3">
        @if(Route::has('profile.show'))
          <a href="{{ route('profile.show') }}" class="text-decoration-none">
            <div class="menu-card" style="border-radius: 16px; padding: 1.5rem; text-align: center; background: linear-gradient(135deg, rgba(108, 92, 231, 0.15), rgba(108, 92, 231, 0.05)); border: 2px solid rgba(108, 92, 231, 0.3); transition: all 0.3s;">
              <div class="d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; margin: 0 auto; border-radius: 14px; background: linear-gradient(135deg, #6C5CE7, #5F3DC4); box-shadow: 0 4px 12px rgba(108, 92, 231, 0.3);">
                <i class="bi bi-person-circle" style="font-size: 1.75rem; color: #fff;"></i>
              </div>
              <h6 class="mb-1 fw-bold" style="color: #2D3436;">Akun Saya</h6>
              <small class="text-muted">Profil & aktivitas</small>
            </div>
          </a>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Khotbah Terbaru -->
<div class="card mt-3 shadow-sm border-0">
  <div class="card-header bg-white d-flex align-items-center justify-content-between border-0 ukkp-soft-primary">
    <div class="d-flex align-items-center">
      
      <div>
        <h5 class="mb-0 fw-bold" style="color: #2D3436;">📖 Khotbah Terbaru</h5>
        <small style="color: #2D3436; opacity: 0.7;">Firman yang baru dipublikasikan</small>
      </div>
    </div>
    <a href="{{ route('khotbah.index') }}" class="btn btn-sm btn-ukkp">Lihat Semua</a>
  </div>
  <div class="list-group list-group-flush">
    @forelse(($latestKhotbah ?? []) as $k)
      <a href="{{ route('khotbah.show', $k) }}" class="list-group-item list-group-item-action">
        <div class="d-flex w-100 justify-content-between">
          <h6 class="mb-1">{{ $k->judul }}</h6>
          <small class="text-muted">{{ $k->tanggal_khotbah ? $k->tanggal_khotbah->format('d M Y') : '' }}</small>
        </div>
        <div class="d-flex gap-2 align-items-center">
          <small class="text-muted">{{ $k->nama_pengkhotbah }}</small>
          @foreach($k->topiks as $t)
            <span class="badge bg-light text-secondary border">{{ $t->nama_topik }}</span>
          @endforeach
        </div>
      </a>
    @empty
      <div class="list-group-item ukkp-soft-accent text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-book text-muted mb-2" viewBox="0 0 16 16">
          <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
        </svg>
        <p class="text-muted mb-0">Belum ada khotbah yang dipublikasikan. Nantikan segera!</p>
      </div>
    @endforelse
  </div>
</div>

<!-- Kesaksian Populer -->
<div class="card mt-3 shadow-sm border-0">
  <div class="card-header bg-white d-flex justify-content-between align-items-center border-0 ukkp-soft-secondary">
    <div class="d-flex align-items-center">

      <div>
        <h5 class="mb-0 fw-bold" style="color: #2D3436;">💖 Kesaksian Populer</h5>
        <small style="color: #2D3436; opacity: 0.7;">Kisah iman yang menginspirasi</small>
      </div>
    </div>
    <a href="{{ route('kesaksian.index') }}" class="btn btn-sm btn-ukkp-secondary">Lihat Semua</a>
  </div>
  <div class="list-group list-group-flush">
    @forelse(($popularKesaksian ?? []) as $s)
      <div class="list-group-item">
        <div class="d-flex w-100 justify-content-between">
          <h6 class="mb-1">{{ $s->judul ?? 'Kesaksian' }}</h6>
          <small class="text-muted">oleh {{ $s->user->nama ?? 'Anonim' }}</small>
        </div>
        <div class="d-flex gap-3 align-items-center small text-muted">
          <span>❤️ {{ $s->likes_count }} suka</span>
        </div>
      </div>
    @empty
      <div class="list-group-item ukkp-soft-accent text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-heart text-muted mb-2" viewBox="0 0 16 16">
          <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>
        </svg>
        <p class="text-muted mb-0">Belum ada kesaksian. Jadilah yang pertama berbagi berkat!</p>
      </div>
    @endforelse
  </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="card mt-3 mb-4 shadow-sm border-0">
  <div class="card-header bg-white border-0 ukkp-soft-accent">
    <div class="d-flex align-items-center">
      
      <div>
        <h5 class="mb-0 fw-bold" style="color: #2D3436;">⏰ Aktivitas Terbaru</h5>
        <small style="color: #2D3436; opacity: 0.7;">Jejak perjalanan imanmu</small>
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
          <span>
            @switch($a['type'])
              @case('refleksi') ✍️ @break
              @case('like') ❤️ @break
              @case('like_kesaksian') ❤️ @break
              @case('bookmark') 🔖 @break
              @case('done') ✅ @break
              @case('start') ▶️ @break
              @case('report_kesaksian') 🚩 @break
              @case('save_kesaksian') 💾 @break
              @default 📌
            @endswitch
            {{ $a['title'] }}
            @if(isset($a['khotbah']))
              <strong>{{ $a['khotbah']->judul }}</strong>
            @elseif(isset($a['kesaksian']))
              <strong>{{ $a['kesaksian']->judul ?? 'Kesaksian' }}</strong>
            @endif
          </span>
          <small class="text-muted">{{ optional($a['created_at'])->diffForHumans() }}</small>
        </div>
      </a>
    @empty
      <div class="list-group-item ukkp-soft-accent text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-clock-history text-muted mb-2" viewBox="0 0 16 16">
          <path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022zm2.004.45a7 7 0 0 0-.985-.299l.219-.976q.576.129 1.126.342zm1.37.71a7 7 0 0 0-.439-.27l.493-.87a8 8 0 0 1 .979.654l-.615.789a7 7 0 0 0-.418-.302zm1.834 1.79a7 7 0 0 0-.653-.796l.724-.69q.406.429.747.91zm.744 1.352a7 7 0 0 0-.214-.468l.893-.45a8 8 0 0 1 .45 1.088l-.95.313a7 7 0 0 0-.179-.483m.53 2.507a7 7 0 0 0-.1-1.025l.985-.17q.1.58.116 1.17zm-.131 1.538q.05-.254.081-.51l.993.123a8 8 0 0 1-.23 1.155l-.964-.267q.069-.247.12-.501m-.952 2.379q.276-.436.486-.908l.914.405q-.24.54-.555 1.038zm-.964 1.205q.183-.183.35-.378l.758.653a8 8 0 0 1-.401.432z"/>
          <path d="M8 1a7 7 0 1 0 4.95 11.95l.707.707A8.001 8.001 0 1 1 8 0z"/>
          <path d="M7.5 3a.5.5 0 0 1 .5.5v5.21l3.248 1.856a.5.5 0 0 1-.496.868l-3.5-2A.5.5 0 0 1 7 9V3.5a.5.5 0 0 1 .5-.5"/>
        </svg>
        <p class="text-muted mb-0">Belum ada aktivitas. Mulai jelajahi khotbah atau berbagi kesaksian!</p>
      </div>
    @endforelse
  </div>
</div>
@endsection

@push('styles')
<style>
    .card-hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15) !important;
    }
    
    .menu-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }
</style>
@endpush
