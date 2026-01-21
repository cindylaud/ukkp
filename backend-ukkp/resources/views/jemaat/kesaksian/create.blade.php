@extends('layouts.jemaat')
@section('title','Tulis Kesaksian')
@section('content')
<div class="row justify-content-center">
  <div class="col-lg-10 col-xl-9">
    <!-- Main Card -->
    <div class="jemaat-card">
      <div class="jemaat-header">
        <div class="d-flex align-items-center gap-3">
          <div class="jemaat-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
              <path d="M15.502 1.94a.5.5 0 0 1 0 .706l-1.043 1.043-2.121-2.121 1.043-1.043a.5.5 0 0 1 .706 0l1.415 1.415z"/>
              <path d="M13.5 3.5L6 11l-3 1 1-3 7.5-7.5 2 2z"/>
              <path fill-rule="evenodd" d="M1 13.5V2a2 2 0 0 1 2-2h7.5a.5.5 0 0 1 0 1H3a1 1 0 0 0-1 1v11.5a.5.5 0 0 1-1 0z"/>
            </svg>
          </div>
          <div>
            <h6 class="mb-0 fw-bold jemaat-title">Tulis Kesaksian</h6>
            <div class="text-muted small">Bagikan perjalanan imanmu dengan sesama jemaat</div>
          </div>
        </div>
        <a href="{{ route('kesaksian.index') }}" class="btn-back">
          <i class="bi bi-arrow-left"></i>
          <span class="btn-back-text">Kembali</span>
        </a>
      </div>
      <div class="jemaat-body">
        <div id="alert"></div>

        <!-- Progress with Step Label -->
        <div class="wizard-progress-wrapper mb-4">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="wizard-step-label" id="stepLabel">Langkah 1 dari 3</span>
            <span class="wizard-step-desc text-muted small" id="stepDesc">Informasi Dasar</span>
          </div>
          <div class="wizard-progress-track">
            <div id="wizardProgress" class="wizard-progress-bar"></div>
          </div>
        </div>

        <form id="formKesaksian">
          @csrf
          <!-- STEP 1: Dasar -->
          <div class="wizard-step" data-step="1">
            <div class="mb-4">
              <label class="jemaat-label">📝 Judul Kesaksian</label>
              <input type="text" name="judul" class="jemaat-input" required maxlength="200" placeholder="Masukkan judul yang menarik...">
            </div>

            <div class="mb-4">
              <label class="jemaat-label mb-3 d-block">🏷️ Kategori <span class="text-muted small fw-normal">(Pilih 1 atau lebih)</span></label>
              <div class="kategori-pills-wrapper">
                @foreach($kategoriList as $kat)
                  <label class="kategori-pill">
                    <input type="checkbox" name="kategori[]" value="{{ $kat->id_kategori_kesaksian }}" id="kat_{{ $kat->id_kategori_kesaksian }}">
                    <span class="kategori-pill-inner">
                      <span class="kategori-pill-text">{{ $kat->nama_kategori }}</span>
                      <svg class="kategori-pill-check" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                      </svg>
                    </span>
                  </label>
                @endforeach
              </div>
              <div class="jemaat-error d-none" id="kategoriError">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-exclamation-circle-fill" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4m.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/>
                </svg>
                Pilih minimal 1 kategori
              </div>
            </div>

            <div class="mb-4">
              <label class="anonim-toggle-card">
                <input type="checkbox" id="is_anonim" name="is_anonim" value="1">
                <div class="anonim-toggle-inner">
                  <div class="anonim-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2"/>
                    </svg>
                  </div>
                  <div class="anonim-content">
                    <div class="anonim-title">Publikasikan sebagai anonim</div>
                    <div class="anonim-desc">Namamu akan disembunyikan dari pembaca lain</div>
                  </div>
                  <div class="anonim-switch">
                    <div class="anonim-switch-knob"></div>
                  </div>
                </div>
              </label>
            </div>
          </div>

          <!-- STEP 2: Mode & Konten -->
          <div class="wizard-step d-none" data-step="2">
            <div class="mb-4">
              <label class="jemaat-label mb-3 d-block">✨ Mode Kesaksian</label>
              <div class="mode-selector">
                <label class="mode-card">
                  <input type="radio" name="mode" id="mode_bebas" value="bebas" checked>
                  <div class="mode-card-inner">
                    <div class="mode-card-badge">Dipilih</div>
                    <div class="mode-card-content">
                      <div class="mode-icon">📝</div>
                      <div class="mode-text">
                        <div class="mode-title">Bebas</div>
                        <div class="mode-desc">Tulis dengan gayamu sendiri</div>
                      </div>
                    </div>
                  </div>
                </label>
                <label class="mode-card">
                  <input type="radio" name="mode" id="mode_panduan" value="panduan">
                  <div class="mode-card-inner">
                    <div class="mode-card-badge">Dipilih</div>
                    <div class="mode-card-content">
                      <div class="mode-icon">📋</div>
                      <div class="mode-text">
                        <div class="mode-title">Panduan</div>
                        <div class="mode-desc">Ikuti struktur terorganisir</div>
                      </div>
                    </div>
                  </div>
                </label>
              </div>
            </div>

            <!-- Hidden input to preserve mode value -->
            <input type="hidden" name="tipe_penulisan" id="tipe_penulisan" value="bebas">

            <!-- Bebas -->
            <div id="sectionBebas" class="mode-section">
              <div class="textarea-wrapper">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="jemaat-label mb-0">💭 Isi Kesaksian</label>
                </div>
                <textarea name="isi_kesaksian" rows="10" class="jemaat-textarea" placeholder="Tuliskan kesaksianmu di sini..." maxlength="2500"></textarea>
              </div>
            </div>

            <!-- Panduan -->
            <div id="sectionPanduan" class="mode-section d-none">
              <div class="panduan-section-card mb-3">
                <div class="panduan-section-header">
                  <div class="panduan-icon">📍</div>
                  <div>
                    <div class="panduan-title">Kondisi Sebelum</div>
                  </div>
                </div>
                <textarea name="kondisi_sebelum" rows="6" class="jemaat-textarea" placeholder="Ceritakan keadaan hidupmu sebelum bertemu Tuhan..." maxlength="2500"></textarea>
              </div>

              <div class="panduan-section-card mb-3">
                <div class="panduan-section-header">
                  <div class="panduan-icon">✝️</div>
                  <div>
                    <div class="panduan-title">Perjumpaan</div>
                  </div>
                </div>
                <textarea name="perjumpaan" rows="6" class="jemaat-textarea" placeholder="Bagaimana perjumpaanmu dengan Tuhan?..." maxlength="2500"></textarea>
              </div>

              <div class="panduan-section-card mb-3">
                <div class="panduan-section-header">
                  <div class="panduan-icon">🌟</div>
                  <div>
                    <div class="panduan-title">Kehidupan Sesudah</div>
                  </div>
                </div>
                <textarea name="kehidupan_sesudah" rows="6" class="jemaat-textarea" placeholder="Apa yang berubah dalam hidupmu sesudahnya?..." maxlength="2500"></textarea>
              </div>

              
            </div>
          </div>

          <!-- STEP 3: Review -->
          <div class="wizard-step d-none" data-step="3">
            <div class="mb-4">
              <div class="d-flex align-items-center gap-2 mb-3">
                <div class="jemaat-icon" style="background: rgba(78, 205, 196, 0.12);">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
                  </svg>
                </div>
                <h6 class="mb-0 fw-bold jemaat-title">Preview Kesaksian</h6>
              </div>
              <div class="preview-card">
                <div class="preview-header">
                  <h5 class="preview-title" id="previewJudul"></h5>
                  <div class="preview-author">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                      <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                      <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                    </svg>
                    Penulis: <span class="fw-semibold" id="previewPenulis"></span>
                  </div>
                </div>
                <!-- Bebas Mode Preview -->
                <div class="preview-body preview-bebas" id="previewBebasIsi" style="display:none;"></div>
                <!-- Panduan Mode Preview -->
                <div class="preview-panduan" id="previewPanduanContainer" style="display:none;">
                  <div class="preview-section">
                    <h6 class="preview-section-title">Kondisi Sebelum</h6>
                    <div class="preview-section-content" id="previewKondisiSebelum"></div>
                  </div>
                  <div class="preview-section">
                    <h6 class="preview-section-title">Perjumpaan</h6>
                    <div class="preview-section-content" id="previewPerjumpaan"></div>
                  </div>
                  <div class="preview-section">
                    <h6 class="preview-section-title">Kehidupan Setelah Perjumpaan</h6>
                    <div class="preview-section-content" id="previewKehidupanSesudah"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="wizard-nav">
            <button type="button" id="btnPrev" class="btn-nav btn-nav-prev" disabled>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
              </svg>
              Kembali
            </button>
            <button type="button" id="btnNext" class="btn-nav btn-nav-next">
              <span id="btnNextText">Lanjut</span>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
              </svg>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@push('styles')
