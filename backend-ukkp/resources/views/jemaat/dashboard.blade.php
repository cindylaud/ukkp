@extends('layouts.jemaat')

@section('title', 'Dashboard Jemaat')

@section('content')

<div class="dashboard-container">

  {{-- ========== PAGE HEADER ========== --}}
  <div class="jemaat-page-header">
    <div class="header-content">
      <div class="header-left">
        <div class="header-text">
          <h1 class="header-title">Selamat datang, {{ Auth::user()->nama ?? 'Jemaat' }}</h1>
          <p class="header-subtitle">Mari luangkan waktu hari ini untuk merenungkan Firman Tuhan</p>
        </div>
      </div>
    </div>
  </div>

  {{-- ========== STATISTIK CARDS ========== --}}
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon-wrap khotbah">
        <i class="bi bi-book"></i>
      </div>
      <div class="stat-content">
        <p class="stat-label">Khotbah Belum Dibaca</p>
        <h2 class="stat-number">{{ $belumDibaca }}</h2>
      </div>
      <a href="{{ route('jemaat.khotbah.belum-dibaca') }}" class="stat-link">
        Lihat Detail <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="stat-card">
      <div class="stat-icon-wrap success">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div class="stat-content">
        <p class="stat-label">Khotbah Sudah Dibaca</p>
        <h2 class="stat-number">{{ $sudahDibaca }}</h2>
      </div>
      <a href="{{ route('jemaat.khotbah.sudah-dibaca') }}" class="stat-link">
        Lihat Detail <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="stat-card">
      <div class="stat-icon-wrap kesaksian">
        <i class="bi bi-chat-heart-fill"></i>
      </div>
      <div class="stat-content">
        <p class="stat-label">Kesaksian Dibagikan</p>
        <h2 class="stat-number">{{ $kesaksianSayaCount }}</h2>
      </div>
      <a href="{{ route('kesaksian.mine') }}" class="stat-link">
        Lihat Detail <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>

  {{-- ========== QUICK ACTIONS ========== --}}
  <div class="content-card">
    <div class="card-body-jemaat">
      <div class="quick-actions-grid">
        <a href="{{ route('khotbah.index') }}" class="action-card">
          <div class="action-icon">📖</div>
          <div class="action-text">
            <h6 class="action-title">Khotbah</h6>
            <p class="action-desc">Renungkan Firman</p>
          </div>
        </a>

        @if(Route::has('kesaksian.index'))
          <a href="{{ route('kesaksian.index') }}" class="action-card">
            <div class="action-icon">💬</div>
            <div class="action-text">
              <h6 class="action-title">Kesaksian</h6>
              <p class="action-desc">Kisah iman jemaat</p>
            </div>
          </a>
        @endif

        @if(Route::has('kesaksian.create'))
          <a href="{{ route('kesaksian.create') }}" class="action-card">
            <div class="action-icon">✍️</div>
            <div class="action-text">
              <h6 class="action-title">Tulis Kesaksian</h6>
              <p class="action-desc">Bagikan pengalaman</p>
            </div>
          </a>
        @endif

        @if(Route::has('profile.show'))
          <a href="{{ route('profile.show') }}" class="action-card">
            <div class="action-icon">👤</div>
            <div class="action-text">
              <h6 class="action-title">Profil</h6>
              <p class="action-desc">Kelola akun</p>
            </div>
          </a>
        @endif
      </div>
    </div>
  </div>

  {{-- ========== KHOTBAH POPULER & KESAKSIAN TERBARU ========== --}}
  <div class="content-grid">
    {{-- Khotbah Populer --}}
    <div class="content-card">
      <div class="card-header-jemaat">
        <div class="header-icon-sm">
          <i class="bi bi-fire"></i>
        </div>
        <h5 class="card-title-jemaat">Khotbah Populer</h5>
      </div>
      <div class="card-body-jemaat p-0">
        <div class="list-group-jemaat">
          @forelse(($popularKhotbah ?? []) as $k)
            <a href="{{ route('khotbah.show', $k) }}" class="list-item-jemaat">
              <div class="list-item-content">
                <h6 class="list-item-title">{{ $k->judul }}</h6>
                <div class="list-item-meta">
                  <span class="meta-text">
                    <i class="bi bi-person"></i> {{ $k->nama_pengkhotbah_display }}
                  </span>
                  <span class="meta-divider">•</span>
                  <span class="meta-text">
                    <i class="bi bi-calendar3"></i> {{ $k->tanggal_khotbah ? \Carbon\Carbon::parse($k->tanggal_khotbah)->locale('id')->translatedFormat('d F Y') : '-' }}
                  </span>
                </div>
                @if($k->topiks->count() > 0)
                  <div class="list-item-tags">
                    @foreach($k->topiks->take(2) as $t)
                      <span class="tag-badge">{{ $t->nama_topik }}</span>
                    @endforeach
                  </div>
                @endif
              </div>
              <div class="list-item-stat">
                <i class="bi bi-heart-fill text-danger"></i>
                <span>{{ $k->likes_count ?? 0 }}</span>
              </div>
            </a>
          @empty
            <div class="list-empty-state">
              <i class="bi bi-fire"></i>
              <p>Belum ada khotbah populer</p>
              <small>Mulai berinteraksi dengan khotbah!</small>
            </div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- Kesaksian Terbaru --}}
    <div class="content-card">
      <div class="card-header-jemaat">
        <div class="header-icon-sm">
          <i class="bi bi-chat-heart"></i>
        </div>
        <h5 class="card-title-jemaat">Kesaksian Terbaru</h5>
      </div>
      <div class="card-body-jemaat p-0">
        <div class="list-group-jemaat">
          @forelse(($latestKesaksian ?? []) as $s)
            <a href="{{ route('kesaksian.show', $s) }}" class="list-item-jemaat">
              <div class="list-item-content">
                <h6 class="list-item-title">{{ $s->judul ?? 'Kesaksian' }}</h6>
                <div class="list-item-meta">
                  <span class="meta-text">
                    <i class="bi bi-person-circle"></i> {{ $s->display_author }}
                  </span>
                  <span class="meta-divider">•</span>
                  <span class="meta-text">
                    <i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($s->created_at)->locale('id')->diffForHumans() }}
                  </span>
                </div>
              </div>
              <div class="list-item-stat">
                <i class="bi bi-heart-fill text-danger"></i>
                <span>{{ $s->likes_count ?? 0 }}</span>
              </div>
            </a>
          @empty
            <div class="list-empty-state">
              <i class="bi bi-chat-heart"></i>
              <p>Belum ada kesaksian baru</p>
              <small>Jadilah yang pertama membagikan!</small>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  {{-- ========== AKTIVITAS TERBARU ========== --}}
  <div class="content-card">
    <div class="card-header-jemaat">
      <div class="header-icon-sm">
        <i class="bi bi-clock-history"></i>
      </div>
      <h5 class="card-title-jemaat">Aktivitas Terbaru</h5>
    </div>
    <div class="card-body-jemaat p-0">
      <div class="list-group-jemaat">
        @forelse(($recentActivities ?? []) as $a)
          @php
            $url = '#';
            if (isset($a['khotbah'])) {
              $url = route('khotbah.show', $a['khotbah']);
            } elseif (isset($a['kesaksian']) && \Illuminate\Support\Facades\Route::has('kesaksian.show')) {
              $url = route('kesaksian.show', $a['kesaksian']);
            }
          @endphp

          <a href="{{ $url }}" class="list-item-jemaat activity-item">
            <div class="activity-icon">
              @switch($a['type'])
              @case('kesaksian_create') <i class="bi bi-pencil-square" style="color: var(--jemaat-purple);"></i> @break

                @case('like') <i class="bi bi-heart-fill text-danger"></i> @break
                @case('bookmark') <i class="bi bi-bookmark-fill" style="color: var(--jemaat-primary-dark);"></i> @break
                @case('done') <i class="bi bi-check-circle-fill text-success"></i> @break
                @case('refleksi') <i class="bi bi-pen-fill" style="color: var(--jemaat-purple);"></i> @break
                @case('share_khotbah') <i class="bi bi-share-fill" style="color: var(--jemaat-primary);"></i> @break
                @case('kesaksian_like') <i class="bi bi-heart-fill text-danger"></i> @break
                @case('kesaksian_share') <i class="bi bi-share-fill" style="color: var(--jemaat-primary);"></i> @break
                @case('report_kesaksian') <i class="bi bi-flag-fill text-dark"></i> @break
                @default <i class="bi bi-dot"></i>
              @endswitch
            </div>
            <div class="activity-content">
              <p class="activity-text">
  @if(!empty($a['title']) && !empty($a['subject']))
    {{ $a['title'] }}
    <span class="activity-subject">{{ $a['subject'] }}</span>
  @elseif(!empty($a['title']))
    {{ $a['title'] }}
  @endif
