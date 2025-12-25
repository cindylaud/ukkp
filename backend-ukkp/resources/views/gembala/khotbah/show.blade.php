@extends('layouts.jemaat')

@section('title', 'Detail Khotbah - Validasi')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Validasi Khotbah</h1>
            <p class="text-muted mb-0">{{ $khotbah->judul }}</p>
        </div>
        <a href="{{ route('gembala.dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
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
        <div class="card-header" style="background:#4ECDC4; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
            <h5 class="mb-0" style="font-weight:600;">Informasi Khotbah</h5>
        </div>

        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Judul Khotbah</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #4ECDC4;">
                        <p class="mb-0 fw-semibold">{{ $khotbah->judul }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Nama Pengkhotbah</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #4ECDC4;">
                        <p class="mb-0">{{ $khotbah->nama_pengkhotbah }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Tanggal Khotbah</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #4ECDC4;">
                        <p class="mb-0">{{ \Carbon\Carbon::parse($khotbah->tanggal_khotbah)->format('d F Y') }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Durasi Estimasi</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #4ECDC4;">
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
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #4ECDC4;">
                        <span class="badge" style="background-color: {{ $statusDisplay['bg'] }}; color: {{ $statusDisplay['text'] }}; border: none;">
                            {{ $statusDisplay['label'] }}
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted" style="font-size:13px;">Audio</label>
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #4ECDC4;">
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
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('gembala.khotbah.save', $khotbah) }}" method="POST">
        @csrf

        <!-- Transkrip Awal (Read-only) vs Transkrip Final (Editable) -->
        <div class="row mb-4 g-3">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header text-white" style="background-color:#A29BFE;">
                        <h6 class="mb-0">Transkrip Awal (dari Admin)</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-control" style="height:250px; overflow-y:auto; background:#F8F9FA; border:1px solid #e5e5e5; padding:12px; font-family:monospace; font-size:13px; line-height:1.5;">
                            {{ $khotbah->transkrip_awal ?: '<em class="text-muted">Belum ada transkrip awal</em>' }}
                        </div>
                        <small class="text-muted d-block mt-2">Ini adalah transkrip dari admin. Gunakan transkrip final di sebelah untuk membuat versi yang lebih baik.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header text-white" style="background-color:#FF6B9D;">
                        <h6 class="mb-0">Transkrip Final (Edit di sini)</h6>
                    </div>
                    <div class="card-body">
                        <textarea name="transkrip_final" class="form-control @error('transkrip_final') is-invalid @enderror" rows="12" style="font-family:monospace; font-size:13px;" placeholder="Edit dan sempurnakan transkrip final di sini...">{{ old('transkrip_final', $khotbah->transkrip_final ?? $khotbah->transkrip_awal) }}</textarea>
                        @error('transkrip_final')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <small class="text-muted d-block mt-2">Versi final yang akan dibaca jemaat. Anda bisa mengedit, memperbaiki, atau menyempurnakan di sini.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Awal (Read-only) vs Ringkasan Final (Editable) -->
        <div class="row mb-4 g-3">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header text-white" style="background-color:#74B9FF;">
                        <h6 class="mb-0">Ringkasan Awal (dari Admin)</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-control" style="height:250px; overflow-y:auto; background:#F8F9FA; border:1px solid #e5e5e5; padding:12px; font-family:monospace; font-size:13px; line-height:1.5;">
                            {{ $khotbah->ringkasan_awal ?: '<em class="text-muted">Belum ada ringkasan awal</em>' }}
                        </div>
                        <small class="text-muted d-block mt-2">Ini adalah ringkasan dari admin. Gunakan ringkasan final di sebelah untuk membuat versi yang lebih baik.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header text-white" style="background-color:#00B894;">
                        <h6 class="mb-0">Ringkasan Final (Edit di sini)</h6>
                    </div>
                    <div class="card-body">
                        <textarea name="ringkasan_final" class="form-control @error('ringkasan_final') is-invalid @enderror" rows="12" style="font-family:monospace; font-size:13px;" placeholder="Edit dan sempurnakan ringkasan final di sini...">{{ old('ringkasan_final', $khotbah->ringkasan_final ?? $khotbah->ringkasan_awal) }}</textarea>
                        @error('ringkasan_final')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <small class="text-muted d-block mt-2">Versi final yang akan dibaca jemaat. Anda bisa mengedit, memperbaiki, atau menyempurnakan di sini.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ayat Referensi -->
        <div class="card shadow-sm mb-4">
            <div class="card-header" style="background:#6C5CE7; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
                <h6 class="mb-0" style="font-weight:600;">Ayat Referensi</h6>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small">Tambahkan ayat dengan cara: 1) Pilih Kitab 2) Pilih Pasal 3) Pilih Ayat Mulai & Ayat Selesai (opsional untuk range) 4) Preview muncul otomatis. Setelah itu klik "Tambah"</p>
                
                <!-- Form untuk tambah ayat -->
                @if(isset($kitabOptions) && $kitabOptions->count() > 0)
                <div class="row g-2 mb-4 p-3 rounded" style="background:#F8F9FA; border:1px solid #e5e5e5;">
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Kitab</label>
                        <select id="newAyatKitab" class="form-select form-select-sm">
                            <option value="">-- Pilih Kitab --</option>
                            @foreach($kitabOptions as $kitab)
                                <option value="{{ $kitab['nama'] }}">{{ $kitab['nama_lengkap'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Pasal</label>
                        <select id="newAyatPasal" class="form-select form-select-sm" disabled>
                            <option value="">-- Pilih Pasal --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Ayat Mulai</label>
                        <select id="newAyatMulai" class="form-select form-select-sm" disabled>
                            <option value="">-- Pilih Ayat --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Ayat Selesai</label>
                        <select id="newAyatSelesai" class="form-select form-select-sm" disabled>
                            <option value="">-- Opsional --</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" id="btnPreviewAyat" class="btn btn-outline-secondary btn-sm w-100">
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
                <div id="previewSection" class="mb-4 p-3 rounded" style="background:#FFF3CD; border:1px solid #FFC107; display:none;">
                    <div class="row">
                        <div class="col-md-9">
                            <p class="small fw-semibold mb-2" style="color:#856404;">Teks Firman:</p>
                            <div id="previewFirman" class="p-2 rounded" style="background:white; font-size:13px; max-height:200px; overflow-y:auto; border:1px solid #FFC107; font-family:monospace;">
                                <!-- Firman text will be inserted here -->
                            </div>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="btnAddAyat" class="btn btn-success w-100" disabled>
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
                <button type="submit" class="btn text-white px-4" style="background-color:#00B894;">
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
        <div class="card-header" style="background:#6C5CE7; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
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
                    <button type="submit" class="btn text-white px-4" style="background-color:#6C5CE7;">
                        <i class="fas fa-check-circle"></i> Validasi & Kirim ke Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .card { border-radius: 10px; }
    .card-header { border-top-left-radius: 10px; border-top-right-radius: 10px; }
    .form-check-input:checked { background-color: #FFD93D; border-color: #FFD93D; }
    .form-check-input:focus { box-shadow: 0 0 0 0.2rem rgba(255, 217, 61, 0.35); }
    .ayat-row { border: 1px solid #F1F2F6; border-radius: 8px; padding: 12px; background: #F8F9FA; }
    .form-select-sm { font-size: 13px; }
    
    /* Ayat badge styles */
    .ayat-badge {
        position: relative;
        background-color: #D1ECF1;
        color: #0C5460;
        padding: 6px 30px 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        display: inline-block;
        margin: 4px;
        transition: all 0.2s;
    }
    .ayat-badge:hover {
        background-color: #BEE5EB;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
        background: #F8F9FA;
        border-radius: 8px;
        border-left: 4px solid #00B894;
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
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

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
                alert('Gagal menambah ayat: ' + result.message);
            }
        } catch (error) {
            console.error('Add ayat error:', error);
            alert('Gagal menambah ayat. Silakan periksa konsol.');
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
