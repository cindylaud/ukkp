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
        <audio controls style="max-width:300px;">
            <source src="{{ asset('storage/' . $khotbah->audio_file) }}" type="audio/mpeg">
        </audio>

        <!-- Tombol manual re-run STT -->
        <form action="{{ route('admin.khotbah.runstt', $khotbah) }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-primary btn-sm">
                🎙️ Proses Speech-to-Text Ulang
            </button>
        </form>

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
    const evtSource = new EventSource(`http://127.0.0.1:8000/stream-stt?file_path={{ urlencode(storage_path('app/public/' . $khotbah->audio_file)) }}`);
    const progressBar = document.getElementById('progressBar');
    const sttStatus = document.getElementById('sttStatus');
    const liveText = document.getElementById('liveText');
    const transkrip = document.getElementById('transkripAwal');
    const ringkasan = document.getElementById('ringkasanAwal');

    evtSource.onmessage = function (event) {
        const data = JSON.parse(event.data || '{}');

        if (data.text) {
            liveText.innerHTML += data.text + ' ';
            transkrip.value += data.text + ' ';
            liveText.scrollTop = liveText.scrollHeight;
        }

        if (data.progress) {
            progressBar.style.width = data.progress + '%';
            progressBar.innerText = data.progress + '%';
        }

        if (data.summary) {
            ringkasan.value = data.summary;
            sttStatus.innerHTML = '<i class="fas fa-check text-success"></i> Proses selesai ✅';
            evtSource.close();
        }

        if (data.error) {
            sttStatus.innerHTML = '<span class="text-danger">Gagal: ' + data.error + '</span>';
            evtSource.close();
        }
    };

    evtSource.onerror = function () {
        sttStatus.innerHTML = '<span class="text-danger">Koneksi terputus ke server STT.</span>';
        evtSource.close();
    };
});
</script>
@endpush