</p>

              @php
                $createdAt = ($a['created_at'] instanceof \Carbon\Carbon) ? $a['created_at'] : \Carbon\Carbon::parse($a['created_at']);
              @endphp
              <small class="activity-time">{{ $createdAt->diffForHumans() }}</small>
            </div>
          </a>
        @empty
          <div class="list-empty-state">
            <i class="bi bi-clock-history"></i>
            <p>Belum ada aktivitas</p>
            <small>Mulai jelajahi khotbah dan kesaksian!</small>
          </div>
        @endforelse
      </div>
    </div>
  </div>

</div>
@endsection

@push('styles')
<style>
/* ========================================
   JEMAAT DASHBOARD - MODERN CARD DESIGN
   ======================================== */

/* ========== BASE LAYOUT ========== */
.dashboard-container {
  padding: 24px;
  max-width: 1400px;
  margin: 0 auto;
}
.activity-subject {
  font-weight: 700;
  color: var(--jemaat-primary);
}

/* ========== PAGE HEADER ========== */
.jemaat-page-header {
  background: linear-gradient(135deg, var(--jemaat-primary) 0%, var(--jemaat-primary-dark) 100%);
  border-radius: var(--jemaat-radius-xl);
  padding: 32px;
  margin-bottom: 24px;
  box-shadow: var(--jemaat-shadow-primary);
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.jemaat-page-header::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 300px;
  height: 300px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  filter: blur(40px);
}