<style>
  /* ========== CSS VARIABLES ========== */
  :root {
    --jemaat-primary: #F4C430;
    --jemaat-primary-hover: #FFD700;
    --jemaat-accent: #4ECDC4;
    --jemaat-accent-hover: #45B8B0;
    --jemaat-surface: #FFFFFF;
    --jemaat-bg: #FFFDF6;
    --jemaat-border: rgba(0, 0, 0, 0.06);
    --jemaat-text: #2D2D2D;
    --jemaat-text-muted: #6B7280;
    --jemaat-radius: 16px;
    --jemaat-radius-sm: 12px;
    --jemaat-shadow: 0 2px 8px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.06);
    --jemaat-shadow-hover: 0 4px 12px rgba(0, 0, 0, 0.08), 0 2px 4px rgba(0, 0, 0, 0.08);
  }

  /* ========== PAGE BACKGROUND ========== */
  body {
    background: var(--jemaat-bg);
  }

  /* ========== MAIN CARD ========== */
  .jemaat-card {
    background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF6 100%);
    border-radius: var(--jemaat-radius);
    border: 1px solid var(--jemaat-border);
    box-shadow: var(--jemaat-shadow);
    overflow: hidden;
    position: relative;
  }

  .jemaat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--jemaat-primary) 0%, #FFE9A8 100%);
  }

  .jemaat-header {
    padding: 1.5rem 2rem;
    background: var(--jemaat-surface);
    border-bottom: 1px solid var(--jemaat-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .jemaat-body {
    padding: 2rem;
  }

  .jemaat-icon {
    width: 40px;
    height: 40px;
    border-radius: var(--jemaat-radius-sm);
    background: rgba(244, 196, 48, 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--jemaat-primary);
  }

  .jemaat-title {
    color: var(--jemaat-text);
    font-size: 1.15rem;
  }

  .btn-back {
    padding: 0.5rem 1rem;
    border-radius: var(--jemaat-radius-sm);
    border: 1px solid var(--jemaat-border);
    background: var(--jemaat-surface);
    color: var(--jemaat-text);
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s ease;
  }

  .btn-back:hover {
    background: var(--jemaat-bg);
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    color: var(--jemaat-text);
  }

  /* ========== PROGRESS BAR ========== */
  .wizard-progress-wrapper {
    margin-bottom: 2rem;
  }

  .wizard-step-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--jemaat-text);
  }

  .wizard-step-desc {
    font-size: 0.8rem;
  }

  .wizard-progress-track {
    height: 8px;
    background: rgba(0, 0, 0, 0.06);
    border-radius: 999px;
    overflow: hidden;
    position: relative;
  }

  .wizard-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--jemaat-primary) 0%, #FFE9A8 100%);
    border-radius: 999px;
    transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    width: 33.33%;
  }

  /* ========== FORM INPUTS ========== */
  .jemaat-label {
    display: block;
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--jemaat-text);
    margin-bottom: 0.5rem;
  }

  .jemaat-input,
  .jemaat-textarea {
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: var(--jemaat-radius-sm);
    border: 1px solid var(--jemaat-border);
    background: #F9FAFB;
    font-size: 0.95rem;
    color: var(--jemaat-text);
    transition: all 0.2s ease;
  }

  .jemaat-input:focus,
  .jemaat-textarea:focus {
    outline: none;
    border-color: var(--jemaat-primary);
    background: var(--jemaat-surface);
    box-shadow: 0 0 0 3px rgba(244, 196, 48, 0.12);
  }

  .jemaat-textarea {
    resize: vertical;
    min-height: 120px;
  }

  /* ========== KATEGORI PILLS ========== */
  .kategori-pills-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 0.625rem;
  }

  .kategori-pill {
    cursor: pointer;
    margin: 0;
  }

  .kategori-pill input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .kategori-pill-inner {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 1rem;
    border-radius: 999px;
    border: 1.5px solid var(--jemaat-accent);
    background: var(--jemaat-surface);
    color: var(--jemaat-text);
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
  }

  .kategori-pill:hover .kategori-pill-inner {
    background: rgba(78, 205, 196, 0.08);
    transform: translateY(-1px);
  }

  .kategori-pill-check {
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.2s ease;
  }

  .kategori-pill input:checked ~ .kategori-pill-inner {
    background: rgba(78, 205, 196, 0.15);
    border-color: var(--jemaat-accent-hover);
    box-shadow: 0 2px 6px rgba(78, 205, 196, 0.2);
  }

  .kategori-pill input:checked ~ .kategori-pill-inner .kategori-pill-check {
    opacity: 1;
    transform: scale(1);
  }

  /* ========== ERROR MESSAGE ========== */
  .jemaat-error {
    margin-top: 0.75rem;
    padding: 0.75rem 1rem;
    background: rgba(239, 68, 68, 0.08);
    border-left: 3px solid #EF4444;
    border-radius: 0.5rem;
    color: #DC2626;
    font-size: 0.875rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  /* ========== ANONIM TOGGLE CARD ========== */
  .anonim-toggle-card {
    display: block;
    cursor: pointer;
    margin: 0;
  }

  .anonim-toggle-card input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .anonim-toggle-inner {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    border-radius: var(--jemaat-radius-sm);
    border: 1px solid var(--jemaat-border);
    background: rgba(244, 196, 48, 0.06);
    border-left: 3px solid var(--jemaat-primary);
    transition: all 0.2s ease;
  }

  .anonim-toggle-card:hover .anonim-toggle-inner {
    background: rgba(244, 196, 48, 0.10);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(244, 196, 48, 0.15);
  }

  .anonim-icon {
    flex-shrink: 0;
    color: var(--jemaat-primary);
  }

  .anonim-content {
    flex: 1;
  }

  .anonim-title {
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--jemaat-text);
    margin-bottom: 0.25rem;
  }

  .anonim-desc {
    font-size: 0.8rem;
    color: var(--jemaat-text-muted);
  }

  .anonim-switch {
    position: relative;
    width: 48px;
    height: 26px;
    background: rgba(0, 0, 0, 0.12);
    border-radius: 999px;
    transition: all 0.3s ease;
    flex-shrink: 0;
  }

  .anonim-switch-knob {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .anonim-toggle-card input:checked ~ .anonim-toggle-inner .anonim-switch {
    background: var(--jemaat-primary);
  }

  .anonim-toggle-card input:checked ~ .anonim-toggle-inner .anonim-switch-knob {
    transform: translateX(22px);
  }

  /* ========== MODE SELECTOR ========== */
  .mode-selector {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
  }

  .mode-card {
    cursor: pointer;
    margin: 0;
  }

  .mode-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .mode-card-inner {
    position: relative;
    padding: 1rem 1.25rem;
    min-height: 90px;
    border-radius: var(--jemaat-radius);
    border: 2px solid var(--jemaat-border);
    background: var(--jemaat-surface);
    display: flex;
    align-items: center;
    transition: all 0.2s ease;
  }

  .mode-card:hover .mode-card-inner {
    border-color: var(--jemaat-accent);
    background: rgba(78, 205, 196, 0.04);
    transform: translateY(-2px);
    box-shadow: var(--jemaat-shadow);
  }

  .mode-card input:checked ~ .mode-card-inner {
    border-color: var(--jemaat-accent);
    background: rgba(78, 205, 196, 0.10);
    box-shadow: 0 4px 12px rgba(78, 205, 196, 0.2);
  }

  /* Badge positioned absolutely at top-right */
  .mode-card-badge {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    padding: 0.25rem 0.625rem;
    border-radius: 999px;
    background: var(--jemaat-accent);
    color: white;
    font-size: 0.65rem;
    font-weight: 600;
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.2s ease;
  }

  .mode-card input:checked ~ .mode-card-inner .mode-card-badge {
    opacity: 1;
    transform: scale(1);
  }

  /* Content: flex row with icon and text */
  .mode-card-content {
    display: flex;
    align-items: center;
    gap: 1rem;
    width: 100%;
  }

  .mode-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
  }

  /* Text: stacked title and description */
  .mode-text {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .mode-title {
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--jemaat-text);
    margin-bottom: 0.25rem;
    line-height: 1.3;
  }

  .mode-desc {
    font-size: 0.8rem;
    color: var(--jemaat-text-muted);
    line-height: 1.4;
  }

  /* ========== TEXTAREA WRAPPER ========== */
  .textarea-wrapper {
    margin-bottom: 1rem;
  }

  .textarea-counter {
    color: var(--jemaat-text-muted);
    font-weight: 600;
    font-size: 0.8rem;
  }

  .textarea-hint {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.8rem;
    color: var(--jemaat-text-muted);
  }

  /* ========== PANDUAN SECTION CARD ========== */
  .panduan-section-card {
    padding: 1.25rem;
    border-radius: var(--jemaat-radius-sm);
    border: 1px solid var(--jemaat-border);
    background: var(--jemaat-surface);
  }

  .panduan-section-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
  }

  .panduan-icon {
    font-size: 1.5rem;
  }

  .panduan-title {
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--jemaat-text);
  }

  /* ========== INFO CARD ========== */
  .info-card {
    padding: 1rem 1.25rem;
    border-radius: var(--jemaat-radius-sm);
    background: rgba(78, 205, 196, 0.08);
    border-left: 3px solid var(--jemaat-accent);
    color: var(--jemaat-text);
    font-size: 0.875rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.625rem;
  }

  .info-card svg {
    color: var(--jemaat-accent);
    flex-shrink: 0;
  }

  /* ========== PREVIEW CARD ========== */
  .preview-card {
    padding: 2rem;
    border-radius: var(--jemaat-radius);
    border: 1px solid var(--jemaat-border);
    background: linear-gradient(135deg, #FFFFFF 0%, #FFFDF6 100%);
    box-shadow: var(--jemaat-shadow);
  }

  .preview-header {
    padding-bottom: 1.25rem;
    border-bottom: 2px solid rgba(0, 0, 0, 0.06);
    margin-bottom: 1.5rem;
  }

  .preview-title {
    font-weight: 700;
    font-size: 1.25rem;
    color: var(--jemaat-text);
    margin-bottom: 0.75rem;
    line-height: 1.4;
  }

  .preview-author {
    font-size: 0.875rem;
    color: var(--jemaat-text-muted);
    display: flex;
    align-items: center;
    gap: 0.375rem;
  }

  .preview-body {
    white-space: pre-line;
    line-height: 1.8;
    font-size: 1rem;
    color: var(--jemaat-text);
  }

  .preview-bebas {
    white-space: pre-line;
    line-height: 1.8;
    font-size: 1rem;
    color: var(--jemaat-text);
  }

  .preview-panduan {
    display: flex;
    flex-direction: column;
    gap: 2rem;
  }

  .preview-section {
    padding-bottom: 1.5rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
  }

  .preview-section:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }

  .preview-section-title {
    font-weight: 700;
    font-size: 1rem;
    color: var(--jemaat-primary);
    margin-bottom: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .preview-section-content {
    white-space: pre-line;
    line-height: 1.7;
    font-size: 0.95rem;
    color: var(--jemaat-text);
  }

  /* ========== WIZARD NAVIGATION ========== */
  .wizard-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--jemaat-border);
  }

  .btn-nav {
    padding: 0.75rem 1.5rem;
    border-radius: var(--jemaat-radius-sm);
    font-size: 0.95rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .btn-nav-prev {
    background: var(--jemaat-surface);
    color: var(--jemaat-text);
    border: 1px solid var(--jemaat-border);
  }

  .btn-nav-prev:not(:disabled):hover {
    background: var(--jemaat-bg);
    transform: translateY(-1px);
    box-shadow: var(--jemaat-shadow);
  }

  .btn-nav-prev:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  .btn-nav-next {
    background: var(--jemaat-primary);
    color: var(--jemaat-text);
    box-shadow: 0 2px 8px rgba(244, 196, 48, 0.3);
  }

  .btn-nav-next:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(244, 196, 48, 0.4);
  }

  .btn-nav-next:disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }

  /* ========== ALERT STYLES ========== */
  #alert .alert {
    border-radius: var(--jemaat-radius-sm);
    border: none;
    padding: 1rem 1.25rem;
    font-weight: 500;
  }

  #alert .alert-success {
    background: rgba(34, 197, 94, 0.10);
    color: #15803D;
    border-left: 3px solid #22C55E;
  }

  #alert .alert-danger {
    background: rgba(239, 68, 68, 0.10);
    color: #DC2626;
    border-left: 3px solid #EF4444;
  }

  /* ========== RESPONSIVE (MOBILE) - FIX MINIMAL, CLEAN ========== */
