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

@if(empty($khotbah->transkrip_awal) || empty($khotbah->ringkasan_awal))
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body text-center py-4">
            <div class="mb-2">
                <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
            </div>
            <h5 class="mb-1">⏳ Memproses audio khotbah</h5>
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Silakan tunggu beberapa saat.</p>
        </div>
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
                                $statusDisplay = $khotbah->getStatusDisplay();
                            @endphp
                            <span class="badge" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }}; border: none;">
                                {{ $statusDisplay['label'] }}
                            </span>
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
                                @php
                                // Group consecutive verses by kitab and pasal
                                $groupedAyats = [];
                                foreach($khotbah->ayatReferensis->sortBy(['kitab', 'pasal', 'ayat']) as $ayat) {
                                    $key = $ayat->kitab . '|' . $ayat->pasal;
                                    if (!isset($groupedAyats[$key])) {
                                        $groupedAyats[$key] = [
                                            'kitab' => $ayat->kitab,
                                            'pasal' => $ayat->pasal,
                                            'ayats' => []
                                        ];
                                    }
                                    $groupedAyats[$key]['ayats'][] = (int)$ayat->ayat;
                                }

                                // Convert to consecutive ranges
                                $ranges = [];
                                foreach($groupedAyats as $group) {
                                    sort($group['ayats']);
                                    $ayatRanges = [];
                                    $start = $group['ayats'][0];
                                    $end = $start;
                                    
                                    for($i = 1; $i < count($group['ayats']); $i++) {
                                        if($group['ayats'][$i] == $end + 1) {
                                            $end = $group['ayats'][$i];
                                        } else {
                                            $ayatRanges[] = $start == $end ? $start : "{$start}–{$end}";
                                            $start = $group['ayats'][$i];
                                            $end = $start;
                                        }
                                    }
                                    $ayatRanges[] = $start == $end ? $start : "{$start}–{$end}";

                                    $kitabName = $kitabMapping[$group['kitab']] ?? $group['kitab'];
                                    $ranges[] = "{$kitabName} {$group['pasal']}:" . implode(', ', $ayatRanges);
                                }
                                @endphp
                                <ul class="list-unstyled mb-0">
                                    @foreach(array_slice($ranges, 0, 3) as $range)
                                        <li><small>{{ $range }}</small></li>
                                    @endforeach
                                    @if(count($ranges) > 3)
                                        <li><small class="text-muted">+{{ count($ranges) - 3 }} lainnya</small></li>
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
                <p><strong>Validator:</strong> {{ $latestValidasi->user->nama ?? 'N/A' }}</p>
                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($latestValidasi->tanggal_validasi)->format('d F Y') }}</p>
                <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($latestValidasi->tanggal_validasi)->format('H:i') }}</p>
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
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Ringkasan Awal (Admin)</h6>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <!-- No progress UI / polling -->

                <textarea id="ringkasan_awal" class="form-control" style="font-size: 13px; min-height: 250px; font-family: monospace;" readonly>{{ $khotbah->ringkasan_awal ?: '' }}</textarea>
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
<div class="d-flex justify-content-end gap-2" style="position: relative; z-index: 10;">
    @if($khotbah->id_status_khotbah == \App\Models\StatusKhotbah::VALIDASI_GEMBALA)
        <form id="formAcceptRevision" action="{{ route('admin.khotbah.accept-revision', $khotbah) }}" method="POST" style="display: inline-block;">
            @csrf
            <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#modalAcceptRevisionConfirm" style="cursor: pointer;">
                <i class="fas fa-check-circle"></i> Setujui & Siapkan Publikasi
            </button>
        </form>
    @endif
    
    @if($khotbah->id_status_khotbah == \App\Models\StatusKhotbah::SIAP_DIPUBLIKASI)
        <form id="formPublish" action="{{ route('admin.khotbah.publish', $khotbah) }}" method="POST" style="display: inline-block;">
            @csrf
            <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#modalPublishConfirm" style="cursor: pointer; pointer-events: all;">
                <i class="fas fa-cloud-upload-alt"></i> Publikasikan
            </button>
        </form>
    @endif
    
    <a href="{{ route('admin.khotbah.edit', $khotbah) }}" class="btn btn-warning btn-lg">
        <i class="fas fa-edit"></i> Edit
    </a>
