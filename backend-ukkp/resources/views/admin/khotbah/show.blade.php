@extends('layouts.admin')

@section('title', 'Detail Khotbah')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Detail Khotbah</h1>
        <p class="text-muted mb-0">{{ $khotbah->judul }}</p>
    </div>
    <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-secondary">Kembali ke Daftar</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Informasi Umum Khotbah -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Khotbah</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Judul:</th>
                        <td>{{ $khotbah->judul }}</td>
                    </tr>
                    <tr>
                        <th>Pengkhotbah:</th>
                        <td>{{ $khotbah->nama_pengkhotbah }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal:</th>
                        <td>{{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @php
                                $statusBadge = match($khotbah->statusKhotbah->nama_status) {
                                    'Draft' => 'secondary',
                                    'Menunggu Gembala' => 'warning',
                                    'Revisi' => 'danger',
                                    'Disetujui' => 'info',
                                    'Dipublikasikan' => 'success',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statusBadge }}">{{ $khotbah->statusKhotbah->nama_status }}</span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Estimasi Durasi:</th>
                        <td>
                            @if($khotbah->estimasi)
                                {{ $khotbah->estimasi }} menit
                            @else
                                <span class="text-muted">Belum dihitung</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Topik:</th>
                        <td>
                            @foreach($khotbah->topiks as $topik)
                                <span class="badge bg-info">{{ $topik->nama_topik }}</span>
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <th>Audio File:</th>
                        <td>
                            @if(!empty($audioUrl))
                                <audio controls style="max-width: 100%;">
                                    <source src="{{ $audioUrl }}" type="audio/mpeg">
                                    Browser Anda tidak mendukung audio.
                                </audio>
                            @elseif($khotbah->audio_file)
                                <span class="text-muted">Audio tersimpan: {{ $khotbah->audio_file }}</span>
                            @else
                                <span class="text-muted">Tidak tersedia</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Ayat Referensi:</th>
                        <td>
                            @if($khotbah->ayatReferensis->count() > 0)
                                <ul class="list-unstyled mb-0">
                                    @foreach($khotbah->ayatReferensis->take(3) as $ayat)
                                        <li><small>{{ $ayat->kitab }} {{ $ayat->pasal }}:{{ $ayat->ayat }}</small></li>
                                    @endforeach
                                    @if($khotbah->ayatReferensis->count() > 3)
                                        <li><small class="text-muted">+{{ $khotbah->ayatReferensis->count() - 3 }} lainnya</small></li>
                                    @endif
                                </ul>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Validasi Gembala -->
@if($latestValidasi)
<div class="card mb-4 border-warning">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="fas fa-clipboard-check"></i> Validasi Gembala Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Validator:</strong> {{ $latestValidasi->user->nama_lengkap ?? 'N/A' }}</p>
                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($latestValidasi->tanggal_validasi)->format('d F Y H:i') }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Catatan:</strong></p>
                <p class="text-muted">{{ $latestValidasi->catatan ?: 'Tidak ada catatan' }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Comparison: Awal vs Final -->
<div class="row mb-4">
    <!-- Transkrip -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0">Transkrip Awal (Admin)</h6>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->transkrip_awal ?: 'Belum tersedia' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card h-100 border-primary">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">Transkrip Final (Gembala)</h6>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @if($khotbah->transkrip_final)
                    <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->transkrip_final }}</p>
                @else
                    <p class="text-muted">Belum divalidasi oleh gembala</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Ringkasan -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0">Ringkasan Awal (Admin)</h6>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->ringkasan_awal ?: 'Belum tersedia' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card h-100 border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">Ringkasan Final (Gembala)</h6>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @if($khotbah->ringkasan_final)
                    <p style="white-space: pre-wrap; font-family: monospace; font-size: 13px;">{{ $khotbah->ringkasan_final }}</p>
                @else
                    <p class="text-muted">Belum divalidasi oleh gembala</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="d-flex justify-content-end gap-2">
    @if($khotbah->statusKhotbah->nama_status == 'Revisi')
        <form action="{{ route('admin.khotbah.accept-revision', $khotbah) }}" method="POST" onsubmit="return confirm('Terima revisi dari gembala dan hitung estimasi durasi?')">
            @csrf
            <button type="submit" class="btn btn-success btn-lg">
                <i class="fas fa-check-circle"></i> Terima Revisi & Hitung Estimasi
            </button>
        </form>
    @endif
    
    @if(in_array($khotbah->statusKhotbah->nama_status, ['Disetujui', 'Revisi']) && $khotbah->estimasi)
        <form action="{{ route('admin.khotbah.publish', $khotbah) }}" method="POST" onsubmit="return confirm('Publikasikan khotbah ini untuk jemaat?')">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-cloud-upload-alt"></i> Publikasikan
            </button>
        </form>
    @endif
    
    <a href="{{ route('admin.khotbah.edit', $khotbah) }}" class="btn btn-warning btn-lg">
        <i class="fas fa-edit"></i> Edit
    </a>
</div>

@endsection

@push('styles')
<style>
    .table th {
        font-weight: 600;
    }
    .card-body p {
        margin-bottom: 0.5rem;
    }
</style>
@endpush
