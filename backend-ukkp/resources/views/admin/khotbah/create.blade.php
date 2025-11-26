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
                
                <!-- Topik Khotbah - Multiple Selection -->
                <div class="col-12">
                    <label class="form-label fw-bold">Topik Khotbah <span class="text-danger">*</span></label>
                    <small class="form-text text-muted d-block mb-2">Pilih minimal 1 topik (bisa lebih dari 1)</small>
                    <div class="row">
                        @foreach($topiks as $topik)
                            <div class="col-md-3 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="topik[]" value="{{ $topik->id_topik_khotbah }}" id="topik{{ $topik->id_topik_khotbah }}" {{ is_array(old('topik')) && in_array($topik->id_topik_khotbah, old('topik')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="topik{{ $topik->id_topik_khotbah }}">
                                        {{ $topik->nama_topik }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Ayat Referensi - Optional -->
                <div class="col-12">
                    <label class="form-label fw-bold">Ayat Referensi <span class="text-muted">(Opsional)</span></label>
                    <small class="form-text text-muted d-block mb-2">Tambahkan ayat Alkitab yang direferensikan (bisa diisi setelah proses STT)</small>
                    
                    <div class="ayat-referensi-container" id="ayatContainer">
                        <!-- Ayat rows will be added here -->
                    </div>
                    
                    <button type="button" class="btn btn-outline-success btn-sm" id="addAyatBtn">
                        <i class="fas fa-plus"></i> Tambah Ayat Referensi
                    </button>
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
    let ayatIndex = 0;
    const container = document.getElementById('ayatContainer');
    const addBtn = document.getElementById('addAyatBtn');
    
    // Add new ayat referensi row
    addBtn.addEventListener('click', function() {
        const newRow = document.createElement('div');
        newRow.className = 'ayat-referensi-row mb-3 p-3 border rounded bg-light';
        newRow.dataset.index = ayatIndex;
        newRow.innerHTML = `
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label small">Kitab</label>
                    <select class="form-select kitab-select" name="ayat_referensi[${ayatIndex}][kitab]" data-index="${ayatIndex}">
                        <option value="">Pilih Kitab</option>
                        @foreach($kitabs as $singkatan => $namaLengkap)
                            <option value="{{ $singkatan }}">{{ $namaLengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Pasal</label>
                    <select class="form-select pasal-select" name="ayat_referensi[${ayatIndex}][pasal]" data-index="${ayatIndex}" disabled>
                        <option value="">Pilih Pasal</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Ayat</label>
                    <select class="form-select ayat-select" name="ayat_referensi[${ayatIndex}][id_ayat]" data-index="${ayatIndex}" disabled>
                        <option value="">Pilih Ayat</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm w-100 remove-ayat" title="Hapus">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="ayat-preview mt-2 text-muted small" style="display: none;">
                <strong class="ayat-reference"></strong>: <span class="ayat-text"></span>
            </div>
        `;
        container.appendChild(newRow);
        ayatIndex++;
    });
    
    // Remove ayat referensi row
    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-ayat')) {
            e.target.closest('.ayat-referensi-row').remove();
        }
    });
    
    // Handle kitab change - load pasal
    container.addEventListener('change', function(e) {
        if (e.target.classList.contains('kitab-select')) {
            const index = e.target.dataset.index;
            const kitab = e.target.value;
            const pasalSelect = container.querySelector(`.pasal-select[data-index="${index}"]`);
            const ayatSelect = container.querySelector(`.ayat-select[data-index="${index}"]`);
            const preview = e.target.closest('.ayat-referensi-row').querySelector('.ayat-preview');
            
            if (kitab) {
                fetch(`{{ url('admin/api/ayat/pasal') }}/${encodeURIComponent(kitab)}`)
                    .then(response => response.json())
                    .then(data => {
                        pasalSelect.innerHTML = '<option value="">Pilih Pasal</option>';
                        data.forEach(pasal => {
                            pasalSelect.innerHTML += `<option value="${pasal}">${pasal}</option>`;
                        });
                        pasalSelect.disabled = false;
                        ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                        ayatSelect.disabled = true;
                        preview.style.display = 'none';
                    })
                    .catch(error => {
                        console.error('Error loading pasal:', error);
                        alert('Gagal memuat daftar pasal');
                    });
            } else {
                pasalSelect.innerHTML = '<option value="">Pilih Pasal</option>';
                pasalSelect.disabled = true;
                ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                ayatSelect.disabled = true;
                preview.style.display = 'none';
            }
        }
        
        // Handle pasal change - load ayat
        if (e.target.classList.contains('pasal-select')) {
            const index = e.target.dataset.index;
            const pasal = e.target.value;
            const kitabSelect = container.querySelector(`.kitab-select[data-index="${index}"]`);
            const kitab = kitabSelect.value;
            const ayatSelect = container.querySelector(`.ayat-select[data-index="${index}"]`);
            const preview = e.target.closest('.ayat-referensi-row').querySelector('.ayat-preview');
            
            if (kitab && pasal) {
                fetch(`{{ url('admin/api/ayat/ayat') }}/${encodeURIComponent(kitab)}/${pasal}`)
                    .then(response => response.json())
                    .then(data => {
                        ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                        data.forEach(ayat => {
                            const option = document.createElement('option');
                            option.value = ayat.id_ayat_referensi;
                            option.textContent = ayat.ayat;
                            option.dataset.firman = ayat.firman;
                            ayatSelect.appendChild(option);
                        });
                        ayatSelect.disabled = false;
                        preview.style.display = 'none';
                    })
                    .catch(error => {
                        console.error('Error loading ayat:', error);
                        alert('Gagal memuat daftar ayat');
                    });
            } else {
                ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                ayatSelect.disabled = true;
                preview.style.display = 'none';
            }
        }
        
        // Handle ayat change - show preview
        if (e.target.classList.contains('ayat-select')) {
            const index = e.target.dataset.index;
            const selectedOption = e.target.options[e.target.selectedIndex];
            const kitabSelect = container.querySelector(`.kitab-select[data-index="${index}"]`);
            const pasalSelect = container.querySelector(`.pasal-select[data-index="${index}"]`);
            const preview = e.target.closest('.ayat-referensi-row').querySelector('.ayat-preview');
            
            if (selectedOption.value && selectedOption.dataset.firman) {
                const kitabText = kitabSelect.options[kitabSelect.selectedIndex].text;
                const pasal = pasalSelect.value;
                const ayatNum = selectedOption.textContent;
                const firman = selectedOption.dataset.firman;
                
                preview.querySelector('.ayat-reference').textContent = `${kitabText} ${pasal}:${ayatNum}`;
                preview.querySelector('.ayat-text').textContent = firman;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }
    });
    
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