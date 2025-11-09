@extends('layouts.jemaat')

@section('title', 'Dashboard Jemaat')

@section('content')
<div class="row g-3">
  <!-- KPI Cards -->
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="text-muted mb-2">Khotbah Tersedia</h6>
        <h2 class="mb-0">{{ $totalKhotbah ?? 0 }}</h2>
        <small class="text-muted">Khotbah yang dipublikasikan</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="text-muted mb-2">Selesai Dibaca</h6>
        <h2 class="mb-0">{{ $khotbahSelesai ?? 0 }}</h2>
        <small class="text-muted">Khotbah yang telah kamu tandai selesai</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="text-muted mb-2">Kesaksian Saya</h6>
        <h2 class="mb-0">{{ $myKesaksian ?? 0 }}</h2>
        <small class="text-muted">Total kesaksian yang kamu tulis</small>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="card mt-4">
  <div class="card-body">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('khotbah.index') }}" class="btn btn-primary">Lihat Khotbah</a>
        @if(Route::has('kesaksian.index'))
          <a href="{{ route('kesaksian.index') }}" class="btn btn-outline-primary">Baca Kesaksian</a>
        @endif
        @if(Route::has('kesaksian.create'))
          <a href="{{ route('kesaksian.create') }}" class="btn btn-success">Tulis Kesaksian</a>
        @endif
        @if(Route::has('profile.show'))
          <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Profil Saya</a>
        @endif
      </div>
      <form action="{{ route('logout') }}" method="POST" class="mb-0">
        @csrf
        <button type="submit" class="btn btn-outline-danger">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
            <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
          </svg>
          Logout
        </button>
      </form>
    </div>
  </div>
  </div>

<!-- Khotbah Terbaru -->
<div class="card mt-3">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="mb-0">Khotbah Terbaru</h5>
    <a href="{{ route('khotbah.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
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
      <div class="list-group-item">
        <span class="text-muted">Belum ada khotbah terbaru.</span>
      </div>
    @endforelse
  </div>
</div>

<!-- Kesaksian Populer -->
<div class="card mt-3">
  <div class="card-header bg-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Kesaksian Populer</h5>
    <small class="text-muted">Berdasarkan jumlah suka</small>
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
      <div class="list-group-item">
        <span class="text-muted">Belum ada kesaksian populer.</span>
      </div>
    @endforelse
  </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="card mt-3 mb-4">
  <div class="card-header bg-white">
    <h5 class="mb-0">Aktivitas Terbaru</h5>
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
      <div class="list-group-item">
        <span class="text-muted">Belum ada aktivitas terbaru.</span>
      </div>
    @endforelse
  </div>
</div>
@endsection