@media (max-width: 768px) {
  /* Header balik normal (nggak sticky) */
  .jemaat-header {
    position: static !important;
    padding: 1rem 1.25rem !important;
    flex-direction: column;
    gap: .85rem;
    align-items: flex-start;
    background: var(--jemaat-surface);
    backdrop-filter: none;
  }

  .jemaat-body {
    padding: 1.25rem !important;
    padding-bottom: 1.25rem !important;
  }

  /* Back button full width (versi awal lebih enak) */
  .btn-back {
    align-self: stretch;
    justify-content: center;
    padding: .6rem 1rem;
  }

  /* Kalau kamu sempat bikin btn-back text jadi hidden, balikin lagi */
  .btn-back-text { display: inline !important; }

  /* Progress lebih ringkas */
  .wizard-progress-wrapper { margin-bottom: 1.25rem; }
  .wizard-progress-track { height: 8px; }
  .wizard-step-label { font-size: .85rem; }
  .wizard-step-desc { font-size: .8rem; }

  /* Form spacing lebih rapat dikit */
  .jemaat-label { font-size: .9rem; }
  .jemaat-input,
  .jemaat-textarea {
    padding: .7rem .9rem;
    font-size: .95rem;
  }
  .jemaat-textarea { min-height: 110px; }

  /* Kategori: jangan dipaksa horizontal scroll, biar wrap natural */
  .kategori-pills-wrapper {
    flex-wrap: wrap !important;
    overflow: visible !important;
    gap: .5rem;
    padding-bottom: 0 !important;
  }
  .kategori-pill-inner {
    padding: .5rem .95rem;
    font-size: .86rem;
    white-space: normal !important;
  }

  /* Mode selector balik 1 kolom (lebih kebaca) */
  .mode-selector {
    grid-template-columns: 1fr !important;
    gap: .75rem;
  }
  .mode-card-inner {
    padding: 1.15rem;
    border-radius: var(--jemaat-radius);
  }
  .mode-title { font-size: 1rem; }
  .mode-desc { font-size: .85rem; }

  /* Wizard nav balik versi awal (column-reverse, tombol full width) */
  .wizard-nav {
    position: static !important;
    flex-direction: column-reverse;
    gap: .75rem;
    margin-top: 1.5rem;
    padding-top: 1.25rem;
    background: transparent !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
  }
  .btn-nav {
    width: 100%;
    justify-content: center;
    padding: .8rem 1rem;
  }

  /* Preview lebih ringkas */
  .preview-card { padding: 1.25rem; }
  .preview-title { font-size: 1.15rem; }
}

