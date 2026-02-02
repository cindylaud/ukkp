@extends('layouts.admin')

@section('title', 'Edit Khotbah')

@section('content')

{{-- ================= PAGE HEADER ================= --}}
<div class="edit-header-card mb-4">
  <div class="edit-header-content">
    <div class="header-left">
      <div class="header-icon-edit">
        <i class="bi bi-pencil-square"></i>
      </div>
      <div class="header-text-edit">
        <h1 class="header-title-edit">Edit Khotbah</h1>
        <p class="header-subtitle-edit">{{ $khotbah->judul }}</p>
      </div>
    </div>
    <div class="header-actions-desktop">
      <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="btn-back-detail">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Detail</span>
      </a>
    </div>
  </div>
  {{-- Mobile back button --}}
  <div class="header-actions-mobile">
    <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="btn-back-detail mobile-full">
      <i class="bi bi-arrow-left"></i>
      <span>Kembali ke Detail</span>
    </a>
  </div>
</div>

{{-- ================= ALERT MESSAGES ================= --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show custom-alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Terjadi Kesalahan:</strong>
        <ul class="mb-0 mt-2 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ route('admin.khotbah.update', $khotbah) }}" method="POST" id="formEdit">
    @csrf
    @method('PUT')

    {{-- ================= INFORMASI KHOTBAH ================= --}}
    <div class="form-card mb-4">
      <div class="form-card-header">
        <div class="form-header-icon">
          <i class="bi bi-info-circle"></i>
        </div>
        <h5 class="form-header-title">Informasi Khotbah</h5>
      </div>
      <div class="form-card-body">
        <div class="form-grid">
          {{-- Row 1 --}}
          <div class="form-item">
            <label class="form-label-edit">Judul Khotbah <span class="required">*</span></label>
            <input type="text" class="form-input-edit @error('judul') is-invalid @enderror" 
                   name="judul" value="{{ old('judul', $khotbah->judul) }}"
                   placeholder="Masukkan judul khotbah">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="form-item">
            <label class="form-label-edit">Pengkhotbah <span class="required">*</span></label>
            <div class="select-wrapper">
                <svg class="select-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <select class="form-select-modern @error('id_pengkhotbah') is-invalid @enderror" name="id_pengkhotbah" required>
                    <option value="" disabled {{ old('id_pengkhotbah', $khotbah->id_pengkhotbah) ? '' : 'selected' }}>Pilih Pengkhotbah</option>
                    @foreach($pengkhotbahs as $pengkhotbah)
                        <option value="{{ $pengkhotbah->id_pengkhotbah }}" 
                            {{ old('id_pengkhotbah', $khotbah->id_pengkhotbah) == $pengkhotbah->id_pengkhotbah ? 'selected' : '' }}>
                            {{ $pengkhotbah->nama_pengkhotbah }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-hint">Pilih pengkhotbah yang melayani pada ibadah tersebut.</div>
            @error('id_pengkhotbah')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          {{-- Row 2 --}}
          <div class="form-item">
            <label class="form-label-edit">Tanggal Khotbah <span class="required">*</span></label>
            <input type="date" class="form-input-edit @error('tanggal_khotbah') is-invalid @enderror" 
                   name="tanggal_khotbah" value="{{ old('tanggal_khotbah', $khotbah->tanggal_khotbah?->format('Y-m-d')) }}">
            @error('tanggal_khotbah')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="form-item">
            <label class="form-label-edit">Estimasi Durasi Membaca (menit)</label>
            <input type="number" class="form-input-edit @error('estimasi') is-invalid @enderror" 
                   name="estimasi" placeholder="Estimasi waktu membaca" min="1" max="1440" 
                   value="{{ old('estimasi', $khotbah->estimasi ?? '') }}">
            <small class="form-text-muted">Berapa lama estimasi waktu yang diperlukan jemaat untuk membaca</small>
            @error('estimasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          {{-- Row 3 --}}
          <div class="form-item">
            <label class="form-label-edit">Status Khotbah</label>
            <div class="status-display">
              @php
                  $statusDisplay = $khotbah->getStatusDisplay();
              @endphp
              <span class="badge-status-edit" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }};">
                {{ $statusDisplay['label'] }}
              </span>
            </div>
          </div>

          <div class="form-item">
            <label class="form-label-edit">Audio Khotbah</label>
            <div class="audio-display">
              @if(!empty($audioUrl))
                <audio controls class="audio-player-edit">
                  <source src="{{ $audioUrl }}" type="audio/mpeg">
                  Browser tidak mendukung audio player.
                </audio>
              @elseif($khotbah->audio_file)
                <span class="text-muted-edit">
                  <i class="bi bi-file-earmark-music"></i> {{ $khotbah->audio_file }}
                </span>
              @else
                <span class="text-muted-edit">Belum ada audio</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
    {{-- ================= TRANSKRIP & RINGKASAN ================= --}}
    <div class="content-edit-comparison mb-4">
      <h5 class="section-title-edit mb-3">
        <i class="bi bi-file-text me-2"></i>
        Transkrip & Ringkasan
      </h5>
      
      <div class="comparison-row-edit">
        <div class="comparison-col-edit">
          <div class="content-box-edit">
            <div class="content-box-header-edit">
              <i class="bi bi-file-earmark-text"></i>
              <span>Transkrip Awal</span>
              <span class="badge-version-edit admin">Admin</span>
            </div>
            <div class="content-box-body-edit">
              <textarea name="transkrip_awal" class="textarea-edit" rows="12" placeholder="Transkrip hasil STT atau edit manual">{{ old('transkrip_awal', $khotbah->transkrip_awal) }}</textarea>
            </div>
          </div>
        </div>

        <div class="comparison-col-edit">
          <div class="content-box-edit">
            <div class="content-box-header-edit">
              <i class="bi bi-file-text"></i>
              <span>Ringkasan Awal</span>
              <span class="badge-version-edit admin">Admin</span>
            </div>
            <div class="content-box-body-edit">
              <textarea name="ringkasan_awal" class="textarea-edit" rows="12" placeholder="Ringkasan hasil AI atau edit manual">{{ old('ringkasan_awal', $khotbah->ringkasan_awal) }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- ================= TOPIK KHOTBAH ================= --}}
    <div class="form-card mb-4">
      <div class="form-card-header">
        <div class="form-header-icon">
          <i class="bi bi-tags"></i>
        </div>
        <h5 class="form-header-title">Topik Khotbah</h5>
      </div>
      <div class="form-card-body">
        <div class="topik-chips">
          @foreach($topiks as $topik)
            <div class="topik-chip">
              <input class="topik-checkbox" type="checkbox" name="topik[]" 
                     value="{{ $topik->id_topik_khotbah }}" 
                     id="topik{{ $topik->id_topik_khotbah }}"
                     {{ in_array($topik->id_topik_khotbah, old('topik', $khotbah->topiks->pluck('id_topik_khotbah')->toArray())) ? 'checked' : '' }}>
              <label class="topik-chip-label" for="topik{{ $topik->id_topik_khotbah }}">{{ $topik->nama_topik }}</label>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- ================= AYAT REFERENSI ================= --}}
    <div class="form-card mb-4">
      <div class="form-card-header">
        <div class="form-header-icon">
          <i class="bi bi-book"></i>
        </div>
        <h5 class="form-header-title">Ayat Referensi</h5>
      </div>
      <div class="form-card-body">
        <p class="form-hint">Pilih Kitab → Pasal → Ayat, lalu klik Preview untuk melihat teks, kemudian Tambah</p>
        
        {{-- Form Input Ayat --}}
        <div class="ayat-form-row">
          <div class="ayat-form-item">
            <label class="ayat-form-label">Kitab</label>
            <select id="newAyatKitab" class="ayat-form-select">
              <option value="">-- Pilih Kitab --</option>
              @foreach($daftarKitab as $k)
                <option value="{{ $k['code'] }}">{{ $k['name'] }}</option>
              @endforeach
            </select>
          </div>
          
          <div class="ayat-form-item">
            <label class="ayat-form-label">Pasal</label>
            <select id="newAyatPasal" class="ayat-form-select" disabled>
              <option value="">-- Pilih Pasal --</option>
            </select>
          </div>
          
          <div class="ayat-form-item">
            <label class="ayat-form-label">Ayat Mulai</label>
            <select id="newAyatMulai" class="ayat-form-select" disabled>
              <option value="">-- Pilih Ayat --</option>
            </select>
          </div>
          
          <div class="ayat-form-item">
            <label class="ayat-form-label">Ayat Selesai</label>
            <select id="newAyatSelesai" class="ayat-form-select" disabled>
              <option value="">-- Opsional --</option>
            </select>
          </div>
          
          <div class="ayat-form-item ayat-form-btn">
            <button type="button" id="btnPreviewAyat" class="btn-preview-ayat">
              <i class="bi bi-eye"></i> Preview
            </button>
          </div>
        </div>
        
        {{-- Preview Section --}}
        <div id="previewSection" class="ayat-preview-section" style="display:none;">
          <div class="ayat-preview-header">
            <i class="bi bi-book-half"></i>
            <span>Teks Firman:</span>
          </div>
          <div id="previewFirman" class="ayat-preview-text"></div>
          <div class="ayat-preview-actions">
            <button type="button" id="btnAddAyat" class="btn-add-ayat" disabled>
              <i class="bi bi-plus-circle"></i> Tambah Ayat
            </button>
          </div>
        </div>
        
        {{-- List Ayat yang Sudah Ada --}}
        <div class="ayat-existing-section">
          <p class="ayat-existing-title">Ayat yang sudah ditambahkan</p>
          <div id="existingAyatList" class="ayat-chips-wrapper"></div>
          <p id="emptyAyatMsg" class="ayat-empty-msg">Belum ada ayat</p>
        </div>
      </div>
    </div>

    {{-- ================= ACTION BUTTONS ================= --}}
    <div class="action-section-edit">
      <div class="action-buttons-edit">
        <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="btn-action-edit secondary">
          <i class="bi bi-x-circle"></i>
          <span>Batal</span>
        </a>
        
        <div class="action-right">
          <button type="submit" class="btn-action-edit primary">
            <i class="bi bi-save"></i>
            <span>Simpan Perubahan</span>
          </button>
          
          @if($khotbah->id_status_khotbah != \App\Models\StatusKhotbah::VALIDASI_GEMBALA)
            <button type="button" id="btnKirimGembala" class="btn-action-edit success">
              <i class="bi bi-send"></i>
              <span>Kirim ke Gembala</span>
            </button>
          @else
            <button type="button" class="btn-action-edit disabled" disabled title="Sudah divalidasi gembala">
              <i class="bi bi-check-circle"></i>
              <span>Sudah Divalidasi</span>
            </button>
          @endif
        </div>
      </div>
    </div>
