{{-- resources/views/jemaat/khotbah/sudah-dibaca.blade.php --}}

@extends('layouts.jemaat')
@section('title', 'Khotbah Sudah Dibaca')

@section('content')

<!-- ================= HERO ================= -->
<div class="page-hero mb-5">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <a href="{{ route('jemaat.dashboard') }}" class="btn-icon-back">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali</span>
    </a>
  </div>
  <h2 class="page-title">Khotbah Sudah Dibaca</h2>
  <p class="page-subtitle">{{ $khotbahs->total() }} khotbah telah Anda selesaikan</p>
</div>

<!-- ================= LIST ================= -->
<div class="row g-4 mb-5">
@forelse($khotbahs as $khotbah)
@php
  $durasi = $khotbah->durasi;
  $estimasi = $khotbah->estimasi;
  $compareLabel = null;
  $compareClass = null;

  if ($durasi && $estimasi) {
    if ($durasi < $estimasi) {
      $compareLabel = 'Lebih Cepat';
      $compareClass = 'compare-faster';
    } elseif ($durasi == $estimasi) {
      $compareLabel = 'Tepat Waktu';
      $compareClass = 'compare-ontime';
    } else {
      $compareLabel = 'Lebih Lama';
      $compareClass = 'compare-longer';
    }
  }
@endphp

<div class="col-lg-6">
  <div class="jemaat-khotbah-card">

    <!-- BADGES -->
    <div class="card-badges-row">
      <span class="completion-badge-modern">
        <i class="bi bi-check-circle-fill"></i> Selesai
      </span>
      @if($khotbah->topiks->count())
        <span class="topik-pill-modern">{{ $khotbah->topiks->first()->nama_topik }}</span>
      @endif
    </div>

    <!-- TITLE -->
    <a href="{{ route('khotbah.show',$khotbah->id_khotbah) }}" class="text-decoration-none">
      <h3 class="jemaat-card-title">{{ $khotbah->judul }}</h3>
    </a>

    <!-- META -->
    <div class="jemaat-card-meta">
      <span><i class="bi bi-person"></i> {{ $khotbah->nama_pengkhotbah_display }}</span>
      <span><i class="bi bi-calendar3"></i>
        {{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->locale('id')->translatedFormat('d F Y') }}
      </span>
    </div>

    <!-- DURASI -->
    @if($durasi)
    <div class="duration-section">
      <div class="duration-left">
        <i class="bi bi-clock-history"></i>
        <span>Durasi baca: <strong>{{ $durasi }} menit</strong></span>
      </div>
      @if($compareLabel)
        <span class="compare-badge-modern {{ $compareClass }}">{{ $compareLabel }}</span>
      @endif
    </div>
    @endif

    <!-- SUB META -->
    @if($khotbah->selesai)
      <div class="meta-subtle">
        Selesai {{ \Carbon\Carbon::parse($khotbah->selesai)->locale('id')->diffForHumans() }}
      </div>
    @endif

    <!-- SUMMARY -->
    <p class="jemaat-card-summary">
      {{ Str::limit($khotbah->ringkasan_awal ?? $khotbah->ringkasan_final, 140) }}
    </p>

    <!-- ACTION -->
    <a href="{{ route('khotbah.show',$khotbah->id_khotbah) }}" class="btn-read-modern">
      <i class="bi bi-journal-text me-2"></i> Lihat Khotbah
    </a>

  </div>
</div>
@empty
<div class="col-12">
  <div class="empty-state-modern">
    <div class="empty-icon">📖</div>
    <h5>Belum ada catatan selesai</h5>
    <p>Mulai baca khotbah untuk mencatat kemajuan Anda.</p>
    <a href="{{ route('khotbah.index') }}" class="btn-read-modern mt-4">
      <i class="bi bi-book-half me-2"></i>Lihat Khotbah
    </a>
  </div>
</div>
@endforelse
</div>

@endsection


@push('styles')
<style>
/* ===== CSS VARIABLES ===== */
:root {
  --jemaat-primary: #F4C430;
  --jemaat-accent: #4ECDC4;
  --jemaat-surface-warm: #FFFDF6;
  --jemaat-surface-soft: #F8FAFC;
  --jemaat-border-light: rgba(0, 0, 0, 0.06);
  --jemaat-text-main: #2D2D2D;
  --jemaat-text-muted: #6B7280;
  --jemaat-radius-md: 12px;
  --jemaat-radius-lg: 16px;
  --jemaat-shadow-card: 0 2px 8px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.06);
  --jemaat-shadow-card-hover: 0 8px 16px rgba(0, 0, 0, 0.08), 0 2px 4px rgba(0, 0, 0, 0.06);
}

/* ===== HERO ===== */
.page-hero {
  padding: 8px 0;
}

.btn-icon-back {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 14px;
  background: var(--jemaat-surface-soft);
  border: 1px solid var(--jemaat-border-light);
  border-radius: var(--jemaat-radius-md);
  color: var(--jemaat-text-main);
  text-decoration: none;
  font-weight: 600;
  font-size: 0.9rem;
  transition: all 0.3s ease;
}

.btn-icon-back:hover {
  background: rgba(244, 196, 48, 0.15);
  border-color: var(--jemaat-primary);
  color: var(--jemaat-primary);
}

.page-title {
  font-size: 2rem;
  font-weight: 800;
  color: var(--jemaat-text-main);
  margin-bottom: 8px;
}

