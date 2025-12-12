@extends('layouts.admin')

@section('title', 'Unggah Khotbah Baru')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Unggah Khotbah Baru</h1>
        <p class="text-muted mb-0">Langkah 1: Upload Audio & Metadata</p>
    </div>
    <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi Kesalahan:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <form id="khotbahUploadForm" action="{{ route('admin.khotbah.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-3">
                <!-- Audio File Upload -->
                <div class="col-12">
                    <label for="audio_file" class="form-label fw-bold">File Audio Khotbah <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="audio_file" name="audio_file" accept=".mp3,.wav,.m4a" required>
                    <small class="form-text text-muted">Format: MP3, WAV, atau M4A. Maksimal 50MB.</small>
                </div>

                <!-- Judul -->
                <div class="col-md-6">
                    <label for="judul" class="form-label fw-bold">Judul Khotbah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                </div>

                <!-- Nama Pengkhotbah -->
                <div class="col-md-6">
                    <label for="nama_pengkhotbah" class="form-label fw-bold">Nama Pengkhotbah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_pengkhotbah" name="nama_pengkhotbah" value="{{ old('nama_pengkhotbah') }}" required>
                </div>

                <!-- Tanggal Khotbah -->
                <div class="col-md-6">
                    <label for="tanggal_khotbah" class="form-label fw-bold">Tanggal Khotbah <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="tanggal_khotbah" name="tanggal_khotbah" value="{{ old('tanggal_khotbah') }}" required>
                    @error('tanggal_khotbah')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.khotbah.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload & Proses Selanjutnya
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Upload/Process Progress Modal -->
<div class="modal fade" id="uploadProgressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Memproses Audio Khotbah…</h5>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2">Jangan tutup halaman ini. Proses biasanya memakan waktu 1–3 menit tergantung durasi audio.</p>

                <div class="progress mb-3" style="height: 18px;">
                    <div id="uploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 10%">10%</div>
                </div>

                <ul class="list-unstyled small mb-0">
                    <li id="step-upload" class="mb-1"><span class="me-1">•</span>Mengunggah audio</li>
                    <li id="step-stt" class="mb-1 text-muted"><span class="me-1">•</span>Menjalankan Speech‑to‑Text</li>
                    <li id="step-sum" class="mb-1 text-muted"><span class="me-1">•</span>Meringkas (TextRank)</li>
                </ul>

                <div class="mt-3 text-end">
                    <span class="text-muted">Waktu berlalu: <span id="elapsedTime">0:00</span></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" disabled>Sedang diproses…</button>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
        // Progress modal on submit
        const form = document.getElementById('khotbahUploadForm');
        const progressModalEl = document.getElementById('uploadProgressModal');
        let modalInstance = null;
        let progressTimer = null;
        let elapsedTimer = null;
        let progress = 10; // start at 10%
        let seconds = 0;

        function setStepState(stepId, state) {
            const el = document.getElementById(stepId);
            if (!el) return;
            if (state === 'active') {
                el.classList.remove('text-muted');
                el.classList.add('fw-semibold');
            } else if (state === 'done') {
                el.classList.remove('text-muted');
                el.classList.remove('fw-semibold');
                el.innerHTML = '✓ ' + el.textContent.replace(/^•\s*/, '');
            } else {
                el.classList.add('text-muted');
                el.classList.remove('fw-semibold');
            }
        }

        function formatElapsed(sec) {
            const m = Math.floor(sec / 60);
            const s = sec % 60;
            return m + ':' + String(s).padStart(2, '0');
        }

        if (form) {
            form.addEventListener('submit', function() {
                // Show modal
                if (window.bootstrap) {
                    modalInstance = bootstrap.Modal.getOrCreateInstance(progressModalEl);
                    modalInstance.show();
                } else {
                    progressModalEl.classList.add('show');
                    progressModalEl.style.display = 'block';
                }

                // Initialize steps
                setStepState('step-upload', 'active');
                setStepState('step-stt', 'pending');
                setStepState('step-sum', 'pending');

                // Animate progress bar (indeterminate style up to 95%)
                const bar = document.getElementById('uploadProgressBar');
                progressTimer = setInterval(() => {
                    // Advance faster at start, slower later
                    const increment = progress < 60 ? 2 : (progress < 85 ? 1 : 0.5);
                    progress = Math.min(progress + increment, 95);
                    bar.style.width = progress + '%';
                    bar.textContent = Math.round(progress) + '%';

                    // Step transitions based on progress
                    if (progress >= 25) setStepState('step-upload', 'done');
                    if (progress >= 25 && progress < 70) setStepState('step-stt', 'active');
                    if (progress >= 70) { setStepState('step-stt', 'done'); setStepState('step-sum', 'active'); }
                }, 500);

                // Elapsed timer
                const elapsedEl = document.getElementById('elapsedTime');
                elapsedTimer = setInterval(() => {
                    seconds += 1;
                    elapsedEl.textContent = formatElapsed(seconds);
                }, 1000);
            }, { once: true });
        }
});
</script>
@endpush