</form>

@endsection

@push('styles')
<style>
/* ========== COLOR VARIABLES ========== */
:root {
  --teal-primary: #2d6b63;
  --teal-hover: #255a53;
  --teal-light: #e0f2f1;
  --teal-gradient: linear-gradient(135deg, #2d6b63, #3d8b7d);
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-300: #d1d5db;
  --gray-400: #9ca3af;
  --gray-500: #6b7280;
  --gray-600: #4b5563;
  --gray-700: #374151;
  --gray-800: #1f2937;
}

/* ========== EDIT HEADER ========== */
.edit-header-card {
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  padding: 1rem 1.25rem;
  border: 1px solid var(--gray-200);
}

.edit-header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex: 1;
}

.header-icon-edit {
  width: 44px;
  height: 44px;
  background: var(--teal-gradient);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.35rem;
  flex-shrink: 0;
  box-shadow: 0 2px 6px rgba(45, 107, 99, 0.15);
}

.header-text-edit {
  flex: 1;
}

.header-title-edit {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--gray-800);
  margin: 0 0 0.25rem 0;
  line-height: 1.3;
}

.header-subtitle-edit {
  font-size: 0.85rem;
  color: var(--gray-500);
  margin: 0;
}

.btn-back-detail {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.5rem 1rem;
  background: var(--gray-100);
  color: var(--gray-700);
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.2s ease;
}

