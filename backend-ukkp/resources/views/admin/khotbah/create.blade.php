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
                <p class="header-subtitle-create">Langkah 1: Upload Audio & Metadata</p>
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
                {{-- Audio File Upload --}}
                <div class="form-item form-item-full">
                    <label for="audio_file" class="form-label-create">File Audio Khotbah <span class="required">*</span></label>
                    <input type="file" class="form-input-create" id="audio_file" name="audio_file" accept=".mp3,.wav,.m4a" required>
                    <div class="form-hint">Format: MP3, WAV, atau M4A. Maksimal 50MB.</div>
                </div>

                {{-- Judul --}}
                <div class="form-item">
                    <label for="judul" class="form-label-create">Judul Khotbah <span class="required">*</span></label>
                    <input type="text" class="form-input-create @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul khotbah" required>
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Nama Pengkhotbah --}}
                <div class="form-item">
                    <label for="nama_pengkhotbah" class="form-label-create">Nama Pengkhotbah <span class="required">*</span></label>
                    <input type="text" class="form-input-create @error('nama_pengkhotbah') is-invalid @enderror" id="nama_pengkhotbah" name="nama_pengkhotbah" value="{{ old('nama_pengkhotbah') }}" placeholder="Nama pengkhotbah" required>
                    @error('nama_pengkhotbah')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                <button type="submit" class="btn-submit">
                    <i class="bi bi-cloud-upload"></i>
                    <span>Upload &amp; Proses Selanjutnya</span>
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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
    });
</script>
@endpush