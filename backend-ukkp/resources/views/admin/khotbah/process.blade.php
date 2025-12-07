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
                    <form method="POST" action="{{ route('admin.khotbah.summarize', $khotbah) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-align-left"></i> Buat Ringkasan
                        </button>
                    </form>
                @else
                    <div class="alert alert-success mt-2">
                        <i class="fas fa-check-circle me-2"></i> 
                        <strong>Ringkasan sudah tersedia!</strong>
                    </div>
                    
                    {{-- Re-summarize button --}}
                    <form method="POST" action="{{ route('admin.khotbah.summarize', $khotbah) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-redo"></i> Ringkas Ulang
                        </button>
                    </form>
                @endif
            @endif
        </div>

    </div>
</div>

<form action="{{ route('admin.khotbah.send-to-gembala', $khotbah) }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Transkrip Awal</h5>
                </div>
                <div class="card-body">
                    <textarea class="form-control" name="transkrip_awal" id="transkripAwal" rows="20" required>{{ old('transkrip_awal', $khotbah->transkrip_awal) }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-align-left"></i> Ringkasan Awal</h5>
                </div>
                <div class="card-body">
                    <textarea class="form-control" name="ringkasan_awal" id="ringkasanAwal" rows="20" required>{{ old('ringkasan_awal', $khotbah->ringkasan_awal) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-paper-plane"></i> Kirim ke Gembala
        </button>
    </div>
</form>

<!-- Display Results Section -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="mt-3">
            <label class="form-label"><strong>Transkrip Awal (hasil STT + cleaning)</strong></label>
            <textarea class="form-control" rows="10" readonly>{{ $khotbah->transkrip_awal }}</textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mt-3">
            <label class="form-label"><strong>Ringkasan Awal (TextRank)</strong></label>
            <textarea class="form-control" rows="10" readonly>{{ $khotbah->ringkasan_awal }}</textarea>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const transkrip = document.getElementById('transkripAwal');
    const ringkasan = document.getElementById('ringkasanAwal');
    const khotbahId = {{ $khotbah->id_khotbah }};

    // ========== PROGRESS BAR ==========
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

    // Update tampilan progress bar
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

    // ========== POLLING ==========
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
});
</script>
@endpush