.btn-back-detail:hover {
  background: var(--gray-200);
  color: var(--gray-800);
  transform: translateY(-1px);
}

.header-actions-mobile {
  display: none;
  margin-top: 1rem;
}

.btn-back-detail.mobile-full {
  width: 100%;
  justify-content: center;
}

/* ========== CUSTOM ALERT ========== */
.custom-alert-danger {
  border-radius: 10px;
  border-left: 4px solid #dc3545;
  padding: 1rem 1.25rem;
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
  padding: 0.65rem 1rem;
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
  color: white;
  font-size: 0.95rem;
}

.form-header-title {
  font-size: 0.9rem;
  font-weight: 700;
  color: white;
  margin: 0;
}

.form-card-body {
  padding: 1rem;
}

.form-hint {
  font-size: 0.8rem;
  color: var(--gray-500);
  margin-bottom: 0.85rem;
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

.form-label-edit {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--gray-700);
  margin: 0;
}

.form-label-edit .required {
  color: #dc3545;
  margin-left: 0.15rem;
}

.form-input-edit {
  width: 100%;
  padding: 0.65rem 0.95rem;
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  font-size: 0.9rem;
  color: var(--gray-800);
  background-color: #ffffff;
  transition: all 0.2s ease;
  box-sizing: border-box;
}

.form-input-edit:focus {
  outline: none;
  border-color: var(--teal-primary);
  box-shadow: 0 0 0 3px rgba(45, 107, 99, 0.1);
  background-color: var(--gray-50);
}

.form-input-edit.is-invalid {
  border-color: #dc3545;
}