/* Optional: kalau sempat ada breakpoint 390px yang bikin layout aneh, netralin */
@media (max-width: 390px) {
  .mode-selector { grid-template-columns: 1fr !important; }
}

</style>
@endpush
@push('scripts')
<script>
  // Wizard logic
  let step = 1;
  const totalSteps = 3;
  const steps = [...document.querySelectorAll('.wizard-step')];
  const btnPrev = document.getElementById('btnPrev');
  const btnNext = document.getElementById('btnNext');
  const progress = document.getElementById('wizardProgress');
  const stepLabel = document.getElementById('stepLabel');
  const stepDesc = document.getElementById('stepDesc');
  const form = document.getElementById('formKesaksian');
  const modeRadios = document.querySelectorAll('input[name=mode]');
  const sectionBebas = document.getElementById('sectionBebas');
  const sectionPanduan = document.getElementById('sectionPanduan');

  const stepDescriptions = {
    1: 'Informasi Dasar',
    2: 'Isi Kesaksian',
    3: 'Preview & Submit'
  };

  function setStep(n){
    step = Math.max(1, Math.min(totalSteps, n));
    steps.forEach(s => s.classList.toggle('d-none', parseInt(s.dataset.step) !== step));
    btnPrev.disabled = step === 1;
    
    // Update step label and description
    stepLabel.textContent = `Langkah ${step} dari ${totalSteps}`;
    stepDesc.textContent = stepDescriptions[step];
    
    // Update button text and style
    const btnNextText = document.getElementById('btnNextText');
    const btnNextArrow = btnNext.querySelector('.bi-arrow-right');
    
    if(step === totalSteps){
      btnNextText.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send-fill me-1" viewBox="0 0 16 16"><path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/></svg> Posting';
      btnNextArrow.classList.add('d-none');
      btnNext.classList.remove('btn-nav-submit');
    } else {
      btnNextText.textContent = 'Lanjut';
      btnNextArrow.classList.remove('d-none');
      btnNext.classList.remove('btn-nav-submit');
    }
    
    // Update progress bar width
    const progressPercent = (step / totalSteps) * 100;
    progress.style.width = progressPercent + '%';
    adjustRequiredForStep();
    if(step === 3){
      renderPreview();
    }
  }

  function toggleMode(){
    if(document.getElementById('mode_panduan').checked){
      sectionPanduan.classList.remove('d-none');
      sectionBebas.classList.add('d-none');
      [...sectionPanduan.querySelectorAll('textarea')].forEach(t => t.required = true);
      const bebasTa = sectionBebas.querySelector('textarea');
      if(bebasTa) bebasTa.required = false;
      document.getElementById('tipe_penulisan').value = 'panduan';
    } else {
      sectionPanduan.classList.add('d-none');
      sectionBebas.classList.remove('d-none');
      [...sectionPanduan.querySelectorAll('textarea')].forEach(t => t.required = false);
      const bebasTa = sectionBebas.querySelector('textarea');
      if(bebasTa) bebasTa.required = true;
      document.getElementById('tipe_penulisan').value = 'bebas';
    }
  }

  modeRadios.forEach(r => r.addEventListener('change', toggleMode));
  toggleMode();

  // Counters
  document.querySelectorAll('textarea[maxlength]')
    .forEach(t => {
      const counter = document.querySelector(`[data-count-for="${t.name}"]`);
      const update = ()=>{ if(counter) counter.textContent = t.value.length; };
      t.addEventListener('input', update); update();
    });



  function validateStep(){
    if(step === 1){
      const judul = form.querySelector('[name="judul"]');
      const kategoriChecked = form.querySelectorAll('[name="kategori[]"]:checked');
      const kategoriError = document.getElementById('kategoriError');
      
      if(!judul.value.trim()){ 
        judul.focus(); 
        return false; 
      }
      
      if(kategoriChecked.length === 0){ 
        kategoriError.classList.remove('d-none');
        form.querySelector('[name="kategori[]"]').focus();
        return false; 
      }
      kategoriError.classList.add('d-none');
      return true;
    }
    if(step === 2){
      // ensure content present and within 2500
      if(document.getElementById('mode_panduan').checked){
        const fields = ['kondisi_sebelum','perjumpaan','kehidupan_sesudah'];
        for(const f of fields){
          const el = form.querySelector(`[name="${f}"]`);
          if(!el || el.value.trim().length === 0){ el.focus(); return false; }
          if(el.value.length > 2500){ el.focus(); return false; }
        }
        return true;
      } else {
        const el = form.querySelector('[name="isi_kesaksian"]');
        if(!el || el.value.trim().length === 0){ el.focus(); return false; }
        if(el.value.length > 2500){ el.focus(); return false; }
        return true;
      }
    }
    return true;
  }

  function renderPreview(){
    const fd = new FormData(form);
    const mode = fd.get('mode') || fd.get('tipe_penulisan');
    const judul = fd.get('judul') || '(Judul tidak diisi)';
    const isAnonim = form.querySelector('#is_anonim').checked;
    const username = '{{ auth()->user()->username ?? auth()->user()->nama ?? "user" }}';
    let maskedName = username;
    if(isAnonim){
      const len = username.length;
      if(len <= 2) {
        maskedName = '*'.repeat(len);
      } else {
        // Format: 2 huruf pertama + bintang(dinamis) + 1 huruf terakhir
        // Contoh: lucas → lu**s, cindycantik → ci********k
        const stars = '*'.repeat(len - 2);
        maskedName = username.substring(0, 2) + stars + username[len - 1];
      }
    }
    
    // Update preview header
    document.getElementById('previewJudul').textContent = judul;
    document.getElementById('previewPenulis').textContent = maskedName;
    
    // Get preview containers
    const previewBebasEl = document.getElementById('previewBebasIsi');
    const previewPanduanEl = document.getElementById('previewPanduanContainer');
    
    // Check mode explicitly - supports both 'mode' and 'tipe_penulisan' field names
    const tipePenulisan = mode;
    
    if(tipePenulisan === 'panduan'){
      // Hide bebas, show panduan
      previewBebasEl.style.display = 'none';
      previewPanduanEl.style.display = 'block';
      
      // Populate panduan sections with fallback for empty content
      const kondisiSebelum = fd.get('kondisi_sebelum') || '(Belum diisi)';
      const perjumpaan = fd.get('perjumpaan') || '(Belum diisi)';
      const kehidupanSesudah = fd.get('kehidupan_sesudah') || '(Belum diisi)';
      
      document.getElementById('previewKondisiSebelum').textContent = kondisiSebelum;
      document.getElementById('previewPerjumpaan').textContent = perjumpaan;
      document.getElementById('previewKehidupanSesudah').textContent = kehidupanSesudah;
    } else {
      // Show bebas, hide panduan
      previewBebasEl.style.display = 'block';
      previewPanduanEl.style.display = 'none';
      
      // Populate bebas content with fallback
      const isiKesaksian = fd.get('isi_kesaksian') || '(Belum diisi)';
      previewBebasEl.textContent = isiKesaksian;
    }
  }

  btnPrev.addEventListener('click', ()=> setStep(step-1));
  btnNext.addEventListener('click', ()=>{
    if(!validateStep()) return;
    if(step < totalSteps){
      setStep(step+1);
    } else {
      // Step 3: Submit form
      form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    }
  });

  function adjustRequiredForStep(){
    const bebasTa = sectionBebas.querySelector('textarea');
    const panduanTAs = [...sectionPanduan.querySelectorAll('textarea')];
    if(step === 1){
      if(bebasTa) bebasTa.required = false;
      panduanTAs.forEach(t => t.required = false);
    } else if(step === 2){
      toggleMode();
    } else {
      // Step 3: do not change requirements; rely on earlier validation
    }
  }

  // initialize
  setStep(1);

  async function post(url, data){
    const res = await fetch(url, {method:'POST', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json','Content-Type':'application/json'}, body:JSON.stringify(data)});
    return res.json();
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const fd = new FormData(form);
    const mode = fd.get('mode');
    const payload = Object.fromEntries(fd.entries());
    
    // Handle multiple categories
    const kategoriChecked = [...form.querySelectorAll('[name="kategori[]"]:checked')].map(cb => cb.value);
    payload.kategori = kategoriChecked;
    
    // transform for panduan
    if(mode==='panduan'){
      payload.tipe = 'panduan';
    } else {
      payload.tipe = 'bebas';
    }
    payload.is_anonim = document.getElementById('is_anonim').checked ? 1 : 0;
    // clear any previous inline alerts (deprecated)
    const alertBox = document.getElementById('alert');
    if(alertBox){ alertBox.innerHTML=''; }
    
    // Disable button
    btnNext.disabled = true;
    const originalBtnContent = document.getElementById('btnNextText').innerHTML;
    document.getElementById('btnNextText').textContent = 'Menyimpan...';
    
    const json = await post("{{ route('kesaksian.store') }}", payload);
    if(json.status!=='success'){
      const msg = (json.message || 'Gagal memproses. Coba lagi.') + (json.errors? ('\n' + Object.values(json.errors).flat().join('\n')) : '');
      if(window.showToast){ window.showToast('error', msg); }
      btnNext.disabled = false;
      document.getElementById('btnNextText').innerHTML = originalBtnContent;
      return;
    }
    if(window.showToast){ window.showToast('success', json.message || 'Berhasil diposting.'); }
    form.reset();
    // Pop-up khusus setelah posting
    if(window.showModal){
      await window.showModal({ title: 'Berhasil', message: 'Kesaksian berhasil diposting.', type: 'success', confirmText: 'Lihat Kesaksian' });
      window.location.href = "{{ route('kesaksian.index') }}";
    } else {
      // Fallback redirect
      window.location.href = "{{ route('kesaksian.index') }}";
    }
  });
</script>
@endpush
@endsection