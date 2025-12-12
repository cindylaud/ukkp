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
                <div class="alert alert-info">
                    <i class="fas fa-spinner fa-spin me-2"></i> 
                    <strong>Proses Speech-to-Text sedang berjalan...</strong>
                    <p class="mb-0 mt-1 small">Sistem sedang memproses audio menjadi teks. Halaman ini akan otomatis update.</p>
                </div>

                <!-- Progress Bar -->
                <div id="progress-container" class="mt-3">
                    <label class="fw-bold mb-1">Progress Speech-to-Text</label>
                    <div class="progress" style="height: 20px;">
                        <div id="progress-bar"
                             class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                             role="progressbar"
                             style="width: 0%;"
                             aria-valuenow="0"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            0%
                        </div>
                    </div>
                    <div class="mt-1 text-muted" id="progress-label">
                        Memulai proses Speech-to-Text...
                    </div>
                </div>
            @else
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> 
                    <strong>Transkrip berhasil dibuat!</strong>
                </div>

                {{-- Button Ringkas (muncul kalau transkrip_awal sudah ada) --}}
                @if(empty($khotbah->ringkasan_awal))
                    <button id="btnRingkasanProcess" type="button" class="btn btn-success">
                        <i class="fas fa-align-left"></i> Buat Ringkasan
                    </button>
                @else
                    <div class="alert alert-success mt-2">
                        <i class="fas fa-check-circle me-2"></i> 
                        <strong>Ringkasan sudah tersedia!</strong>
                    </div>
                    
                    {{-- Re-summarize button --}}
                    <button id="btnRingkasanProcess" type="button" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-redo"></i> Ringkas Ulang
                    </button>
                @endif

                {{-- Progress Bar Container (Hidden by default) --}}
                <div id="summary-progress-container" class="mt-3 d-none">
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

    #btnRingkasanProcess {
        background-color: #fff;
        border: 1px solid #dee2e6;
        color: #495057;
        font-size: 0.95rem;
        padding: 0.35rem 0.9rem;
        transition: all 0.2s ease;
    }

    #btnRingkasanProcess:hover:not(:disabled) {
        background-color: #e7f3f8;
        border-color: #17a2b8;
        color: #17a2b8;
    }

    #btnRingkasanProcess:disabled {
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
document.addEventListener('DOMContentLoaded', function () {
    const transkrip = document.getElementById('transkripAwal');
    const ringkasan = document.getElementById('ringkasanAwal');
    const khotbahId = {{ $khotbah->id_khotbah }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const summaryStatus = @json($khotbah->summary_status);

    // ========== STT PROGRESS BAR ==========
    let fakeProgress = 0;
    let progressInterval;

    // Mulai fake progress otomatis
    function startFakeProgress() {
        progressInterval = setInterval(() => {
            if (fakeProgress < 85) {
                fakeProgress += 1;
                updateProgressUI(fakeProgress, "Mengonversi audio menjadi teks...");
            }
        }, 600); // 0.6 detik per 1%
    }

    // Update tampilan progress bar STT
    function updateProgressUI(value, text) {
        let bar = document.getElementById("progress-bar");
        let label = document.getElementById("progress-label");
        if (!bar) return;

        bar.style.width = value + "%";
        bar.setAttribute("aria-valuenow", value);
        bar.textContent = value + "%";
        if (label) label.innerText = text;
    }

    // Selesaikan progress ketika STT selesai
    function finishProgress() {
        clearInterval(progressInterval);
        fakeProgress = 100;

        updateProgressUI(100, "Speech-to-Text selesai!");

        let bar = document.getElementById("progress-bar");
        if (bar) {
            bar.classList.remove("bg-info");
            bar.classList.add("bg-success");
            bar.classList.remove("progress-bar-animated");
        }
    }

    // ========== POLLING STT ==========
    let pollingActive = false;
    
    @if(empty($khotbah->transkrip_awal))
        // Auto-start polling and fake progress if no transcript yet
        pollingActive = true;
        startFakeProgress();
        poll();
    @endif

    function poll() {
        if (!pollingActive) return;
        
        fetch(`{{ route('admin.khotbah.progress', $khotbah->id_khotbah) }}`)
            .then(response => response.json())
            .then(data => {
                // Cek apakah transkrip sudah tersedia
                if (data.transkrip_awal && data.transkrip_awal.length > 0) {
                    finishProgress();
                    pollingActive = false;
                    
                    // Reload halaman setelah 2 detik untuk menampilkan hasil
                    setTimeout(() => location.reload(), 2000);
                } else {
                    // Lanjut polling setelah 3 detik
                    setTimeout(poll, 3000);
                }
            })
            .catch(() => {
                // Retry after error
                if (pollingActive) {
                    setTimeout(poll, 5000);
                }
            });
    }

    // ========== RINGKASAN PROGRESS BAR ==========
    const btnRingkasanProcess = document.getElementById('btnRingkasanProcess');
    if (btnRingkasanProcess) {
        btnRingkasanProcess.addEventListener('click', handleRingkasanClick);
    }

    // Auto-show progress bar if summary already processing (page reload)
    if (summaryStatus === 'processing') {
        const container = document.getElementById('summary-progress-container');
        if (container) container.classList.remove('d-none');

        updateSummaryProgressUI(30, 'Model sedang memproses ringkasan...');
        if (btnRingkasanProcess) {
            btnRingkasanProcess.disabled = true;
            btnRingkasanProcess.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sedang merangkum...';
        }
        startPollingSummary();
    }

    function handleRingkasanClick() {
        const btn = document.getElementById('btnRingkasanProcess');
        
        // Validasi CSRF token
        if (!csrfToken) {
            alert('CSRF token tidak ditemukan. Silakan refresh halaman.');
            console.error('CSRF token missing');
            return;
        }
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sedang merangkum...';

        // Show progress bar
        document.getElementById('summary-progress-container').classList.remove('d-none');
        updateSummaryProgressUI(10, 'Mengirim data ke server...');

        // Call Laravel to queue summarization
        fetch(`/admin/khotbah/${khotbahId}/summarize`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                return response.text().then(text => {
                    throw new Error(`HTTP ${response.status}: ${text}`);
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Success:', data);
            if (data.status === 'success') {
                startPollingSummary();
            } else {
                throw new Error(data.message || 'Unknown error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            updateSummaryProgressUI(0, 'Error: ' + error.message);
            
            // Hide progress bar after 3 seconds
            setTimeout(() => {
                document.getElementById('summary-progress-container').classList.add('d-none');
            }, 3000);
            
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-align-left"></i> Buat Ringkasan';
        });
    }

    function startPollingSummary() {
        updateSummaryProgressUI(30, 'Model sedang memproses ringkasan...');

        const interval = setInterval(() => {
            fetch(`/admin/khotbah/${khotbahId}/summary-status`, {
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
                        updateSummaryProgressUI(60, 'Ringkasan sedang dibuat...');
                    }

                    if (summaryStatus === 'done') {
                        clearInterval(interval);
                        updateSummaryProgressUI(100, 'Ringkasan selesai!');

                        // Update textarea dengan ringkasan
                        if (ringkasan) {
                            ringkasan.value = summary;
                        }

                        // Auto-reload halaman setelah 2 detik (sama seperti transkrip)
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    }
                }
            })
            .catch(error => console.error('Polling error:', error));
        }, 2000); // Poll every 2 seconds

        // Safety timeout after 5 minutes
        setTimeout(() => {
            clearInterval(interval);
            if (!ringkasan.value) {
                updateSummaryProgressUI(0, 'Timeout: Ringkasan terlalu lama. Silakan coba lagi.');
                const btn = document.getElementById('btnRingkasanProcess');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-align-left"></i> Buat Ringkasan';
            }
        }, 5 * 60 * 1000);
    }

    function updateSummaryProgressUI(value, text) {
        const progressBar = document.getElementById('summary-progress-bar');
        const progressText = document.getElementById('summary-progress-text');

        if (!progressBar) return;

        // Add some randomness to progress between 30-90%
        if (value > 30 && value < 90) {
            value = Math.min(value + Math.random() * 15, 89);
        }

        progressBar.style.width = Math.round(value) + '%';
        progressBar.setAttribute('aria-valuenow', Math.round(value));
        progressText.textContent = text;
    }
});
</script>
@endpush
