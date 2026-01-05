{{-- resources/views/jemaat/dashboard.blade.php (bagian statistik card) --}}

@extends('layouts.jemaat')
@section('title', 'Dashboard Jemaat')

@section('content')
<div class="container-fluid py-5">
  <div class="row mb-5">
    <div class="col-12">
      <h1 class="fw-bold mb-1">Selamat Datang, {{ $user->nama }}</h1>
      <p class="text-muted">Kelola khotbah dan kesaksian Anda di sini</p>
    </div>
  </div>

  {{-- Statistik Cards --}}
  <div class="row g-4 mb-5">
    {{-- Card 1: Khotbah Belum Dibaca --}}
    <div class="col-lg-4 col-md-6">
      <div class="stat-card border-left-warning">
        <div class="stat-header">
          <div class="stat-icon bg-warning-light">
            <i class="bi bi-book"></i>
          </div>
          <div>
            <h6 class="stat-title mb-0">Khotbah Belum Dibaca</h6>
            <p class="text-muted small mb-0">Menunggu Anda</p>
          </div>
        </div>
        <div class="stat-body">
          <div class="stat-number">{{ $belumDibaca }}</div>
          <a href="{{ route('jemaat.khotbah.belum-dibaca') }}" class="btn btn-sm btn-outline-primary mt-3">
            Lihat <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>
      </div>
    </div>

    {{-- Card 2: Khotbah Sudah Dibaca --}}
    <div class="col-lg-4 col-md-6">
      <div class="stat-card border-left-success">
        <div class="stat-header">
          <div class="stat-icon bg-success-light">
            <i class="bi bi-check-circle"></i>
          </div>
          <div>
            <h6 class="stat-title mb-0">Khotbah Sudah Dibaca</h6>
            <p class="text-muted small mb-0">Completion</p>
          </div>
        </div>
        <div class="stat-body">
          <div class="stat-number">{{ $sudahDibaca }}</div>
          <a href="{{ route('jemaat.khotbah.sudah-dibaca') }}" class="btn btn-sm btn-outline-primary mt-3">
            Lihat <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>
      </div>
    </div>

    {{-- Card 3: Kesaksian Dibagikan --}}
    <div class="col-lg-4 col-md-6">
      <div class="stat-card border-left-info">
        <div class="stat-header">
          <div class="stat-icon bg-info-light">
            <i class="bi bi-share"></i>
          </div>
          <div>
            <h6 class="stat-title mb-0">Kesaksian Dibagikan</h6>
            <p class="text-muted small mb-0">Share Anda</p>
          </div>
        </div>
        <div class="stat-body">
          <div class="stat-number">{{ $dibagikan }}</div>
          <a href="{{ route('jemaat.kesaksian.dibagikan') }}" class="btn btn-sm btn-outline-primary mt-3">
            Lihat <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- Konten dashboard lainnya --}}

</div>

@push('styles')
<style>
  /* Stat Card Styling */
  .stat-card {
    background: #FFFFFF;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
    position: relative;
  }

  .stat-card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
  }

  .stat-card.border-left-warning {
    border-left: 4px solid #FFD93D;
  }

  .stat-card.border-left-success {
    border-left: 4px solid #10B981;
  }

  .stat-card.border-left-info {
    border-left: 4px solid #4ECDC4;
  }

  .stat-header {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1rem;
  }

  .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
  }

  .bg-warning-light {
    background: rgba(255, 217, 61, 0.15);
    color: #D4A500;
  }

  .bg-success-light {
    background: rgba(16, 185, 129, 0.15);
    color: #059669;
  }

  .bg-info-light {
    background: rgba(78, 205, 196, 0.15);
    color: #0D9488;
  }

  .stat-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1F2937;
  }

  .stat-body {
    margin-top: 1rem;
  }

  .stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #374151;
    line-height: 1;
  }

  .btn-outline-primary {
    color: #4ECDC4;
    border-color: #4ECDC4;
    font-weight: 600;
    font-size: 0.85rem;
  }

  .btn-outline-primary:hover {
    background: #4ECDC4;
    color: #FFFFFF;
    transform: translateX(2px);
  }
</style>
@endpush

@endsection
