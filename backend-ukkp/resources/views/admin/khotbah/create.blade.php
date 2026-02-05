@extends('layouts.admin')

@section('title', 'Unggah Khotbah Baru')

@section('content')

{{-- ================= PAGE HEADER CARD ================= --}}
<div class="create-header-card mb-4">
    <div class="create-header-content">
        <div class="header-left">
            <div class="header-icon-create">
                <i class="bi bi-mic"></i>
            </div>
            <div class="header-text-create">
                <h1 class="header-title-create">Unggah Khotbah Baru</h1>
                <p class="header-subtitle-create">Langkah 1: Upload Khotbah & Metadata</p>
            </div>
        </div>
        <div class="header-actions-desktop">
            <a href="{{ route('admin.khotbah.index') }}" class="btn-back-create">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>
    <div class="header-actions-mobile">
        <a href="{{ route('admin.khotbah.index') }}" class="btn-back-create mobile-full">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>
</div>

{{-- ================= ALERTS ================= --}}
@if(session('error'))
    <div class="alert alert-danger custom-alert">{{ session('error') }}</div>
@endif
@if(session('success'))
    <div class="alert alert-success custom-alert">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger custom-alert">
        <strong>Terjadi Kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- ================= FORM CARD ================= --}}
<div class="form-card">
    <div class="form-card-header">
        <div class="form-header-icon">
            <i class="bi bi-info-circle"></i>
        </div>
        <h5 class="form-header-title">Informasi Khotbah</h5>
    </div>
    <div class="form-card-body">
        <form id="khotbahUploadForm" action="{{ route('admin.khotbah.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                {{-- Input Mode Selection (Audio vs Manual) --}}
                <div class="form-item form-item-full">
                    <label class="form-label-create">Mode Input Khotbah <span class="required">*</span></label>
                    <div class="input-mode-toggle">
                        <label class="mode-option">
                            <input type="radio" name="input_mode" value="audio" {{ old('input_mode', 'audio') === 'audio' ? 'checked' : '' }} class="mode-radio">
                            <span class="mode-label">
                                <i class="bi bi-mic"></i>
                                <span class="mode-text">
                                    <strong>Unggah Audio</strong>
                                    <small>Upload file audio khotbah</small>
                                </span>
                            </span>
                        </label>
                        <label class="mode-option">
                            <input type="radio" name="input_mode" value="manual" {{ old('input_mode') === 'manual' ? 'checked' : '' }} class="mode-radio">
                            <span class="mode-label">
                                <i class="bi bi-pencil-square"></i>
                                <span class="mode-text">
                                    <strong>Tulis Manual</strong>
                                    <small>Ketik transkrip secara langsung</small>
                                </span>
                            </span>
                        </label>
                    </div>
                </div>

                {{-- Audio File Upload (Mode Audio) --}}
                <div class="form-item form-item-full" id="audio-file-section">
                    <label for="audio_file" class="form-label-create">File Audio Khotbah <span class="required">*</span></label>
                    <input type="file" class="form-input-create @error('audio_file') is-invalid @enderror" id="audio_file" name="audio_file" accept=".mp3,.wav,.m4a">
                    <div class="form-hint">Format: MP3, WAV, atau M4A. Maksimal 50MB.</div>
                    @error('audio_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Manual Transkrip (Mode Manual) --}}
                <div class="form-item form-item-full" id="manual-transcript-section" style="display: none;">
                    <label for="transkrip_manual" class="form-label-create">Teks Transkrip Khotbah <span class="required">*</span></label>
                    <textarea class="form-input-create textarea-manual @error('transkrip_manual') is-invalid @enderror" 
                              id="transkrip_manual" 
                              name="transkrip_manual" 
                              placeholder="Silakan masukkan transkrip khotbah pada kolom ini."
                              rows="10"></textarea>
                    @error('transkrip_manual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Judul --}}
                <div class="form-item">
                    <label for="judul" class="form-label-create">Judul Khotbah <span class="required">*</span></label>
                    <input type="text" class="form-input-create @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul khotbah" required>
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Nama Pengkhotbah --}}
                <div class="form-item">
                    <label for="id_pengkhotbah" class="form-label-create">Pengkhotbah <span class="required">*</span></label>
                    <div class="select-wrapper">
                        <svg class="select-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <select class="form-select-modern @error('id_pengkhotbah') is-invalid @enderror" id="id_pengkhotbah" name="id_pengkhotbah" required>
                            <option value="" disabled {{ old('id_pengkhotbah') ? '' : 'selected' }}>Pilih Pengkhotbah</option>
                            @foreach($pengkhotbahs as $pengkhotbah)
                                <option value="{{ $pengkhotbah->id_pengkhotbah }}" {{ old('id_pengkhotbah') == $pengkhotbah->id_pengkhotbah ? 'selected' : '' }}>
                                    {{ $pengkhotbah->nama_pengkhotbah }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('id_pengkhotbah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Tanggal Khotbah --}}
                <div class="form-item">
                    <label for="tanggal_khotbah" class="form-label-create">Tanggal Khotbah <span class="required">*</span></label>
                    <input type="text" class="form-input-create date-picker @error('tanggal_khotbah') is-invalid @enderror" id="tanggal_khotbah" name="tanggal_khotbah" value="{{ old('tanggal_khotbah') }}" placeholder="Pilih tanggal" required autocomplete="off">
                    @error('tanggal_khotbah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.khotbah.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="bi bi-cloud-upload"></i>
                    <span id="submitBtnText">Upload &amp; Proses Selanjutnya</span>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
:root {
    --teal-primary: #2d6b63;
    --teal-gradient: linear-gradient(135deg, #2d6b63, #3d8b7d);
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-500: #6b7280;
    --gray-700: #374151;
    --gray-800: #1f2937;
}

/* ========== PAGE HEADER CARD ========== */
.create-header-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid var(--gray-200);
    padding: 1rem 1.25rem;
}

.create-header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1;
}

.header-icon-create {
    width: 44px;
    height: 44px;
    background: var(--teal-gradient);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.35rem;
    box-shadow: 0 2px 6px rgba(45, 107, 99, 0.18);
    flex-shrink: 0;
}

.header-text-create { flex: 1; }

.header-title-create {
    margin: 0 0 0.2rem 0;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-800);
}

.header-subtitle-create {
    margin: 0;
    font-size: 0.9rem;
    color: var(--gray-500);
}

.btn-back-create {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.55rem 1rem;
    background: #ffffff;
    color: var(--gray-700);
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-back-create:hover {
    background: var(--gray-100);
    color: var(--gray-800);
    transform: translateY(-1px);
}

.header-actions-desktop { flex-shrink: 0; }

.header-actions-mobile {
    display: none;
    margin-top: 0.8rem;
}

.mobile-full {
    width: 100%;
    justify-content: center;
}

/* ========== ALERTS ========== */
.custom-alert {
    border-radius: 10px;
    border-left: 4px solid #dc3545;
    padding: 0.9rem 1rem;
    font-size: 0.95rem;
}

/* ========== FORM CARD ========== */
.form-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    border: 1px solid var(--gray-200);
    overflow: hidden;
}

.form-card-header {
    background: var(--teal-gradient);
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.65rem;
}

.form-header-icon {
    width: 28px;
    height: 28px;
    background: rgba(255,255,255,0.2);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 0.95rem;
}

.form-header-title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: #ffffff;
}

