@extends('layouts.admin')

@section('title', 'Proses Khotbah - STT & Ringkasan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Proses Khotbah</h1>
        <p class="text-muted mb-0">Langkah 2: Edit Transkrip & Ringkasan dari STT</p>
    </div>
    <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-secondary">Kembali ke Daftar</a>
</div>

<div class="card mb-4 border-info">
    <div class="card-body">
        <h5 class="card-title">{{ $khotbah->judul }}</h5>
        <p><strong>Pengkhotbah:</strong> {{ $khotbah->nama_pengkhotbah }}</p>
        @if(!empty($audioUrl))
            <audio controls style="max-width:300px;">
                <source src="{{ $audioUrl }}" type="audio/mpeg">
            </audio>
        @else
            <small class="text-muted">Audio: {{ $khotbah->audio_file ?? 'Tidak tersedia' }}</small>
        @endif

        <!-- Processing Status Info -->
        <div class="mt-3">
            @if(empty($khotbah->transkrip_awal))
                <div class="alert alert-light border" style="background-color: #f8f9fa;">
                    <div class="d-flex align-items-center">
                        <div class="spinner-border text-primary me-3" role="status" style="width: 1.5rem; height: 1.5rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div>
                            <h6 class="mb-1">⏳ Memproses audio khotbah</h6>
                            <p class="mb-0 text-muted small">Audio sedang diproses. Estimasi ±1–3 menit.</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> 
                    <strong>Transkrip berhasil dibuat!</strong>
                </div>

                @if(empty($khotbah->ringkasan_awal))
                    <div class="alert alert-light border mt-2" style="background-color: #f8f9fa;">
                        <div class="d-flex align-items-center">
                            <div class="spinner-border text-primary me-3" role="status" style="width: 1.5rem; height: 1.5rem;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div>
                                <h6 class="mb-1">⏳ Memproses ringkasan</h6>
                                <p class="mb-0 text-muted small">Ringkasan sedang dibuat. Estimasi ±1 menit.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-success mt-2">
                        <i class="fas fa-check-circle me-2"></i> 
                        <strong>Ringkasan sudah tersedia!</strong>
                    </div>
                @endif
            @endif
        </div>

    </div>
</div>

<div class="row">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Transkrip Awal</h5>
                </div>
                <div class="card-body">
                    <textarea class="form-control" name="transkrip_awal" id="transkripAwal" rows="20" readonly>{{ old('transkrip_awal', $khotbah->transkrip_awal) }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-align-left"></i> Ringkasan Awal</h5>
                </div>
                <div class="card-body">
                    <textarea class="form-control" name="ringkasan_awal" id="ringkasanAwal" rows="20" readonly>{{ old('ringkasan_awal', $khotbah->ringkasan_awal) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('admin.khotbah.edit', $khotbah) }}" class="btn btn-primary btn-lg">
            <i class="fas fa-edit"></i> Pergi ke Halaman Edit
        </a>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Minimal inline status styling */
    .spinner-border {
        animation: spinner-border .75s linear infinite;
    }
    
    @keyframes spinner-border {
        to { transform: rotate(360deg); }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const khotbahId = {{ $khotbah->id_khotbah }};
    
    // Auto-refresh jika belum ada transkrip/ringkasan (polling sederhana)
    @if(empty($khotbah->transkrip_awal) || empty($khotbah->ringkasan_awal))
        setTimeout(() => location.reload(), 10000); // Reload setiap 10 detik
    @endif
});
</script>
@endpush
