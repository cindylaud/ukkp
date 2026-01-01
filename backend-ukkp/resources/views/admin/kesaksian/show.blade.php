@extends('layouts.admin')

@section('title', 'Detail Kesaksian')

@section('content')
<div class="page-header mb-4">
  <div class="page-header-left">
    <h1 class="page-title">Detail Kesaksian Jemaat</h1>
    <p class="page-subtitle">
      Informasi lengkap kesaksian dan hasil proses moderasi
    </p>
  </div>

  <a href="{{ route('admin.kesaksian.index') }}"
     class="btn btn-outline-secondary btn-sm btn-back">
    <i class="bi bi-arrow-left"></i>
    Kembali ke Daftar
  </a>
</div>


<div class="card">
  <div class="card-body">
    <!-- Badge Kategori -->
    @if($kesaksian->kategoriKesaksian)
      <span class="badge bg-light text-dark border mb-2">{{ $kesaksian->kategoriKesaksian->nama_kategori }}</span>
    @endif
    
    <!-- Judul -->
    <h2 class="h4 fw-bold mb-2">{{ $kesaksian->judul }}</h2>
    
    <!-- Author -->
    <div class="text-muted small mb-3">
      Ditulis oleh <strong>{{ optional($kesaksian->user)->nama ?? 'Anonim' }}</strong>
    </div>

    <!-- Meta Row (Suka & Laporan) -->
    <div class="d-flex gap-2 mb-3">
      <div class="badge bg-light text-dark border">
        ❤️ {{ $kesaksian->likes()->count() }} Suka
      </div>
      <div class="badge bg-light text-dark border">
        🚩 {{ $totalReports }} Dilaporkan
      </div>
    </div>

    <!-- Info Grid (Tanggal & Kategori) -->
    <div class="row g-2 mb-3">
      <div class="col-md-4">
        <div class="border rounded p-2" style="font-size: 13px;">
          <div class="text-muted small">Status</div>
          <strong>{{ optional($kesaksian->statusKesaksian)->nama_status ?? 'Belum diproses' }}</strong>
        </div>
      </div>
      <div class="col-md-4">
        <div class="border rounded p-2" style="font-size: 13px;">
          <div class="text-muted small">Tanggal Kesaksian</div>
          <strong>{{ $kesaksian->created_at?->translatedFormat('d M Y') ?? '-' }}</strong>
        </div>
      </div>
      <div class="col-md-4">
        <div class="border rounded p-2" style="font-size: 13px;">
          <div class="text-muted small">Kategori</div>
          <strong>{{ optional($kesaksian->kategoriKesaksian)->nama_kategori ?? '-' }}</strong>
        </div>
      </div>
    </div>

    <!-- Isi Kesaksian -->
    <div class="border rounded p-3 mb-3" style="background: #f8f9fa;">
      <h5 class="h6 fw-bold mb-3">Isi Kesaksian</h5>
      
      @if($kesaksian->tipe_penulisan === 'panduan' && $kesaksian->panduan)
        
        {{-- Tipe Panduan: Tampilkan 3 bagian --}}
        @if($kesaksian->panduan->kondisi_sebelum)
          <div class="mb-3">
            <h6 class="fw-semibold mb-2" style="font-size: 14px; color: #495057;">Kondisi Sebelum</h6>
            <div style="font-size: 14px; line-height: 1.6; color: #333;">
              {{ $kesaksian->panduan->kondisi_sebelum }}
            </div>
          </div>
        @endif

        @if($kesaksian->panduan->perjumpaan)
          <div class="mb-3">
            <h6 class="fw-semibold mb-2" style="font-size: 14px; color: #495057;">Perjumpaan dengan Tuhan</h6>
            <div style="font-size: 14px; line-height: 1.6; color: #333;">
              {{ $kesaksian->panduan->perjumpaan }}
            </div>
          </div>
        @endif

        @if($kesaksian->panduan->kehidupan_sesudah)
          <div class="mb-3">
            <h6 class="fw-semibold mb-2" style="font-size: 14px; color: #495057;">Kehidupan Sesudah</h6>
            <div style="font-size: 14px; line-height: 1.6; color: #333;">
              {{ $kesaksian->panduan->kehidupan_sesudah }}
            </div>
          </div>
        @endif

      @else
        
        {{-- Tipe Bebas: Tampilkan hanya kehidupan_sesudah atau isi_kesaksian --}}
        <div style="font-size: 14px; line-height: 1.6; color: #333; white-space: pre-line;">
          {{ $kesaksian->panduan->kehidupan_sesudah ?? $kesaksian->isi_kesaksian }}
        </div>

      @endif
    </div>

    <!-- Notice (jika ada laporan) -->
    @if($totalReports > 0)
      <div class="alert alert-warning border-warning" style="font-size: 13px;">
        ⚠ Kesaksian ini telah dilaporkan oleh <strong>{{ $totalReports }} jemaat</strong>.
      </div>
    @endif

    <!-- Isi Laporan Jemaat -->
    @if($totalReports > 0)
      <div class="border rounded p-3 mb-3">
        <h5 class="h6 fw-bold mb-2">Isi Laporan Jemaat</h5>
        @php
          $laporanList = $kesaksian->reviews()->whereNotNull('laporan')->with('user')->get();
          $counter = 1;
        @endphp
        @foreach($laporanList as $laporan)
          <div class="py-2 {{ !$loop->first ? 'border-top' : '' }}" style="font-size: 13px;">
            <div>{{ $laporan->laporan }}</div>
            <div class="text-muted small mt-1">Pelapor #{{ $counter++ }}</div>
          </div>
        @endforeach
      </div>
    @endif

    <!-- Actions -->
    <div class="d-flex justify-content-end gap-2">
      @if($kesaksian->statusKesaksian && $kesaksian->statusKesaksian->nama_status === 'Dihapus')
        <!-- Jika sudah dihapus, tampilkan tombol Pulihkan -->
        <form action="{{ route('admin.kesaksian.moderate', $kesaksian->id_kesaksian) }}" method="POST" class="d-inline">
          @csrf
          <input type="hidden" name="action" value="pertahankan">
          <button type="submit" class="btn btn-secondary">Pulihkan</button>
        </form>
      @else
        <!-- Tombol Pertahankan & Hapus dengan logika disable based on laporan count -->
        <form action="{{ route('admin.kesaksian.moderate', $kesaksian->id_kesaksian) }}" method="POST" class="d-inline">
          @csrf
          <div class="d-flex gap-2">
            <button name="action" value="pertahankan" class="btn btn-success" type="submit" 
              @if($totalReports <= 3) disabled @endif
              @if($totalReports <= 3) title="Laporan harus lebih dari 3 untuk mengambil tindakan" @endif>
              Pertahankan
            </button>
            <button name="action" value="hapus" class="btn btn-dark" type="submit" 
              @if($totalReports <= 3) disabled @endif
              @if($totalReports <= 3) title="Laporan harus lebih dari 3 untuk mengambil tindakan" @endif
              onclick="return confirm('Yakin ingin menandai sebagai dihapus?')">
              Hapus
            </button>
          </div>
        </form>
      @endif
    </div>
  </div>
</div>

<style>
  button[disabled] {
    cursor: not-allowed !important;
    opacity: 0.5;
  }
</style>

@endsection