.form-card-body {
    padding: 1.1rem 1rem 1.25rem;
}

/* ========== FORM GRID ========== */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.form-item {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.form-item-full { grid-column: 1 / -1; }

.form-label-create {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--gray-700);
    margin: 0;
}

.required { color: #dc3545; }

.form-input-create {
    width: 100%;
    padding: 0.7rem 0.95rem;
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.95rem;
    color: var(--gray-800);
    background-color: #ffffff;
    transition: all 0.2s ease;
    min-height: 44px;
    box-sizing: border-box;
}

.form-input-create:focus {
    outline: none;
    border-color: var(--teal-primary);
    box-shadow: 0 0 0 3px rgba(45, 107, 99, 0.12);
    background-color: var(--gray-50);
}

.form-input-create.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    font-size: 0.82rem;
    color: #dc3545;
}

.form-hint {
    font-size: 0.82rem;
    color: var(--gray-500);
    margin: 0;
}

/* ========== MODERN SELECT DROPDOWN WITH ICON ========== */
.select-wrapper {
    position: relative;
    width: 100%;
}

.select-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    color: var(--gray-500);
    pointer-events: none;
    z-index: 1;
}

.form-select-modern {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 3rem;
    border: 1.5px solid var(--gray-200);
    border-radius: 12px;
    font-size: 0.95rem;
    color: var(--gray-800);
    background-color: #ffffff;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 12px;
    transition: all 0.2s ease;
    min-height: 50px;
    box-sizing: border-box;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    cursor: pointer;
}

