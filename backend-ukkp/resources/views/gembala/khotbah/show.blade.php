@extends('layouts.app')

@section('title', 'Detail Khotbah - Validasi')

@section('content')
<div class="khotbah-detail-wrapper">
    <div class="container" style="max-width: 1280px;">
        <!-- Page Header Card -->
    <div class="card shadow-sm mb-4" style="border:none; background:linear-gradient(135deg, #134e4a 0%, #2f7f6f 100%);">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 mb-2 text-white fw-bold">
                        <i class="bi bi-check-circle-fill me-2"></i>Validasi Khotbah
                    </h1>
                    <p class="mb-0 text-white-50" style="font-size:0.95rem;">
                        <i class="bi bi-megaphone me-2"></i>{{ $khotbah->judul }}
                    </p>
                </div>
                <a href="{{ route('gembala.dashboard') }}" class="btn-back-gembala">
                    <i class="bi bi-chevron-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5 class="mb-2">Terjadi Kesalahan</h5>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Informasi Khotbah (Read-only) -->
    <div class="card shadow-sm mb-4">
        <div class="card-header" style="background:#2f7f6f; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
            <h5 class="mb-0" style="font-weight:600;"><i class="bi bi-info-circle"></i> Informasi Khotbah</h5>
        </div>

        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Judul Khotbah</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #2f7f6f;">
                        <p class="mb-0 fw-semibold">{{ $khotbah->judul }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Nama Pengkhotbah</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #2f7f6f;">
                        <p class="mb-0">{{ $khotbah->nama_pengkhotbah_display }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Tanggal Khotbah</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #2f7f6f;">
                        <p class="mb-0">{{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->locale('id')->translatedFormat('d F Y') }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Durasi Estimasi</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #2f7f6f;">
                        <p class="mb-0">
                            {{ $khotbah->estimasi ? $khotbah->estimasi . ' menit' : 'Belum dihitung' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Status</label>
                    @php
                        $statusDisplay = $khotbah->getStatusDisplay();
                    @endphp
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #2f7f6f;">
                        <span class="badge" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }}; border: none;">
                            {{ $statusDisplay['label'] }}
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Audio</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #2f7f6f;">
                        @if(!empty($audioUrl))
                            <audio controls style="width:100%; max-width:300px;">
                                <source src="{{ $audioUrl }}" type="audio/mpeg">
                                Browser Anda tidak mendukung audio.
                            </audio>
                        @elseif($khotbah->audio_file)
                            <small class="text-muted">Audio tersimpan: {{ $khotbah->audio_file }}</small>
                        @else
                            <small class="text-muted">Belum ada audio</small>
                        @endif
                        
                        {{-- Source Label --}}
                        <div class="mt-2">
                            @if(!empty($khotbah->audio_file))
                                <span class="badge badge-source-audio">
                                    <i class="bi bi-mic-fill"></i> Sumber: Audio
                                </span>
                            @elseif(!empty($khotbah->transkrip_awal))
                                <span class="badge badge-source-manual">
                                    <i class="bi bi-pencil-square"></i> Sumber: Manual
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('gembala.khotbah.save', $khotbah) }}" method="POST">
        @csrf

        <!-- Transkrip Awal vs Transkrip Final -->
<div class="row mb-4 g-3">
    <!-- Transkrip Awal -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header text-white d-flex align-items-center" style="background-color:#134e4a; padding:12px 20px;">
                <i class="bi bi-file-earmark-text me-2"></i>
                <h6 class="mb-0 fw-semibold">Transkrip Awal (dari Admin)</h6>
            </div>
            <div class="card-body p-3">
                <textarea
                    class="form-control content-text"
                    readonly
                    style="height:290px; resize:none; background:#ffffff; border:1px solid #dee2e6;"
                >{{ trim($khotbah->transkrip_awal ?? 'Belum ada transkrip awal') }}</textarea>

                <small class="card-note d-block mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Ini adalah transkrip dari admin.
                </small>
            </div>
        </div>
    </div>

    <!-- Transkrip Final -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header text-white d-flex align-items-center" style="background-color:#2f7f6f; padding:12px 20px;">
                <i class="bi bi-pencil-square me-2"></i>
                <h6 class="mb-0 fw-semibold">Transkrip Final (Edit di sini)</h6>
            </div>
            <div class="card-body p-3">
                <textarea
                    name="transkrip_final"
                    class="form-control content-text @error('transkrip_final') is-invalid @enderror"
                    style="height:290px; resize:vertical; border:1px solid #dee2e6;"
                >{{ old('transkrip_final', $khotbah->transkrip_final ?? $khotbah->transkrip_awal) }}</textarea>

                @error('transkrip_final')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                <small class="card-note d-block mt-2">
                    <i class="bi bi-pencil me-1"></i>
                    Versi final yang akan dibaca jemaat.
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Awal vs Ringkasan Final -->
<div class="row mb-4 g-3">
    <!-- Ringkasan Awal -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header text-white d-flex align-items-center" style="background-color:#134e4a; padding:12px 20px;">
                <i class="bi bi-card-text me-2"></i>
                <h6 class="mb-0 fw-semibold">Ringkasan Awal (dari Admin)</h6>
            </div>
            <div class="card-body p-3">
                <textarea
                    class="form-control content-text"
                    readonly
                    style="height:290px; resize:none; background:#ffffff; border:1px solid #dee2e6;"
                >{{ trim($khotbah->ringkasan_awal ?? 'Belum ada ringkasan awal') }}</textarea>

                <small class="card-note d-block mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Ini adalah ringkasan dari admin.
                </small>
            </div>
        </div>
    </div>

    <!-- Ringkasan Final -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header text-white d-flex align-items-center" style="background-color:#2f7f6f; padding:12px 20px;">
                <i class="bi bi-pen me-2"></i>
                <h6 class="mb-0 fw-semibold">Ringkasan Final (Edit di sini)</h6>
            </div>
            <div class="card-body p-3">
                <textarea
                    name="ringkasan_final"
                    class="form-control content-text @error('ringkasan_final') is-invalid @enderror"
                    style="height:290px; resize:vertical; border:1px solid #dee2e6;"
                >{{ old('ringkasan_final', $khotbah->ringkasan_final ?? $khotbah->ringkasan_awal) }}</textarea>

                @error('ringkasan_final')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                <small class="card-note d-block mt-2">
                    <i class="bi bi-pencil me-1"></i>
                    Versi final yang akan dibaca jemaat.
                </small>
            </div>
        </div>
    </div>
</div>

        <!-- Ayat Referensi -->
        <div class="card shadow-sm mb-4">
            <div class="card-header" style="background:#2f7f6f; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
                <h6 class="mb-0" style="font-weight:600;">Ayat Referensi</h6>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small">Pilih Kitab → Pasal → Ayat, lalu klik Preview untuk melihat teks, kemudian Tambah</p>
                
                <!-- Form untuk tambah ayat -->
                @if(isset($kitabOptions) && $kitabOptions->count() > 0)
                <div class="row g-2 mb-4 p-3 rounded" style="background:#f0f9f7; border:1px solid #cfe6e0;">
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold" style="color:#134e4a;">Kitab</label>
                        <select id="newAyatKitab" class="form-select form-select-sm gembala-select">
                            <option value="">-- Pilih Kitab --</option>
                            @foreach($kitabOptions as $kitab)
                                <option value="{{ $kitab['nama'] }}">{{ $kitab['nama_lengkap'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold" style="color:#134e4a;">Pasal</label>
                        <select id="newAyatPasal" class="form-select form-select-sm gembala-select" disabled>
                            <option value="">-- Pilih Pasal --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold" style="color:#134e4a;">Ayat Mulai</label>
                        <select id="newAyatMulai" class="form-select form-select-sm gembala-select" disabled>
                            <option value="">-- Pilih Ayat --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold" style="color:#134e4a;">Ayat Selesai</label>
                        <select id="newAyatSelesai" class="form-select form-select-sm gembala-select" disabled>
                            <option value="">-- Opsional --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" id="btnPreviewAyat" class="btn btn-outline-primary btn-sm w-100 gembala-btn-preview">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                </div>
                @else
                <div class="alert alert-warning mt-3\" role=\"alert\">
                    <i class="fas fa-exclamation-triangle"></i> Data ayat referensi belum tersedia. Silakan hubungi administrator.
                </div>
                @endif
                
                <!-- Preview section -->
                <div id="previewSection" class="mb-4 p-3 rounded" style="background:#e7f3f0; border:1px solid #2f7f6f; display:none;">
                    <div class="row">
                        <div class="col-md-9">
                            <p class="small fw-semibold mb-2" style="color:#134e4a;">Teks Firman:</p>
                            <div id="previewFirman" class="p-2 rounded" style="background:white; font-size:13px; max-height:200px; overflow-y:auto; border:1px solid #cfe6e0; font-family:monospace; color:#134e4a;">
                                <!-- Firman text will be inserted here -->
                            </div>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="btnAddAyat" class="btn btn-success w-100 gembala-btn-add" disabled>
                                <i class="fas fa-check"></i> Tambah Ayat
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- List existing ayat -->
                <div class="mb-4">
                    <p class="small fw-semibold mb-2">Ayat yang sudah ditambahkan:</p>
                    <div id="existingAyatList">
                        <!-- Grouped ayat badges will be displayed here -->
                    </div>
                    <p id="emptyAyatMsg" class="text-muted small">Belum ada ayat ditambahkan.</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons untuk SIMPAN PERUBAHAN & SETUJU -->
        @php
            // Enable "Setujui" if admin content exists
            $canApprove = !empty($khotbah->transkrip_awal) || !empty($khotbah->ringkasan_awal);
        @endphp
        <div class="d-flex justify-content-between align-items-center mt-4 gap-2 flex-wrap">
            <a href="{{ route('gembala.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
            <div class="d-flex gap-2">
                <button type="submit" class="btn text-white px-4" style="background-color:#2f7f6f;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <form action="{{ route('gembala.khotbah.approve', $khotbah) }}" method="POST" onsubmit="return confirm('Setujui tanpa perubahan tambahan? Versi final akan disalin dari versi awal.');">
                    @csrf
                    <button type="submit" class="btn px-4 {{ $canApprove ? 'btn-success' : 'btn-secondary disabled' }}">
                        <i class="fas fa-thumbs-up"></i> Setuju
                    </button>
                </form>
            </div>
        </div>
    </form>

    <!-- Form Terpisah untuk VALIDASI & KIRIM dengan Catatan WAJIB -->
    <div class="card shadow-sm mb-4 mt-4">
        <div class="card-header" style="background:#134e4a; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
            <h5 class="mb-0" style="font-weight:600;"><i class="fas fa-clipboard-check"></i> Validasi Khotbah</h5>
        </div>
        <div class="card-body p-4">
            <p class="text-muted small mb-3">Sebelum mengirim ke Admin, berikan catatan validasi untuk menjelaskan hasil review Anda.</p>
            
            <form action="{{ route('gembala.khotbah.validate', $khotbah) }}" method="POST">
                @csrf

                <!-- Catatan WAJIB untuk Validasi -->
                <div class="mb-3">
                    <label for="catatanValidasi" class="form-label fw-semibold" style="color:#2D3436;">
                        Catatan Validasi <span class="text-danger">*</span>
                    </label>
                    <textarea name="catatan" 
                              id="catatanValidasi" 
                              class="form-control @error('catatan') is-invalid @enderror" 
                              rows="4" 
                              placeholder="Contoh: Khotbah sudah diperiksa. Catatan: Perlu perbaikan pada bagian X..." 
                              required>{{ old('catatan') }}</textarea>
                    @error('catatan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <!-- Action Button untuk VALIDASI -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('gembala.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn text-white px-4" style="background-color:#134e4a;">
                        <i class="fas fa-check-circle"></i> Validasi & Kirim ke Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>
</div> {{-- End khotbah-detail-wrapper --}}

@endsection

@push('styles')
<style>
    /* ========== KHOTBAH DETAIL PAGE WRAPPER - SOFT YELLOW SEPERTI DASHBOARD ADMIN ========== */
    .khotbah-detail-wrapper {
        background-color: #FDFCF6; /* Soft yellow/cream - konsisten dengan Dashboard Admin & Kelola Khotbah */
        min-height: 100vh;
        padding: 24px 0 48px 0;
        margin-left: -2rem;
        margin-right: -2rem;
        padding-left: 2rem;
        padding-right: 2rem;
        /* Ensure background covers full width di dalam container */
        width: calc(100% + 4rem);
        position: relative;
    }

    /* Override main/container background ketika detail wrapper ada */
    main:has(.khotbah-detail-wrapper),
    [role="main"]:has(.khotbah-detail-wrapper) {
        background-color: transparent !important;
    }

    /* ========== CARD STYLING KONSISTEN DENGAN KELOLA KHOTBAH ========== */
    .card {
        border-radius: 12px;
        background: #ffffff;
        border: none;
        box-shadow: 0 4px 12px rgba(19, 78, 74, 0.08);
        transition: box-shadow 0.3s ease;
    }
    
    .card.shadow-sm {
        border-left: 4px solid #2f7f6f; /* Accent teal kiri */
        box-shadow: 0 4px 12px rgba(19, 78, 74, 0.08);
    }
    
    .card:hover {
        box-shadow: 0 6px 18px rgba(19, 78, 74, 0.12);
    }
    
    .card-header {
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    /* ========== CARD NOTE / DESCRIPTION STYLING ========== */
    .card-note {
        font-size: 13px;
        font-weight: 500;
        color: #2f7f6f;
        line-height: 1.4;
        letter-spacing: 0.3px;
    }

    .card-note i {
        color: #2f7f6f;
        opacity: 0.85;
    }

    /* Tombol Kembali Gembala - Modern & Elegan */
    .btn-back-gembala {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 18px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1.5px solid rgba(255, 255, 255, 0.4);
        border-radius: 10px;
        color: #ffffff;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .btn-back-gembala i {
        font-size: 16px;
        transition: transform 0.3s ease;
    }
    
    .btn-back-gembala:hover {
        background: rgba(255, 255, 255, 0.95);
        border-color: rgba(255, 255, 255, 0.8);
        color: #134e4a;
        transform: translateX(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .btn-back-gembala:hover i {
        transform: translateX(-2px);
    }
    
    .btn-back-gembala:active {
        transform: translateX(-1px);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }
    
    /* Responsive - Mobile */
    @media (max-width: 576px) {
        .btn-back-gembala {
            padding: 6px 14px;
            font-size: 13px;
        }
        
        .btn-back-gembala span {
            display: none;
        }
        
        .btn-back-gembala i {
            font-size: 18px;
        }
    }

    .card { border-radius: 12px; }
    .card-header { border-top-left-radius: 12px; border-top-right-radius: 12px; }
    .form-check-input:checked { background-color: #FFD93D; border-color: #FFD93D; }
    .form-check-input:focus { box-shadow: 0 0 0 0.2rem rgba(255, 217, 61, 0.35); }
    .ayat-row { border: 1px solid #F1F2F6; border-radius: 8px; padding: 12px; background: #F8F9FA; }
    .form-select-sm { font-size: 13px; }
    
    /* ========== SOURCE BADGES ========== */
    .badge-source-audio {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.7rem;
        background: linear-gradient(135deg, #dbeafe, #e0f2fe);
        color: #1e40af;
        border: 1px solid rgba(30, 64, 175, 0.2);
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .badge-source-audio i {
        color: #3b82f6;
    }

    .badge-source-manual {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.7rem;
        background: linear-gradient(135deg, #fef3c7, #fef9c3);
        color: #92400e;
        border: 1px solid rgba(146, 64, 14, 0.2);
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .badge-source-manual i {
        color: #f59e0b;
    }



    .content-text {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    font-size: 15px;
    line-height: 1.6;
    color: #212529;
}

    /* Content Text Styling - Applied to all content boxes */
    /* .content-text {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: 15px !important;
        line-height: 1.6 !important;
        color: #212529 !important;
        text-align: left !important;
        letter-spacing: normal !important;
        white-space: pre-wrap !important;
        word-wrap: break-word !important;
        margin: 0 !important;
    } */
    
    /* Reset paragraph margins inside content boxes */
    .content-text p {
        margin: 0 0 0.5em 0 !important;
        padding: 0 !important;
        text-align: left !important;
    }
    
    .content-text p:last-child {
        margin-bottom: 0 !important;
    }
    
    /* Ensure textarea inherits all text properties */
    textarea.content-text {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    }
    
    /* Gembala Select Styling */
    .gembala-select {
        border: 1.5px solid #cfe6e0;
        background: white;
        color: #134e4a;
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .gembala-select:hover:not(:disabled) {
        border-color: #2f7f6f;
        background: #f9fdfb;
    }
    
    .gembala-select:focus {
        border-color: #2f7f6f;
        box-shadow: 0 0 0 0.25rem rgba(47, 127, 111, 0.12);
        background: white;
        outline: none;
    }
    
    .gembala-select:disabled {
        background-color: #f0f4f3;
        color: #9ca3af;
        border-color: #e5e7eb;
        cursor: not-allowed;
    }
    
    .gembala-select option {
        padding: 8px;
        color: #134e4a;
        background: white;
    }
    
    .gembala-select option:first-child {
        color: #6b7280;
        font-style: italic;
    }
    
    .gembala-select option:hover,
    .gembala-select option:checked {
        background: #e7f3f0;
        color: #134e4a;
    }
    
    /* Gembala Button Styling */
    .gembala-btn-preview {
        background: white;
        color: #2f7f6f;
        border: 1.5px solid #2f7f6f;
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .gembala-btn-preview:hover {
        background: #2f7f6f;
        color: white;
        border-color: #2f7f6f;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(47, 127, 111, 0.2);
    }
    
    .gembala-btn-add {
        background: #2f7f6f;
        border: 1.5px solid #2f7f6f;
        color: white;
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .gembala-btn-add:hover:not(:disabled) {
        background: #134e4a;
        border-color: #134e4a;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(19, 78, 74, 0.2);
    }
    
    .gembala-btn-add:disabled {
        background: #d1d5db;
        border-color: #d1d5db;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    /* Ayat badge styles */
    .ayat-badge {
        position: relative;
        background-color: #e7f3f0;
        color: #134e4a;
        padding: 6px 30px 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        display: inline-block;
        margin: 4px;
        transition: all 0.2s;
        border: 1px solid #cfe6e0;
    }
    .ayat-badge:hover {
        background-color: #d0eae4;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(47, 127, 111, 0.15);
    }
    .ayat-badge .btn-close {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10px;
        opacity: 0.5;
        padding: 0;
        width: 14px;
        height: 14px;
    }
    .ayat-badge .btn-close:hover {
        opacity: 1;
    }
    .kitab-group {
        margin-bottom: 16px;
        padding: 12px;
        background: #f0f9f7;
        border-radius: 8px;
        border-left: 4px solid #2f7f6f;
    }
    .kitab-title {
        font-weight: 600;
        color: #2D3436;
        margin-bottom: 8px;
        font-size: 14px;
    }
    .kitab-title::before {
        content: "📖 ";
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    // Validate CSRF token exists
    if (!csrfToken) {
        console.error('CSRF token not found in meta tag. AJAX requests may fail.');
        alert('Error: CSRF token tidak ditemukan. Silakan refresh halaman.');
    } else {
        console.log('CSRF token loaded successfully');
    }

    // ============= AYAT REFERENSI FORM =============
    
    // Mapping kode kitab → nama lengkap untuk display
    const kitabMapping = {!! json_encode(config('alkitab.mapping')) !!};
    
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

    // Helper: convert kitab code to full name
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
            alert('Harap lengkapi: Kitab, Pasal, dan Ayat Mulai');
            return;
        }

        if (ayatSelesai < ayatMulai) {
            alert('Ayat Selesai harus >= Ayat Mulai');
            return;
        }

        try {
            const response = await fetch(`/api/alkitab/firman?kitab=${kitab}&pasal=${pasal}&ayat_mulai=${ayatMulai}&ayat_selesai=${ayatSelesai}`);
            const data = await response.json();

            if (!data.firman) {
                alert('Ayat tidak ditemukan untuk kitab/pasal/ayat yang dipilih.');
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
            alert('Gagal load preview. Silakan periksa konsol untuk detail.');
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
            alert('Ayat ini sudah ditambahkan sebelumnya.');
            return;
        }

        try {
            const response = await fetch('{{ route("gembala.khotbah.ayat-range", $khotbah) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(previewData)
            });

            // Check if response is OK before parsing JSON
            if (!response.ok) {
                // Handle specific error codes
                if (response.status === 419) {
                    const errorData = await response.json().catch(() => ({ message: 'CSRF token expired' }));
                    alert('Sesi Anda telah kedaluwarsa. Halaman akan di-refresh.');
                    console.error('CSRF error (419):', errorData);
                    window.location.reload();
                    return;
                }
                
                const errorText = await response.text();
                console.error('Server error response:', errorText);
                throw new Error(`Server error ${response.status}: ${response.statusText}`);
            }

            const result = await response.json();
            console.log('Add ayat result:', result);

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
                // Use SweetAlert2 if available, otherwise fallback to alert
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: `Berhasil menambah ${inserted} ayat referensi.`,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert(`Berhasil menambah ${inserted} ayat referensi.`);
                }
            } else {
                console.error('Backend returned error:', result);
                alert('Gagal menambah ayat: ' + (result.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Add ayat fetch error:', error);
            console.error('Error details:', {
                message: error.message,
                stack: error.stack,
                previewData: previewData
            });
            alert('Gagal menambah ayat. Error: ' + error.message + '. Silakan periksa konsol untuk detail.');
        }
    });

    function addAyatToList(ayat) {
        emptyMsg.style.display = 'none';
        
        // Check if we already have group for this kitab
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
            badgesContainer.className = 'd-flex flex-wrap';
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
            await removeAyat(ayat);
            badge.remove();
            existingAyats = existingAyats.filter(a => !(a.kitab === ayat.kitab && a.pasal === ayat.pasal && a.ayat_mulai === ayat.ayat_mulai && a.ayat_selesai === ayat.ayat_selesai));
            
            // Remove kitab group if no more badges
            if (badgesContainer.children.length === 0) {
                kitabGroup.remove();
            }
            
            if (existingAyats.length === 0) {
                emptyMsg.style.display = 'block';
            }
        });
        
        badge.appendChild(closeBtn);
        badgesContainer.appendChild(badge);
    }

    async function removeAyat(ayat) {
        // Delete all verses in the range
        try {
            for (let i = ayat.ayat_mulai; i <= ayat.ayat_selesai; i++) {
                await fetch('{{ route("gembala.khotbah.ayat-remove", $khotbah) }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        kitab: ayat.kitab,
                        pasal: ayat.pasal,
                        ayat: i
                    })
                });
            }
        } catch (error) {
            console.error('Remove ayat error:', error);
        }
    }

    async function loadExistingAyats() {
        try {
            const response = await fetch('{{ route("gembala.khotbah.ayat-list", $khotbah) }}');
            const result = await response.json();

            if (result.success && Array.isArray(result.data) && result.data.length > 0) {
                // Backend now returns ranges with label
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
