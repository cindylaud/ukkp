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

        <!-- Tombol Staged Processing -->
        <div class="mt-3">
            @if(empty($khotbah->processing_status) || $khotbah->processing_status === 'error')
                <!-- Stage 1: STT + Cleaning -->
                <button type="button" id="btnStartProcessing" class="btn btn-primary">
                    <i class="fas fa-play-circle"></i> Mulai Proses (STT + Cleaning)
                </button>
            @elseif($khotbah->processing_status === 'cleaned')
                <!-- Stage 2: Summarization -->
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Transkrip sudah dibersihkan! 
                </div>
                <button type="button" id="btnStartSummary" class="btn btn-success">
                    <i class="fas fa-file-alt"></i> Buat Ringkasan
                </button>
            @elseif($khotbah->processing_status === 'done')
                <div class="alert alert-info">
                    <i class="fas fa-check-circle"></i> Proses selesai! Transkrip & ringkasan sudah tersedia.
                </div>
                <button type="button" id="btnReprocess" class="btn btn-outline-primary btn-sm">
                    🔄 Proses Ulang (STT + Cleaning)
                </button>
                <button type="button" id="btnResummarize" class="btn btn-outline-success btn-sm">
                    🔄 Ringkas Ulang
                </button>
            @endif
        </div>

        <!-- 🔹 Error Alert (Hidden by default) -->
        <div id="errorAlert" class="alert alert-danger mt-3" style="display:none;">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h6 class="alert-heading mb-2">
                        <i class="fas fa-exclamation-triangle"></i> Proses Gagal
                    </h6>
                    <p id="errorMessage" class="mb-2"></p>
                    <details id="errorDetails" style="display:none;">
                        <summary class="cursor-pointer text-muted small">Tampilkan detail teknis</summary>
                        <pre id="errorDetailsContent" class="small mt-2 p-2 bg-light border rounded" style="max-height:200px;overflow-y:auto;white-space:pre-wrap;"></pre>
                    </details>
                </div>
                <button type="button" class="btn-close" onclick="document.getElementById('errorAlert').style.display='none'"></button>
            </div>
            <div class="mt-2">
                <button type="button" id="btnRetryFromError" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-redo"></i> Coba Lagi
                </button>
            </div>
        </div>

        <!-- 🔹 Progress Bar -->
        <div class="mt-3">
            <div class="progress" style="height: 18px;">
                <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width:0%">0%</div>
            </div>
            <div id="sttStatus" class="small text-muted mt-2">
                <i class="fas fa-spinner fa-spin me-1"></i> Menjalankan Speech-to-Text...
            </div>
        </div>

        <!-- 🔹 Real-time Live Text -->
        <div id="liveText" class="border rounded p-2 mt-3" style="height:180px; overflow-y:auto; background:#fafafa; white-space:pre-wrap;">
            Menunggu hasil transkripsi...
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
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const progressBar = document.getElementById('progressBar');
    const sttStatus = document.getElementById('sttStatus');
    const liveText = document.getElementById('liveText');
    const transkrip = document.getElementById('transkripAwal');
    const ringkasan = document.getElementById('ringkasanAwal');
    const khotbahId = {{ $khotbah->id_khotbah }};

    // Button handlers
    const btnStartProcessing = document.getElementById('btnStartProcessing');
    const btnStartSummary = document.getElementById('btnStartSummary');
    const btnReprocess = document.getElementById('btnReprocess');
    const btnResummarize = document.getElementById('btnResummarize');

    if (btnStartProcessing) {
        btnStartProcessing.addEventListener('click', async () => {
            btnStartProcessing.disabled = true;
            btnStartProcessing.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memulai...';
            try {
                const res = await fetch(`/api/khotbah/${khotbahId}/process`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
                const data = await res.json();
                if (data.success) {
                    sttStatus.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Proses STT + Cleaning dimulai...';
                    startPolling();
                } else {
                    alert(data.message || 'Gagal memulai proses');
                    btnStartProcessing.disabled = false;
                    btnStartProcessing.innerHTML = '<i class="fas fa-play-circle"></i> Mulai Proses (STT + Cleaning)';
                }
            } catch (e) {
                alert('Error: ' + e.message);
                btnStartProcessing.disabled = false;
            }
        });
    }

    if (btnStartSummary) {
        btnStartSummary.addEventListener('click', async () => {
            btnStartSummary.disabled = true;
            btnStartSummary.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat ringkasan...';
            try {
                const res = await fetch(`/api/khotbah/${khotbahId}/summarize`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
                const data = await res.json();
                if (data.success) {
                    sttStatus.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Proses ringkasan dimulai...';
                    startPolling();
                } else {
                    alert(data.message || 'Gagal membuat ringkasan');
                    btnStartSummary.disabled = false;
                    btnStartSummary.innerHTML = '<i class="fas fa-file-alt"></i> Buat Ringkasan';
                }
            } catch (e) {
                alert('Error: ' + e.message);
                btnStartSummary.disabled = false;
            }
        });
    }

    if (btnReprocess) {
        btnReprocess.addEventListener('click', async () => {
            if (!confirm('Yakin ingin proses ulang? Transkrip lama akan diganti.')) return;
            btnReprocess.disabled = true;
            try {
                const res = await fetch(`/api/khotbah/${khotbahId}/process`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
                const data = await res.json();
                if (data.success) location.reload();
                else alert(data.message);
            } catch (e) { alert('Error: ' + e.message); }
        });
    }

    if (btnResummarize) {
        btnResummarize.addEventListener('click', async () => {
            if (!confirm('Yakin ingin ringkas ulang?')) return;
            btnResummarize.disabled = true;
            try {
                const res = await fetch(`/api/khotbah/${khotbahId}/summarize`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
                const data = await res.json();
                if (data.success) location.reload();
                else alert(data.message);
            } catch (e) { alert('Error: ' + e.message); }
        });
    }

    let pollingActive = false;

    function startPolling() {
        if (pollingActive) return;
        pollingActive = true;
        poll();
    }

    async function poll() {
        if (!pollingActive) return;
        try {
            const res = await fetch(`{{ route('admin.khotbah.progress', $khotbah->id_khotbah) }}`);
            const data = await res.json();
            const p = data.percent ?? 0;
            progressBar.style.width = p + '%';
            progressBar.innerText = p + '%';

            if (data.message) {
                sttStatus.innerHTML = data.message;
            }

            // Update textareas if available
            if (data.transkrip_awal) {
                transkrip.value = data.transkrip_awal;
            }
            if (data.ringkasan_awal) {
                ringkasan.value = data.ringkasan_awal;
            }

            // Handle errors with detailed display
            if (data.is_error) {
                showError(data.error_details || data.message || 'Terjadi kesalahan', data.status);
                sttStatus.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Proses gagal. Lihat detail error di atas.</span>';
                progressBar.classList.remove('bg-info');
                progressBar.classList.add('bg-danger');
                pollingActive = false;
                return;
            }

            if (data.status === 'cleaned') {
                sttStatus.innerHTML = '<i class="fas fa-check text-success"></i> Transkrip sudah dibersihkan! Klik tombol "Buat Ringkasan" untuk melanjutkan.';
                pollingActive = false;
                setTimeout(() => location.reload(), 2000); // Reload to show summarize button
                return;
            }
            if (data.status === 'done') {
                sttStatus.innerHTML = '<i class="fas fa-check text-success"></i> Proses selesai ✅';
                pollingActive = false;
                setTimeout(() => location.reload(), 2000);
                return;
            }
            setTimeout(poll, 3000);
        } catch (e) {
            setTimeout(poll, 5000);
        }
    }

    function showError(errorMsg, status) {
        const errorAlert = document.getElementById('errorAlert');
        const errorMessage = document.getElementById('errorMessage');
        const errorDetails = document.getElementById('errorDetails');
        const errorDetailsContent = document.getElementById('errorDetailsContent');
        const btnRetry = document.getElementById('btnRetryFromError');

        // Parse error message
        let shortMsg = errorMsg;
        let detailMsg = '';
        
        // Try to extract HTTP error details
        const httpMatch = errorMsg.match(/HTTP (\d+)\):\s*(.+)/);
        if (httpMatch) {
            shortMsg = `HTTP ${httpMatch[1]} Error`;
            detailMsg = httpMatch[2];
        } else if (errorMsg.includes('Client error:')) {
            const parts = errorMsg.split('resulted in a');
            shortMsg = parts[1] ? parts[1].trim() : errorMsg;
            detailMsg = errorMsg;
        }

        errorMessage.textContent = shortMsg;
        
        if (detailMsg && detailMsg !== shortMsg) {
            errorDetailsContent.textContent = detailMsg;
            errorDetails.style.display = 'block';
        } else if (errorMsg.length > 100) {
            errorDetailsContent.textContent = errorMsg;
            errorDetails.style.display = 'block';
        } else {
            errorDetails.style.display = 'none';
        }

        // Setup retry button based on error stage
        btnRetry.onclick = () => {
            errorAlert.style.display = 'none';
            if (status === 'summary-error') {
                // Retry summarization
                if (btnStartSummary) btnStartSummary.click();
                else if (btnResummarize) btnResummarize.click();
            } else {
                // Retry full processing
                if (btnStartProcessing) btnStartProcessing.click();
                else if (btnReprocess) btnReprocess.click();
            }
        };

        errorAlert.style.display = 'block';
    }

    // Auto-start polling if processing
    const currentStatus = '{{ $khotbah->processing_status }}';
    if (['running-stt', 'running-clean', 'running-summary'].includes(currentStatus)) {
        startPolling();
    }

    // Show error on load if already in error state
    if (['error', 'summary-error'].includes(currentStatus)) {
        const errorMsg = '{{ addslashes($khotbah->processing_message ?? "Terjadi kesalahan") }}';
        showError(errorMsg, currentStatus);
        progressBar.style.width = '100%';
        progressBar.classList.remove('bg-info');
        progressBar.classList.add('bg-danger');
        progressBar.innerText = 'Gagal';
        sttStatus.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Proses gagal. Lihat detail error di atas.</span>';
    }
});
</script>
@endpush