.invalid-feedback {
  font-size: 0.8rem;
  color: #dc3545;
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

.form-hint {
    font-size: 0.82rem;
    color: var(--gray-500);
    margin-top: 0.25rem;
}

.status-display,
.audio-display {
  padding: 0.65rem 0.95rem;
  background: var(--gray-50);
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  min-height: 42px;
  display: flex;
  align-items: center;
}

.badge-status-edit {
  display: inline-block;
  padding: 0.3rem 0.75rem;
  border-radius: 16px;
  font-size: 0.75rem;
  font-weight: 600;
}

.audio-player-edit {
  width: 100%;
  height: 36px;
}

.text-muted-edit {
  color: var(--gray-400);
  font-size: 0.85rem;
}

/* ========== CONTENT COMPARISON (TRANSKRIP/RINGKASAN) ========== */
.section-title-edit {
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--gray-800);
  display: flex;
  align-items: center;
}

.comparison-row-edit {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
}

.comparison-col-edit {
  min-width: 0;
}

.content-box-edit {
  background: white;
  border-radius: 10px;
  border: 1px solid var(--gray-200);
  overflow: hidden;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.content-box-header-edit {
  padding: 0.7rem 1rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.85rem;
  font-weight: 600;
  background: var(--gray-100);
  color: var(--gray-700);
}

.badge-version-edit {
  margin-left: auto;
  padding: 0.2rem 0.55rem;
  border-radius: 10px;
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.badge-version-edit.admin {
  background: var(--gray-200);
  color: var(--gray-600);
}

.content-box-body-edit {
  padding: 1rem;
  flex: 1;
}

.textarea-edit {
  width: 100%;
  padding: 0.85rem;
  border: 1px solid var(--gray-200);
  border-radius: 8px;
  font-family: 'Consolas', 'Monaco', monospace;
  font-size: 0.8rem;
  line-height: 1.6;
  color: var(--gray-700);
  resize: vertical;
  background: var(--gray-50);
  transition: all 0.2s ease;
  box-sizing: border-box;
}

.textarea-edit:focus {
  outline: none;
  border-color: var(--teal-primary);
  box-shadow: 0 0 0 3px rgba(45, 107, 99, 0.1);
  background: white;
}

/* ========== TOPIK GRID ========== */
.topik-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 0.6rem;
}

.topik-chip {
  position: relative;
}

.topik-checkbox {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

.topik-chip-label {
  display: inline-flex;
  align-items: center;
  padding: 0.4rem 0.8rem;
  background: var(--gray-100);
  border: 1.5px solid var(--gray-200);
  border-radius: 999px;
  cursor: pointer;
  transition: all 0.15s ease;
  font-size: 0.8rem;
  font-weight: 500;
  color: var(--gray-700);
  white-space: nowrap;
}

.topik-chip-label:hover {
  background: var(--teal-light);
  border-color: var(--teal-primary);
  color: var(--teal-primary);
}

.topik-checkbox:checked + .topik-chip-label {
  background: linear-gradient(135deg, #e0f2f1, #f0f9f8);
  border-color: var(--teal-primary);
  color: var(--teal-primary);
  font-weight: 600;
  box-shadow: 0 0 0 2px rgba(45, 107, 99, 0.1);
}

/* ========== AYAT REFERENSI ========== */
.ayat-form-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 0.75rem;
  padding: 1rem;
  background: #f0f9f7;
  border: 1px solid #cfe6e0;
  border-radius: 10px;
  margin-bottom: 1rem;
}

.ayat-form-item {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.ayat-form-item.ayat-form-btn {
  justify-content: flex-end;
}

.ayat-form-label {
  font-size: 0.7rem;
  font-weight: 600;
  color: #134e4a;
  margin: 0;
  text-transform: uppercase;
  letter-spacing: 0.3px;
}

.ayat-form-select {
  width: 100%;
  padding: 0.45rem 0.65rem;
  border: 1px solid #cfe6e0;
  border-radius: 8px;
  font-size: 0.8rem;
  color: #134e4a;
  background-color: white;
  transition: all 0.2s ease;
  box-sizing: border-box;
}

.ayat-form-select:focus {
  outline: none;
  border-color: #2f7f6f;
  box-shadow: 0 0 0 3px rgba(47, 127, 111, 0.1);
}

.ayat-form-select:disabled {
  background-color: #e5f2ef;
  color: #6b7280;
  cursor: not-allowed;
}

.btn-preview-ayat {
  padding: 0.45rem 0.9rem;
  background: #e7f3f0;
  color: #2f7f6f;
  border: 1px solid #2f7f6f;
  border-radius: 8px;
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  justify-content: center;
}

.btn-preview-ayat:hover:not(:disabled) {
  background: #2f7f6f;
  border-color: #2f7f6f;
  color: white;
}

.ayat-preview-section {
  padding: 1rem;
  background: #e7f3f0;
  border: 1px solid #2f7f6f;
  border-radius: 10px;
  margin-bottom: 1rem;
}

.ayat-preview-header {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.8rem;
  font-weight: 600;
  color: #134e4a;
  margin-bottom: 0.75rem;
}

.ayat-preview-text {
  padding: 0.85rem;
  background: white;
  border: 1px solid #cfe6e0;
  border-radius: 8px;
  font-family: 'Consolas', 'Monaco', monospace;
  font-size: 0.8rem;
  line-height: 1.6;
  color: #134e4a;
  max-height: 200px;
  overflow-y: auto;
  margin-bottom: 0.85rem;
}

.ayat-preview-actions {
  display: flex;
  justify-content: flex-end;
}

.btn-add-ayat {
  padding: 0.5rem 1rem;
  background: #2f7f6f;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
}

.btn-add-ayat:hover:not(:disabled) {
  background: #134e4a;
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(47, 127, 111, 0.3);
}

.btn-add-ayat:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.ayat-existing-section {
  margin-top: 1rem;
}

.ayat-existing-title {
  font-size: 0.7rem;
  font-weight: 600;
  color: #134e4a;
  margin-bottom: 0.5rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.ayat-chips-wrapper {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.ayat-empty-msg {
  font-size: 0.75rem;
  color: #6b7280;
  font-style: italic;
}

/* Ayat badge styles - ultra-minimalist chip format */
.kitab-group {
  margin-bottom: 0.35rem;
  padding: 0.4rem 0.6rem;
  background: #f0f9f7;
  border-radius: 6px;
  border-left: 2px solid #2f7f6f;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  flex-wrap: wrap;
}

.kitab-title {
  font-weight: 600;
  color: #134e4a;
  margin: 0;
  font-size: 0.7rem;
  display: inline-flex;
  align-items: center;
  gap: 0.25rem;
  white-space: nowrap;
  flex-shrink: 0;
}

.kitab-title::before {
  content: "📖";
  font-size: 0.75rem;
}

.ayat-chip-list {
  display: flex;
  flex-wrap: wrap;
  gap: 0.3rem;
  align-items: center;
}

.ayat-badge {
  position: relative;
  display: inline-flex;
  align-items: center;
  height: 28px;
  padding: 0 1.4rem 0 0.5rem;
  background: white;
  border: 1px solid var(--gray-200);
  border-radius: 999px;
  font-size: 0.7rem;
  font-weight: 500;
  color: var(--gray-700);
  margin: 0;
  transition: all 0.15s;
  white-space: nowrap;
  line-height: 1;
}

.ayat-badge:hover {
  background: #fef2f2;
  border-color: #fca5a5;
  transform: translateY(-1px);
}

.ayat-badge .btn-close {
  position: absolute;
  right: 0.25rem;
  top: 50%;
  transform: translateY(-50%);
  font-size: 0.6rem;
  opacity: 0.5;
  padding: 0;
  width: 10px;
  height: 10px;
  transition: opacity 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.ayat-badge .btn-close:hover {
  opacity: 1;
}

/* ========== ACTION BUTTONS ========== */
.action-section-edit {
  position: relative;
  z-index: 10;
  margin-top: 2rem;
}

.action-buttons-edit {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.action-right {
  display: flex;
  gap: 0.75rem;
}

.btn-action-edit {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.6rem 1.15rem;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  border: none;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.btn-action-edit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.btn-action-edit.primary {
  background: var(--teal-gradient);
  color: white;
}

.btn-action-edit.primary:hover {
  background: linear-gradient(135deg, var(--teal-hover), var(--teal-primary));
}

.btn-action-edit.success {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
}

.btn-action-edit.success:hover {
  background: linear-gradient(135deg, #059669, #047857);
}

.btn-action-edit.secondary {
  background: var(--gray-100);
  color: var(--gray-700);
  border: 1px solid var(--gray-200);
}

.btn-action-edit.secondary:hover {
  background: var(--gray-200);
  color: var(--gray-800);
}

.btn-action-edit.disabled {
  background: var(--gray-200);
  color: var(--gray-400);
  cursor: not-allowed;
  opacity: 0.6;
}

/* ========== RESPONSIVE TABLET ========== */
@media (max-width: 768px) {
  .edit-header-content {
    flex-direction: column;
    align-items: flex-start;
  }

  .header-actions-desktop {
    display: none;
  }

  .header-actions-mobile {
    display: block;
  }

  .form-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .comparison-row-edit {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .topik-grid {
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
  }

  .ayat-form-row {
    grid-template-columns: 1fr 1fr;
    gap: 0.6rem;
  }

  .ayat-form-item.ayat-form-btn {
    grid-column: 1 / -1;
  }

  .action-buttons-edit {
    flex-direction: column;
    align-items: stretch;
  }

  .action-right {
    flex-direction: column;
    width: 100%;
  }

  .btn-action-edit {
    width: 100%;
    justify-content: center;
  }
}

/* ========== RESPONSIVE MOBILE ========== */
@media (max-width: 576px) {
  .edit-header-card {
    padding: 1rem;
    border-radius: 10px;
  }

  .header-icon-edit {
    width: 40px;
    height: 40px;
    font-size: 1.25rem;
  }

  .header-title-edit {
    font-size: 1.05rem;
  }

  .header-subtitle-edit {
    font-size: 0.8rem;
  }

  .form-card-body {
    padding: 0.85rem;
  }

  .form-card-header {
    padding: 0.55rem 0.85rem;
  }

  .form-header-title {
    font-size: 0.85rem;
  }

  .topik-chip-label {
    padding: 0.35rem 0.65rem;
    font-size: 0.75rem;
  }

  .textarea-edit {
    font-size: 0.75rem;
    padding: 0.75rem;
  }

  .content-box-body-edit {
    padding: 0.75rem;
  }

  .ayat-form-row {
    grid-template-columns: 1fr;
    gap: 0.6rem;
    padding: 0.85rem;
  }

  .btn-action-edit {
    padding: 0.55rem 1rem;
    font-size: 0.8rem;
  }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnKirim = document.getElementById('btnKirimGembala');
    const form = document.querySelector('form');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    if (btnKirim) {
        btnKirim.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Collect form data
            const formData = new FormData(form);
            
            // Submit POST to send-to-gembala
            fetch('{{ route("admin.khotbah.send-to-gembala", $khotbah) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Dikirim!',
                        text: 'Khotbah berhasil dikirim ke gembala.',
                        confirmButtonColor: '#10B981',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = data.redirect || '{{ route("admin.khotbah.index") }}';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Mengirim',
                        text: data.message || 'Gagal mengirim ke gembala. Silakan coba lagi.',
                        confirmButtonColor: '#EF4444'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Gagal mengirim ke gembala. Silakan periksa browser console untuk detail error.',
                    confirmButtonColor: '#EF4444'
                });
            });
        });
    }

    // ============= AYAT REFERENSI FORM =============
    
    // Mapping kode kitab → nama lengkap (untuk render ulang list existing)
    const kitabMapping = {!! json_encode(config('alkitab.mapping')) !!};
    // Daftar kitab dari server (opsi dropdown sudah nama lengkap)
    const daftarKitab = {!! json_encode($daftarKitab ?? []) !!};
    
    const kitabSelect = document.getElementById('newAyatKitab');
    const pasalSelect = document.getElementById('newAyatPasal');
    const ayatMulaiSelect = document.getElementById('newAyatMulai');
    const ayatSelesaiSelect = document.getElementById('newAyatSelesai');
    const btnPreview = document.getElementById('btnPreviewAyat');
    const btnAdd = document.getElementById('btnAddAyat');
    const previewSection = document.getElementById('previewSection');
    const previewFirman = document.getElementById('previewFirman');
    const existingList = document.getElementById('existingAyatList');
    const emptyMsg = document.getElementById('emptyAyatMsg');

    let previewData = null;  // Store preview result
    let existingAyats = [];  // Track added ayats to prevent duplicates

    // Helper: convert code to full name for display
    function getKitabName(kitabCode) {
        return kitabMapping[kitabCode] || kitabCode;
    }

    // Load existing ayats when page loads
    loadExistingAyats();

    // When kitab changes, load pasal list
    kitabSelect.addEventListener('change', async function() {
        const kitab = this.value.trim();
        pasalSelect.innerHTML = '<option value="">-- Pilih Pasal --</option>';
        ayatMulaiSelect.innerHTML = '<option value="">-- Pilih Ayat --</option>';
        ayatSelesaiSelect.innerHTML = '<option value="">-- Opsional --</option>';
        pasalSelect.disabled = true;
        ayatMulaiSelect.disabled = true;
        ayatSelesaiSelect.disabled = true;

        if (!kitab) return;

        try {
            const response = await fetch(`/api/alkitab/pasal?kitab=${kitab}`);
            const pasals = await response.json();

            if (Array.isArray(pasals) && pasals.length > 0) {
                pasals.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p;
                    opt.textContent = p;
                    pasalSelect.appendChild(opt);
                });
                pasalSelect.disabled = false;
            }
        } catch (error) {
            console.error('Load pasal error:', error);
        }
    });

    // When pasal changes, load ayat list
    pasalSelect.addEventListener('change', async function() {
        const kitab = kitabSelect.value.trim();
        const pasal = this.value.trim();

        ayatMulaiSelect.innerHTML = '<option value="">-- Pilih Ayat --</option>';
        ayatSelesaiSelect.innerHTML = '<option value="">-- Opsional --</option>';
        ayatMulaiSelect.disabled = true;
        ayatSelesaiSelect.disabled = true;

        if (!kitab || !pasal) return;

        try {
            const response = await fetch(`/api/alkitab/ayat?kitab=${kitab}&pasal=${pasal}`);
            const ayats = await response.json();

            if (Array.isArray(ayats) && ayats.length > 0) {
                ayats.forEach(a => {
                    // Ayat Mulai
                    const opt1 = document.createElement('option');
                    opt1.value = a;
                    opt1.textContent = a;
                    ayatMulaiSelect.appendChild(opt1);

                    // Ayat Selesai
                    const opt2 = document.createElement('option');
                    opt2.value = a;
                    opt2.textContent = a;
                    ayatSelesaiSelect.appendChild(opt2);
                });
                ayatMulaiSelect.disabled = false;
                ayatSelesaiSelect.disabled = false;
            }
        } catch (error) {
            console.error('Load ayat error:', error);
        }
    });

    btnPreview.addEventListener('click', async function() {
        const kitab = kitabSelect.value.trim();
        const pasal = pasalSelect.value.trim();
        const ayatMulai = parseInt(ayatMulaiSelect.value) || 0;
        const ayatSelesai = parseInt(ayatSelesaiSelect.value) || ayatMulai;

        if (!kitab || !pasal || !ayatMulai) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap',
                text: 'Harap lengkapi: Kitab, Pasal, dan Ayat Mulai',
                confirmButtonColor: '#F59E0B'
            });
            return;
        }

        if (ayatSelesai < ayatMulai) {
            Swal.fire({
                icon: 'warning',
                title: 'Rentang Ayat Tidak Valid',
                text: 'Ayat Selesai harus lebih besar atau sama dengan Ayat Mulai',
                confirmButtonColor: '#F59E0B'
            });
            return;
        }

        try {
            const response = await fetch(`/api/alkitab/firman?kitab=${kitab}&pasal=${pasal}&ayat_mulai=${ayatMulai}&ayat_selesai=${ayatSelesai}`);
            const data = await response.json();

            if (!data.firman) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ayat Tidak Ditemukan',
                    text: 'Ayat tidak ditemukan untuk kitab/pasal/ayat yang dipilih.',
                    confirmButtonColor: '#EF4444'
                });
                return;
            }

            previewData = {
                kitab: kitab,
                pasal: parseInt(pasal),
                ayat_mulai: ayatMulai,
                ayat_selesai: ayatSelesai,
                firman: data.firman,
                range: data.range,
            };

            previewFirman.textContent = `[${data.range}]\n\n${data.firman}`;
            previewSection.style.display = 'block';
            btnAdd.disabled = false;
        } catch (error) {
            console.error('Preview error:', error);
            previewSection.style.display = 'none';
            previewData = null;
            btnAdd.disabled = true;
            Swal.fire({
                icon: 'error',
                title: 'Gagal Load Preview',
                text: 'Gagal memuat preview ayat. Silakan coba lagi.',
                confirmButtonColor: '#EF4444'
            });
        }
    });

    btnAdd.addEventListener('click', async function() {
        if (!previewData) return;

        // Check for duplicates
        const isDuplicate = existingAyats.some(a =>
            a.kitab === previewData.kitab &&
            a.pasal === previewData.pasal &&
            a.ayat_mulai === previewData.ayat_mulai &&
            a.ayat_selesai === previewData.ayat_selesai
        );

        if (isDuplicate) {
            Swal.fire({
                icon: 'info',
                title: 'Ayat Sudah Ada',
                text: 'Ayat ini sudah ditambahkan sebelumnya.',
                confirmButtonColor: '#3B82F6'
            });
            return;
        }

        try {
            const response = await fetch('{{ route("admin.khotbah.ayat-range", $khotbah) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(previewData)
            });

            const result = await response.json();

            if (result.success) {
                existingAyats.push(previewData);
                addAyatToList(previewData);
                
                // Clear form
                kitabSelect.value = '';
                pasalSelect.value = '';
                pasalSelect.innerHTML = '<option value="">-- Pilih Pasal --</option>';
                pasalSelect.disabled = true;
                ayatMulaiSelect.value = '';
                ayatMulaiSelect.innerHTML = '<option value="">-- Pilih Ayat --</option>';
                ayatMulaiSelect.disabled = true;
                ayatSelesaiSelect.value = '';
                ayatSelesaiSelect.innerHTML = '<option value="">-- Opsional --</option>';
                ayatSelesaiSelect.disabled = true;
                previewSection.style.display = 'none';
                previewData = null;
                btnAdd.disabled = true;

                const inserted = result.inserted ?? result.count ?? 0;
                // Show success message with SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Ditambahkan!',
                    html: `<strong>${inserted}</strong> ayat referensi berhasil ditambahkan ke khotbah.`,
                    confirmButtonColor: '#10B981',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menambahkan',
                    text: result.message || 'Gagal menambah ayat referensi.',
                    confirmButtonColor: '#EF4444'
                });
            }
        } catch (error) {
            console.error('Add ayat error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: 'Gagal menambah ayat. Silakan coba lagi.',
                confirmButtonColor: '#EF4444'
            });
        }
    });

    function addAyatToList(ayat) {
        emptyMsg.style.display = 'none';
        
        // Check if we already have group for this kitab
        const kitabName = ayat.label ? ayat.label.split(' ')[0] + ' ' + ayat.label.split(' ')[1] : getKitabName(ayat.kitab);
        const simpleKitabName = getKitabName(ayat.kitab);
        let kitabGroup = document.querySelector(`[data-kitab="${ayat.kitab}"]`);
        
        if (!kitabGroup) {
            // Create new kitab group
            kitabGroup = document.createElement('div');
            kitabGroup.className = 'kitab-group';
            kitabGroup.setAttribute('data-kitab', ayat.kitab);
            
            const title = document.createElement('div');
            title.className = 'kitab-title';
            title.textContent = simpleKitabName;
            
            const badgesContainer = document.createElement('div');
            badgesContainer.className = 'ayat-chip-list';
            badgesContainer.setAttribute('data-badges-container', ayat.kitab);
            
            kitabGroup.appendChild(title);
            kitabGroup.appendChild(badgesContainer);
            existingList.appendChild(kitabGroup);
        }
        
        // Add badge to group
        const badgesContainer = kitabGroup.querySelector('[data-badges-container]');
        const badge = document.createElement('span');
        badge.className = 'ayat-badge';
        
        // Extract pasal:ayat from label or build it
        let ayatText = '';
        if (ayat.label) {
            // Extract "2:15–17" from "1 Yohanes 2:15–17"
            const parts = ayat.label.split(' ');
            ayatText = parts[parts.length - 1];
        } else {
            ayatText = `${ayat.pasal}:${ayat.ayat_selesai > ayat.ayat_mulai ? ayat.ayat_mulai + '–' + ayat.ayat_selesai : ayat.ayat_mulai}`;
        }
        badge.textContent = ayatText;
        
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'btn-close';
        closeBtn.setAttribute('aria-label', 'Hapus');
        closeBtn.addEventListener('click', async function(e) {
            e.stopPropagation();
            const fullLabel = ayat.label || `${simpleKitabName} ${ayatText}`;
            const confirmed = await confirmDelete(fullLabel);
            if (!confirmed) return;

            const ok = await removeAyat(ayat);
            if (ok) {
                badge.remove();
                existingAyats = existingAyats.filter(a => !(a.kitab === ayat.kitab && a.pasal === ayat.pasal && a.ayat_mulai === ayat.ayat_mulai && a.ayat_selesai === ayat.ayat_selesai));
                
                // Remove kitab group if no more badges
                if (badgesContainer.children.length === 0) {
                    kitabGroup.remove();
                }
                
                if (existingAyats.length === 0) {
                    emptyMsg.style.display = 'block';
                }
            }
        });
        
        badge.appendChild(closeBtn);
        badgesContainer.appendChild(badge);
    }

    async function confirmDelete(label) {
        const result = await Swal.fire({
            title: 'Hapus Ayat Referensi?',
            html: `Ayat referensi <strong>${label}</strong> akan dihapus dari khotbah ini.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: '<i class="bi bi-trash3"></i> Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        });
        return result.isConfirmed;
    }

    async function removeAyat(ayat) {
        try {
            const response = await fetch(`{{ route('admin.khotbah.ayat-delete', $khotbah->id_khotbah) }}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    kitab: ayat.kitab,
                    pasal: ayat.pasal,
                    ayat_mulai: ayat.ayat_mulai,
                    ayat_selesai: ayat.ayat_selesai
                })
            });
            const result = await response.json();
            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: result.message || 'Ayat referensi berhasil dihapus.',
                    confirmButtonColor: '#10B981',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
                return true;
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menghapus',
                    text: result.message || 'Gagal menghapus ayat referensi.',
                    confirmButtonColor: '#EF4444'
                });
                return false;
            }
        } catch (error) {
            console.error('Remove ayat error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: 'Gagal menghapus ayat referensi. Silakan coba lagi.',
                confirmButtonColor: '#EF4444'
            });
            return false;
        }
    }

    async function loadExistingAyats() {
        try {
            const response = await fetch('{{ route("admin.khotbah.ayat-list", $khotbah) }}');
            const result = await response.json();

            if (result.success && Array.isArray(result.data) && result.data.length > 0) {
                result.data.forEach(ayatObj => {
                    existingAyats.push(ayatObj);
                    addAyatToList(ayatObj);
                });
            }
        } catch (error) {
            console.error('Load existing ayats error:', error);
        }
    }
});
</script>
@endpush