.form-select-modern:focus {
    outline: none;
    border-color: #2f7d73;
    box-shadow: 0 0 0 3px rgba(47, 125, 115, 0.15);
    background-color: var(--gray-50);
}

.form-select-modern:focus + .select-icon {
    color: #2f7d73;
}

.form-select-modern.is-invalid {
    border-color: #dc3545;
}

.form-select-modern option {
    padding: 10px;
    font-size: 0.95rem;
}

.form-select-modern option:disabled {
    color: var(--gray-400);
    font-style: italic;
}

/* ========== ACTIONS ========== */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.4rem;
}

.btn-cancel,
.btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    padding: 0.7rem 1rem;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.2s ease;
    min-height: 44px;
}

.btn-cancel {
    background: #f3f4f6;
    color: #374151;
    border-color: #e5e7eb;
}

.btn-cancel:hover {
    background: #e5e7eb;
    color: #1f2937;
}

.btn-submit {
    background: var(--teal-gradient);
    color: #ffffff;
    border: none;
    box-shadow: 0 4px 12px rgba(45, 107, 99, 0.25);
}

.btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(45, 107, 99, 0.3);
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .create-header-content { flex-direction: column; align-items: flex-start; }
    .header-actions-desktop { display: none; }
    .header-actions-mobile { display: flex; }

    .form-grid { grid-template-columns: 1fr; }

    .form-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .btn-cancel,
    .btn-submit {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .header-icon-create { width: 40px; height: 40px; font-size: 1.2rem; }
    .header-title-create { font-size: 1.1rem; }
    .header-subtitle-create { font-size: 0.85rem; }
    .form-card-body { padding: 1rem 0.9rem 1.1rem; }
}

/* ========== FLATPICKR COMPACT STYLE ========== */
.flatpickr-calendar {
        font-size: 0.9rem;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.flatpickr-calendar .flatpickr-day {
        border-radius: 8px;
        padding: 6px 0;
}

.flatpickr-calendar .flatpickr-day.today {
        background: var(--gray-100);
        color: var(--gray-800);
}

.flatpickr-calendar .flatpickr-day.selected,
.flatpickr-calendar .flatpickr-day.startRange,
.flatpickr-calendar .flatpickr-day.endRange {
        background: var(--teal-primary);
        color: #ffffff;
}

/* ========== INPUT MODE TOGGLE ========== */
.input-mode-toggle {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-top: 0.5rem;
}

.mode-option {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #ffffff;
}

.mode-option:hover {
    border-color: var(--teal-primary);
    background: var(--gray-50);
}

.mode-option input[type="radio"] {
    display: none;
}

.mode-option input[type="radio"]:checked + .mode-label {
    color: var(--teal-primary);
}

.mode-option input[type="radio"]:checked + .mode-label i {
    background: var(--teal-gradient);
    color: #ffffff;
}

.mode-option input[type="radio"]:checked ~ *,
.mode-option input[type="radio"]:checked + * {
    color: var(--teal-primary);
}

.mode-option:has(input[type="radio"]:checked) {
    border-color: var(--teal-primary);
    background: rgba(45, 107, 99, 0.04);
}

.mode-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    flex: 1;
    color: var(--gray-700);
}