</div>

<!-- Modal Konfirmasi Terima Revisi -->
<div class="modal fade" id="modalAcceptRevisionConfirm" tabindex="-1" aria-labelledby="modalAcceptRevisionLabel" aria-hidden="true" style="z-index: 9999;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-dark" style="background-color: #FEF3C7;">
                <h5 class="modal-title" id="modalAcceptRevisionLabel">
                    <i class="fas fa-check-circle" style="color: #92400E;"></i> Konfirmasi Terima Revisi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-circle" style="font-size: 48px; color: #F59E0B;"></i>
                </div>
                <p class="mb-2"><strong>Anda akan menerima revisi dari gembala dan mengubah status khotbah menjadi Siap Dipublikasi.</strong></p>
                <p class="text-muted small mb-0">
                    Pastikan seluruh isi sudah sesuai sebelum melanjutkan. Status akan berubah menjadi <strong>Siap Dipublikasi</strong> dan khotbah siap untuk dipublikasikan ke jemaat.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn btn-success" onclick="document.getElementById('formAcceptRevision').submit();">
                    <i class="fas fa-check"></i> Ya, Terima Revisi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Publikasi -->
<div class="modal fade" id="modalPublishConfirm" tabindex="-1" aria-labelledby="modalPublishLabel" aria-hidden="true" style="z-index: 9999;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalPublishLabel">
                    <i class="fas fa-cloud-upload-alt"></i> Publikasikan Khotbah
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-circle text-warning" style="font-size: 48px;"></i>
                </div>
                <p class="mb-2"><strong>Apakah Anda yakin ingin mempublikasikan khotbah ini untuk jemaat?</strong></p>
                <p class="text-muted small mb-0">
                    Setelah dipublikasikan, khotbah akan dapat diakses oleh jemaat dan status akan berubah menjadi <strong>Dipublikasi</strong>.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('formPublish').submit();">
                    <i class="fas fa-check"></i> Ya, Publikasikan
                </button>
            </div>
        </div>
    </div>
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

    /* Progress Bar Styling */
    /* No summary progress UI */

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .progress { display: none; }

    #btnRingkasan {
        background-color: #fff;
        border: 1px solid #dee2e6;
        color: #495057;
        font-size: 0.875rem;
        padding: 0.25rem 0.75rem;
        transition: all 0.2s ease;
    }

    #btnRingkasan:hover:not(:disabled) {
        background-color: #e7f3f8;
        border-color: #17a2b8;
        color: #17a2b8;
    }

    #btnRingkasan:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
        border-width: 0.2em;
    }
</style>
@endpush

@push('scripts')
<script>
    // Fallback load Bootstrap jika bundle Vite belum ter-load (misal npm dev/build belum jalan)
    (function loadBootstrapFallback() {
        if (typeof window.bootstrap === 'undefined') {
            console.warn('Bootstrap tidak terdeteksi, memuat dari CDN...');
            const cdnCss = document.createElement('link');
            cdnCss.rel = 'stylesheet';
            cdnCss.href = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
            document.head.appendChild(cdnCss);

            const cdnJs = document.createElement('script');
            cdnJs.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
            cdnJs.onload = () => console.log('Bootstrap CDN loaded');
            document.head.appendChild(cdnJs);
        }
    })();

    const khotbahId = {{ $khotbah->id_khotbah }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // No polling; page will be refreshed by user when ready

    // Debug: Cek Bootstrap loaded
    console.log('Bootstrap check:', typeof bootstrap !== 'undefined' ? 'LOADED ✓' : 'NOT LOADED ✗');
    if (typeof bootstrap !== 'undefined') {
        console.log('✓ Modal siap digunakan dengan data-bs-toggle');
    }
</script>
@endpush