.jemaat-page-header::after {
  content: '';
  position: absolute;
  bottom: -30%;
  left: -5%;
  width: 250px;
  height: 250px;
  background: rgba(255, 255, 255, 0.08);
  border-radius: 50%;
  filter: blur(35px);
}

.header-content {
  position: relative;
  z-index: 1;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 20px;
}

.header-icon {
  width: 64px;
  height: 64px;
  background: rgba(255, 255, 255, 0.25);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-radius: var(--jemaat-radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  color: white;
  flex-shrink: 0;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.header-text {
  flex: 1;
}

.header-title {
  font-size: 28px;
  font-weight: 700;
  color: white;
  margin: 0 0 8px 0;
  line-height: 1.3;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.header-subtitle {
  font-size: 15px;
  color: rgba(255, 255, 255, 0.95);
  margin: 0;
  line-height: 1.5;
  text-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
}

/* ========== STATS GRID ========== */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
  margin-bottom: 24px;
}

.stat-card {
  background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF6 100%);
  border-radius: var(--jemaat-radius-lg);
  padding: 24px;
  box-shadow: var(--jemaat-shadow-card);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border: 1px solid var(--jemaat-border-light);
  display: flex;
  flex-direction: column;
  gap: 16px;
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--jemaat-primary), #FFE9A8);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--jemaat-shadow-card-hover);
  border-color: rgba(244, 196, 48, 0.2);
}

.stat-card:hover::before {
  opacity: 1;
}

.stat-icon-wrap {
  width: 56px;
  height: 56px;
  border-radius: var(--jemaat-radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
}

.stat-icon-wrap.khotbah {
  background: linear-gradient(135deg, rgba(244, 196, 48, 0.2), rgba(244, 196, 48, 0.08));
  color: var(--jemaat-primary-dark);
  border: 1px solid rgba(244, 196, 48, 0.15);
}

.stat-icon-wrap.success {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.08));
  color: var(--jemaat-success);
  border: 1px solid rgba(16, 185, 129, 0.15);
}

.stat-icon-wrap.kesaksian {
  background: linear-gradient(135deg, rgba(78, 205, 196, 0.2), rgba(78, 205, 196, 0.08));
  color: var(--jemaat-accent);
  border: 1px solid rgba(78, 205, 196, 0.15);
}

.stat-card:hover .stat-icon-wrap {
  transform: scale(1.05);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
}

.stat-content {
  flex: 1;
}

.stat-label {
  font-size: 13px;
  font-weight: 600;
  color: var(--jemaat-text-muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin: 0 0 8px 0;
}

.stat-number {
  font-size: 36px;
  font-weight: 700;
  color: var(--jemaat-text-main);
  margin: 0;
  line-height: 1;
}

.stat-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 14px;
  font-weight: 600;
  color: var(--jemaat-primary-dark);
  text-decoration: none;
  transition: all 0.2s ease;
  padding: 6px 0;
}

.stat-link:hover {
  color: var(--jemaat-primary);
  gap: 8px;
}

.stat-link i {
  font-size: 12px;
  transition: transform 0.2s ease;
}

.stat-link:hover i {
  transform: translateX(3px);
}