.mode-label i {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gray-100);
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.mode-text {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
}

.mode-text strong {
    font-size: 0.95rem;
    font-weight: 700;
}

.mode-text small {
    font-size: 0.8rem;
    color: var(--gray-500);
}

.mode-option:has(input[type="radio"]:checked) .mode-text small {
    color: var(--teal-primary);
}

/* ========== TEXTAREA ========== */
.textarea-manual {
    resize: vertical;
    min-height: 200px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    padding: 0.9rem;
}

#char-count {
    font-weight: 700;
    color: var(--teal-primary);
}

@media (max-width: 576px) {
    .input-mode-toggle {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== FLATPICKR DATE PICKER =====
        const dateInput = document.querySelector('#tanggal_khotbah');
        if (dateInput) {
            flatpickr(dateInput, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                disableMobile: true,
                allowInput: true
            });
        }

        // ===== INPUT MODE TOGGLE =====
        const modeRadios = document.querySelectorAll('input[name="input_mode"]');
        const audioSection = document.getElementById('audio-file-section');
        const manualSection = document.getElementById('manual-transcript-section');
        const audioInput = document.getElementById('audio_file');
        const manualInput = document.getElementById('transkrip_manual');
        const submitBtn = document.getElementById('submitBtn');
        const submitBtnText = document.getElementById('submitBtnText');
        const charCount = document.getElementById('char-count');

        function updateFormVisibility() {
            const selectedMode = document.querySelector('input[name="input_mode"]:checked').value;

            if (selectedMode === 'audio') {
                audioSection.style.display = 'block';
                manualSection.style.display = 'none';
                audioInput.required = true;
                manualInput.required = false;
                submitBtnText.textContent = 'Upload Audio & Proses Selanjutnya';
            } else if (selectedMode === 'manual') {
                audioSection.style.display = 'none';
                manualSection.style.display = 'block';
                audioInput.required = false;
                manualInput.required = true;
                submitBtnText.textContent = 'Simpan & Buat Ringkasan';
            }
        }

        // Event listener untuk toggle
        modeRadios.forEach(radio => {
            radio.addEventListener('change', updateFormVisibility);
        });

        // Character counter untuk manual transkrip
        if (manualInput) {
            manualInput.addEventListener('input', function() {
                const count = this.value.length;
                charCount.textContent = count.toLocaleString('id-ID');
                
                // Optional: highlight jika di bawah minimum
                if (count < 200) {
                    charCount.style.color = '#dc3545';
                } else {
                    charCount.style.color = 'var(--teal-primary)';
                }
            });
        }

        // Set initial visibility
        updateFormVisibility();

        // Form validation
        const form = document.getElementById('khotbahUploadForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const selectedMode = document.querySelector('input[name="input_mode"]:checked').value;

                if (selectedMode === 'audio' && !audioInput.files.length) {
                    e.preventDefault();
                    alert('Silakan pilih file audio terlebih dahulu.');
                    audioInput.focus();
                    return false;
                }

                if (selectedMode === 'manual') {
                    const textLength = manualInput.value.trim().length;
                    if (textLength < 200) {
                        e.preventDefault();
                        alert('Teks transkrip minimal 200 karakter (saat ini: ' + textLength + ' karakter).');
                        manualInput.focus();
                        return false;
                    }
                }
            });
        }
    });
</script>
@endpush