.page-subtitle {
  font-size: 1rem;
  color: var(--jemaat-text-muted);
  margin-bottom: 0;
}

/* ===== KHOTBAH CARD ===== */
.jemaat-khotbah-card {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  border-radius: var(--jemaat-radius-lg);
  padding: 24px;
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.jemaat-khotbah-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #10B981, #059669);
  opacity: 0.85;
}

.jemaat-khotbah-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--jemaat-shadow-card-hover);
  border-color: rgba(78, 205, 196, 0.2);
}

/* ===== BADGES ===== */
.card-badges-row {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 1rem;
  flex-wrap: wrap;
}

.completion-badge-modern {
  display: inline-flex;
  align-items: center;
  gap: 0.375rem;
  padding: 0.375rem 0.75rem;
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(5, 150, 105, 0.12));
  color: #065F46;
  border: 1px solid rgba(16, 185, 129, 0.3);
  border-radius: 999px;
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.completion-badge-modern svg {
  width: 12px;
  height: 12px;
}

.topik-pill-modern {
  display: inline-flex;
  align-items: center;
  padding: 0.375rem 0.75rem;
  background: linear-gradient(135deg, rgba(244, 196, 48, 0.15), rgba(255, 217, 61, 0.12));
  color: #92400E;
  border: 1px solid rgba(244, 196, 48, 0.3);
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* ===== TITLE ===== */
.jemaat-card-title {
  font-weight: 700;
  font-size: 1.12rem;
  line-height: 1.4;
  color: #1F2937;
  margin-bottom: 6px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* ===== META ===== */
.jemaat-card-meta {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 0.8rem;
  color: #6B7280;
  margin-bottom: 12px;
}

.jemaat-card-meta svg {
  margin-right: 4px;
}

.jemaat-card-meta span + span {
  position: relative;
  padding-left: 14px;
}

.jemaat-card-meta span + span::before {
  content: '\2022';
  position: absolute;
  left: 4px;
  color: #D1D5DB;
}

.meta-subtle {
  font-size: 0.8rem;
  color: var(--jemaat-text-muted);
  margin-bottom: 12px;
}

/* ===== DURATION SECTION ===== */
.duration-section {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 12px 14px;
  border-radius: var(--jemaat-radius-md);
  background: rgba(78, 205, 196, 0.08);
  border: 1px solid rgba(78, 205, 196, 0.25);
  margin-bottom: 12px;
}

.duration-left {
  display: flex;
  align-items: center;
  gap: 10px;
  color: var(--jemaat-text-main);
}

.duration-text {
  font-size: 0.95rem;
  color: var(--jemaat-text-main);
}



/* ===== SUMMARY ===== */
.jemaat-card-summary {
  font-size: 0.9rem;
  color: var(--jemaat-text-muted);
  line-height: 1.6;
  margin-bottom: 16px;
  flex: 1;
}

/* ===== BUTTON ===== */
.btn-read-modern {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 46px;
  border-radius: var(--jemaat-radius-md);
  background: linear-gradient(135deg, var(--jemaat-accent), #44A08D);
  color: white;
  font-weight: 700;
  font-size: 0.9rem;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(78, 205, 196, 0.25);
  transition: all 0.3s ease;
}

.btn-read-modern:hover {
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(78, 205, 196, 0.35);
}

/* ===== EMPTY STATE ===== */
.empty-state-modern {
  background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
  padding: 80px 40px;
  text-align: center;
  border-radius: var(--jemaat-radius-lg);
  box-shadow: var(--jemaat-shadow-card);
  border: 1px solid var(--jemaat-border-light);
}

.empty-icon {
  font-size: 4rem;
  color: var(--jemaat-accent);
  margin-bottom: 16px;
  font-weight: 700;
}

.empty-state-modern h5 {
  color: var(--jemaat-text-main);
  font-weight: 700;
  margin-bottom: 8px;
}

.empty-state-modern p {
  color: var(--jemaat-text-muted);
  margin-bottom: 0;
}

.compare-badge-modern{
  padding:4px 12px;
  border-radius:999px;
  font-size:.65rem;
  font-weight:700;
  white-space:nowrap;
}

.compare-faster{background:#E7F8F0;color:#065F46;}
.compare-ontime{background:#FFF4D6;color:#92400E;}
.compare-longer{background:#E6F0FF;color:#1E3A8A;}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .page-title {
    font-size: 1.5rem;
  }

  .jemaat-khotbah-card {
    padding: 20px;
  }

  .jemaat-card-title{
  font-size:1.15rem;
  font-weight:800;
  line-height:1.4;
  color:#1F2937;
  margin-bottom:6px;
}

.jemaat-card-meta{
  display:flex;
  flex-wrap:wrap;
  gap:14px;
  font-size:.8rem;
  color:#6B7280;
  margin-bottom:12px;
}

.duration-section{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  padding:12px 14px;
  border-radius:12px;
  background:rgba(78,205,196,.08);
  border:1px solid rgba(78,205,196,.25);
  margin-bottom:12px;
}



@media(max-width:768px){
  .duration-section{
    flex-wrap:wrap;
  }
}


  .duration-section {
    flex-direction: column;
    align-items: flex-start;
  }

  .empty-state-modern {
    padding: 60px 20px;
  }

  .empty-icon {
    font-size: 3rem;
  }
}
</style>
@endpush