/* ========== CONTENT CARDS ========== */
.content-card {
  background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF6 100%);
  border-radius: var(--jemaat-radius-lg);
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
  overflow: hidden;
  margin-bottom: 24px;
  transition: all 0.3s ease;
  position: relative;
}

.content-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--jemaat-primary), #FFE9A8);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.content-card:hover::before {
  opacity: 1;
}

.card-header-jemaat {
  padding: 20px 24px;
  border-bottom: 1px solid var(--jemaat-border-light);
  display: flex;
  align-items: center;
  gap: 12px;
  background: rgba(255, 255, 255, 0.5);
}

.header-icon-sm {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, var(--jemaat-primary-soft), rgba(255, 244, 204, 0.6));
  border-radius: var(--jemaat-radius-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--jemaat-primary-dark);
  font-size: 18px;
  border: 1px solid rgba(244, 196, 48, 0.2);
  box-shadow: 0 2px 8px rgba(244, 196, 48, 0.12);
}

.card-title-jemaat {
  font-size: 18px;
  font-weight: 700;
  color: var(--jemaat-text-main);
  margin: 0;
}

.card-body-jemaat {
  padding: 24px;
  background: white;
}

.card-body-jemaat.p-0 {
  padding: 0;
}

/* ========== QUICK ACTIONS ========== */
.quick-actions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
}

.action-card {
  background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF6 100%);
  border: 1px solid var(--jemaat-border-light);
  border-radius: var(--jemaat-radius-md);
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 16px;
  text-decoration: none;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
  position: relative;
  overflow: hidden;
}

.action-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  width: 3px;
  background: var(--jemaat-primary);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.action-card:hover {
  border-color: var(--jemaat-primary);
  background: var(--jemaat-primary-soft);
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(244, 196, 48, 0.15);
}

.action-card:hover::before {
  opacity: 1;
}

.action-icon {
  font-size: 36px;
  line-height: 1;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.08));
}

.action-text {
  flex: 1;
}

.action-title {
  font-size: 16px;
  font-weight: 700;
  color: var(--jemaat-text-main);
  margin: 0 0 4px 0;
}

.action-desc {
  font-size: 13px;
  color: var(--jemaat-text-muted);
  margin: 0;
}

/* ========== CONTENT GRID ========== */
.content-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
  gap: 24px;
  margin-bottom: 24px;
}

/* ========== LIST GROUP ========== */
.list-group-jemaat {
  list-style: none;
  padding: 0;
  margin: 0;
}

.list-item-jemaat {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px 24px;
  border-bottom: 1px solid var(--jemaat-border-light);
  text-decoration: none;
  transition: all 0.2s ease;
  position: relative;
}

.list-item-jemaat::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 3px;
  background: var(--jemaat-primary);
  opacity: 0;
  transition: opacity 0.2s ease;
}

.list-item-jemaat:last-child {
  border-bottom: none;
}

.list-item-jemaat:hover {
  background: linear-gradient(90deg, var(--jemaat-primary-soft) 0%, transparent 100%);
}

.list-item-jemaat:hover::before {
  opacity: 1;
}

.list-item-content {
  flex: 1;
  min-width: 0;
}

.list-item-title {
  font-size: 15px;
  font-weight: 700;
  color: var(--jemaat-text-main);
  margin: 0 0 8px 0;
  line-height: 1.4;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.list-item-meta {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
  margin-bottom: 8px;
}

.meta-text {
  font-size: 13px;
  color: var(--jemaat-text-muted);
  display: flex;
  align-items: center;
  gap: 4px;
}

.meta-text i {
  font-size: 12px;
}

.meta-divider {
  color: var(--jemaat-border);
  font-size: 12px;
}

.list-item-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.tag-badge {
  display: inline-block;
  padding: 4px 10px;
  background: linear-gradient(135deg, var(--jemaat-primary-soft), rgba(255, 244, 204, 0.7));
  color: var(--jemaat-primary-dark);
  border-radius: 12px;
  font-size: 11px;
  font-weight: 600;
  border: 1px solid rgba(244, 196, 48, 0.2);
}

.list-item-stat {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 14px;
  font-weight: 600;
  color: var(--jemaat-text-muted);
  flex-shrink: 0;
}

.list-item-stat i {
  font-size: 16px;
}

/* ========== EMPTY STATE ========== */
.list-empty-state {
  padding: 60px 24px;
  text-align: center;
  color: var(--jemaat-text-muted);
  background: linear-gradient(180deg, rgba(255, 253, 246, 0.5) 0%, transparent 100%);
}

.list-empty-state i {
  font-size: 48px;
  color: var(--jemaat-primary);
  opacity: 0.4;
  margin-bottom: 16px;
  display: block;
  filter: drop-shadow(0 2px 8px rgba(244, 196, 48, 0.2));
}

.list-empty-state p {
  font-size: 16px;
  font-weight: 600;
  color: var(--jemaat-text-main);
  margin: 0 0 8px 0;
}

.list-empty-state small {
  font-size: 13px;
  color: var(--jemaat-text-muted);
}

/* ========== ACTIVITY ITEMS ========== */
.activity-item {
  display: flex;
  align-items: flex-start;
  gap: 16px;
}

.activity-icon {
  width: 40px;
  height: 40px;
  background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF6 100%);
  border: 1px solid var(--jemaat-border-light);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  flex-shrink: 0;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
}

