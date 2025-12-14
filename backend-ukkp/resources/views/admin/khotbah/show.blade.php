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
                                    'Edit Admin' => 'warning',
                                    'Revisi Gembala' => 'info',
                                    'Siap Publish' => 'success',
                                    'Dipublish' => 'primary',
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
                @if(!$khotbah->ringkasan_awal)
                    <button id="btnRingkasan" type="button" class="btn btn-sm btn-light">
                        <i class="fas fa-magic"></i> Buat Ringkasan
                    </button>
                @endif
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <!-- Progress Bar (Hidden by default) -->
                <div id="summary-progress-container" class="mb-3 d-none">
                    <label class="fw-semibold small">Proses Ringkasan</label>
                    <div class="progress" style="height: 24px;">
                        <div id="summary-progress-bar" 
                             class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                             role="progressbar"
                             style="width: 5%"
                             aria-valuenow="5"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>
                    <small id="summary-progress-text" class="text-muted d-block mt-2">Menyiapkan ringkasan...</small>
                </div>

                <textarea id="ringkasan_awal" class="form-control" style="font-size: 13px; min-height: 250px; font-family: monospace;" readonly>{{ $khotbah->ringkasan_awal ?: '' }}</textarea>
                @if(!$khotbah->ringkasan_awal)
                    <p class="text-muted mt-2"><small>Klik tombol "Buat Ringkasan" untuk menghasilkan ringkasan otomatis.</small></p>
                @endif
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
    @if($khotbah->id_status_khotbah == \App\Models\StatusKhotbah::REVISI_GEMBALA)
        <form action="{{ route('admin.khotbah.accept-revision', $khotbah) }}" method="POST" onsubmit="return confirm('Terima revisi dari gembala dan ubah status menjadi Siap Publikasi?')">
            @csrf
            <button type="submit" class="btn btn-success btn-lg">
                <i class="fas fa-check-circle"></i> Setujui & Siapkan Publikasi
            </button>
        </form>
    @endif
    
    @if($khotbah->id_status_khotbah == \App\Models\StatusKhotbah::SIAP_PUBLISH)
        <form id="formPublish" action="{{ route('admin.khotbah.publish', $khotbah) }}" method="POST">
            @csrf
            <button type="button" id="btnPublikasikan" class="btn btn-primary btn-lg">
                <i class="fas fa-cloud-upload-alt"></i> Publikasikan
            </button>
        </form>
    @endif
    
    <a href="{{ route('admin.khotbah.edit', $khotbah) }}" class="btn btn-warning btn-lg">
        <i class="fas fa-edit"></i> Edit
    </a>
</div>

<!-- Modal Konfirmasi Publikasi -->
<div class="modal fade" id="modalPublishConfirm" tabindex="-1" aria-labelledby="modalPublishLabel" aria-hidden="true">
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
                    Setelah dipublikasikan, khotbah akan dapat diakses oleh jemaat dan status akan berubah menjadi <strong>Dipublish</strong>.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" id="btnConfirmPublish" class="btn btn-primary">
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
    #summary-progress-container {
        transition: all 0.4s ease;
        animation: slideDown 0.3s ease-out;
    }

    #summary-progress-bar {
        transition: width 0.6s ease;
        box-shadow: 0 2px 8px rgba(23, 162, 184, 0.3);
    }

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

    .progress {
        background-color: #f0f0f0;
        border-radius: 4px;
        overflow: hidden;
    }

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

    document.addEventListener('DOMContentLoaded', function() {
        const btnRingkasan = document.getElementById('btnRingkasan');
        if (!btnRingkasan) return;

        btnRingkasan.addEventListener('click', handleRingkasanClick);
    });

    function handleRingkasanClick() {
        const btn = document.getElementById('btnRingkasan');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sedang merangkum...';

        // Show progress bar
        document.getElementById('summary-progress-container').classList.remove('d-none');
        updateProgressUI(10, 'Mengirim data ke server...');

        // Call Laravel to queue summarization
        fetch(`/admin/khotbah/${khotbahId}/summarize`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            startPollingSummary();
        })
        .catch(error => {
            console.error('Error:', error);
            updateProgressUI(0, 'Error: Gagal mengirim data ke server');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-magic"></i> Buat Ringkasan';
        });
    }

    function startPollingSummary() {
        updateProgressUI(30, 'Model sedang memproses ringkasan...');

        const interval = setInterval(() => {
            fetch(`/api/khotbah/${khotbahId}/status`, {
                headers: {
                    'Accept': 'application/json',
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    const summaryStatus = data.data.summary_status;
                    const summary = data.data.summary;

                    if (summaryStatus === 'processing') {
                        updateProgressUI(60, 'Ringkasan sedang dibuat...');
                    }

                    if (summaryStatus === 'done') {
                        clearInterval(interval);
                        updateProgressUI(100, 'Ringkasan selesai!');

                        // Update textarea with summary
                        document.getElementById('ringkasan_awal').value = summary;

                        // Restore button
                        const btn = document.getElementById('btnRingkasan');
                        setTimeout(() => {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fas fa-magic"></i> Buat Ulang';

                            // Hide progress bar
                            setTimeout(() => {
                                document.getElementById('summary-progress-container').classList.add('d-none');
                            }, 1500);
                        }, 800);
                    }
                }
            })
            .catch(error => {
                console.error('Polling error:', error);
            });
        }, 2000);

        // Safety timeout after 5 minutes
        setTimeout(() => {
            clearInterval(interval);
            if (!document.getElementById('ringkasan_awal').value) {
                updateProgressUI(0, 'Timeout: Ringkasan terlalu lama. Silakan coba lagi.');
                const btn = document.getElementById('btnRingkasan');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-magic"></i> Buat Ringkasan';
            }
        }, 5 * 60 * 1000);
    }

    function updateProgressUI(value, text) {
        const progressBar = document.getElementById('summary-progress-bar');
        const progressText = document.getElementById('summary-progress-text');

        // Add some randomness to progress when between 30-90
        if (value > 30 && value < 90) {
            value = Math.min(value + Math.random() * 15, 89);
        }

        progressBar.style.width = Math.round(value) + '%';
        progressBar.setAttribute('aria-valuenow', Math.round(value));
        progressText.textContent = text;
    }

    // Publikasi Modal Handler
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, mencari elemen publikasi...');
        const btnPublikasikan = document.getElementById('btnPublikasikan');
        const btnConfirmPublish = document.getElementById('btnConfirmPublish');
        const formPublish = document.getElementById('formPublish');
        const modalElement = document.getElementById('modalPublishConfirm');
        
        console.log('btnPublikasikan:', btnPublikasikan);
        console.log('btnConfirmPublish:', btnConfirmPublish);
        console.log('formPublish:', formPublish);
        console.log('modalElement:', modalElement);
        console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
        
        if (btnPublikasikan) {
            btnPublikasikan.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Tombol publikasikan diklik');
                if (typeof bootstrap !== 'undefined' && modalElement) {
                    console.log('Membuka modal...');
                    const modal = new bootstrap.Modal(modalElement);
                modal.show();
                } else {
                    console.error('Bootstrap atau modal element tidak ditemukan!');
                    alert('Error: Bootstrap tidak loaded atau modal tidak ditemukan. Silakan refresh halaman.');
                }
            });
        }
        
        if (btnConfirmPublish) {
            btnConfirmPublish.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Konfirmasi publikasi');
                if (formPublish) {
                    formPublish.submit();
                }
            });
        }
    });
</script>
@endpush