.activity-content {
  flex: 1;
  min-width: 0;
}

.activity-text {
  font-size: 14px;
  color: var(--jemaat-text-main);
  margin: 0 0 4px 0;
  line-height: 1.5;
}

.activity-text strong {
  font-weight: 700;
  color: var(--jemaat-primary-dark);
}

.activity-time {
  font-size: 12px;
  color: var(--jemaat-text-muted);
}

@media (max-width: 768px) {

  /* ===== CONTAINER ===== */
  .dashboard-container {
    padding: 14px;
  }

  /* ===== HEADER ===== */
  .jemaat-page-header {
    padding: 18px;
    border-radius: 16px;
  }

  .header-left {
    gap: 12px;
  }

  .header-title {
    font-size: 18px;
    line-height: 1.3;
  }

  .header-subtitle {
    font-size: 13px;
  }

  /* ===== STATS CARD (UBAH JADI RINGKAS) ===== */
  .stats-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .stat-card {
    padding: 14px 16px;
    flex-direction: row;
    align-items: center;
    gap: 14px;
  }

  .stat-icon-wrap {
    width: 44px;
    height: 44px;
    font-size: 20px;
    flex-shrink: 0;
  }

  .stat-content {
    flex: 1;
  }

  .stat-label {
    font-size: 11px;
    margin-bottom: 4px;
  }

  .stat-number {
    font-size: 24px;
    font-weight: 800;
  }

  .stat-link {
    font-size: 12px;
    padding: 0;
  }

  /* ===== QUICK ACTION ===== */
  .quick-actions-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
  }

  .action-card {
    padding: 14px;
    gap: 10px;
  }

  .action-icon {
    font-size: 28px;
  }

  .action-title {
    font-size: 14px;
  }

  .action-desc {
    font-size: 12px;
  }

  /* ===== CONTENT GRID ===== */
  .content-grid {
    grid-template-columns: 1fr;
    gap: 16px;
  }

  /* ===== CONTENT CARD ===== */
  .content-card {
    margin-bottom: 16px;
  }

  .card-header-jemaat {
    padding: 14px 16px;
  }

  .card-title-jemaat {
    font-size: 15px;
  }

  .card-body-jemaat {
    padding: 14px;
  }

  /* ===== LIST ITEM ===== */
  .list-item-jemaat {
    padding: 14px 16px;
    gap: 12px;
  }

  .list-item-title {
    font-size: 14px;
    margin-bottom: 6px;
  }

  .list-item-meta {
    font-size: 12px;
    gap: 6px;
  }

  .list-item-stat {
    font-size: 12px;
  }

  /* ===== ACTIVITY ===== */
  .activity-icon {
    width: 34px;
    height: 34px;
    font-size: 14px;
  }

  .activity-text {
    font-size: 13px;
  }

  .activity-time {
    font-size: 11px;
  }
}


/* =====================================================
   SMALL MOBILE (≤ 576px)
   ===================================================== */
@media (max-width: 576px) {

  /* HEADER */
  .header-title {
    font-size: 16px;
  }

  .header-subtitle {
    font-size: 12px;
  }

  /* QUICK ACTION → 1 KOLOM */
  .quick-actions-grid {
    grid-template-columns: 1fr;
  }

  .action-card {
    flex-direction: row;
    text-align: left;
  }

  /* META LIST JADI STACK */
  .list-item-meta {
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
  }

  .meta-divider {
    display: none;
  }

  /* EMPTY STATE */
  .list-empty-state {
    padding: 40px 16px;
  }

  .list-empty-state i {
    font-size: 36px;
  }

  .list-empty-state p {
    font-size: 14px;
  }

  .list-empty-state small {
    font-size: 12px;
  }
}
</style>
@endpush
