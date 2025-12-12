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
                    <div class="p-3 rounded" style="background:#F8F9FA; border-left:3px solid #4ECDC4;">
                        @php
                            $statusColor = match($khotbah->statusKhotbah->id_status_khotbah ?? 0) {
                                1 => 'secondary',    // DRAFT
                                2 => 'info',         // EDIT_ADMIN
                                3 => 'warning',      // REVISI_GEMBALA
                                4 => 'info',         // SIAP_PUBLISH
                                5 => 'success',      // DIPUBLISH
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $statusColor }}">
                            {{ $khotbah->statusKhotbah->nama_status ?? 'Tidak diketahui' }}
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
                <p class="text-muted small">Tambahkan, ubah, atau hapus ayat referensi sebagai validator gembala.</p>
                <div id="ayatContainer" class="d-flex flex-column gap-3 mb-3">
                    @foreach($khotbah->ayatReferensis as $ayat)
                        <div class="ayat-row" data-ayat-id="{{ $ayat->id_ayat_referensi }}">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4">
                                    <select class="form-select form-select-sm kitab-select" data-row-id="{{ $ayat->id_ayat_referensi }}">
                                        <option value="">Pilih Kitab</option>
                                        @foreach($kitabs as $kitab)
                                            <option value="{{ $kitab }}" {{ $ayat->kitab === $kitab ? 'selected' : '' }}>{{ $kitab }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select form-select-sm pasal-select" data-row-id="{{ $ayat->id_ayat_referensi }}" data-kitab="{{ $ayat->kitab }}" {{ empty($ayat->kitab) ? 'disabled' : '' }}>
                                        <option value="">Pilih Pasal</option>
                                        @if(!empty($ayat->kitab))
                                            @foreach($pasalList[$ayat->kitab] ?? [] as $pasal)
                                                <option value="{{ $pasal }}" {{ $ayat->pasal == $pasal ? 'selected' : '' }}>{{ $pasal }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select form-select-sm ayat-select" name="ayat_referensi[]" data-row-id="{{ $ayat->id_ayat_referensi }}" data-kitab="{{ $ayat->kitab }}" data-pasal="{{ $ayat->pasal }}" {{ empty($ayat->pasal) ? 'disabled' : '' }}>
                                        <option value="">Pilih Ayat</option>
                                        @if(!empty($ayat->kitab) && !empty($ayat->pasal))
                                            @foreach($ayatList[$ayat->kitab][$ayat->pasal] ?? [] as $ayatOption)
                                                <option value="{{ $ayatOption['id'] }}" {{ $ayatOption['id'] == $ayat->id_ayat_referensi ? 'selected' : '' }}>
                                                    {{ $ayatOption['ayat'] }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-2 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-ayat-btn">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-outline-primary btn-sm" id="addAyatBtn" style="border-color:#6C5CE7; color:#6C5CE7;">
                    <i class="fas fa-plus"></i> Tambah Ayat Referensi
                </button>
            </div>
        </div>

        <!-- Catatan untuk Admin (opsional) -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <label for="catatan" class="form-label fw-semibold text-muted" style="font-size:13px;">Catatan untuk Admin (opsional)</label>
                <textarea name="catatan" id="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="2" placeholder="Berikan konteks perubahan atau permintaan khusus...">{{ old('catatan') }}</textarea>
                @error('catatan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-between align-items-center mt-4 gap-2 flex-wrap">
            <a href="{{ route('gembala.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn text-white px-4" style="background-color:#00B894;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <button type="submit"
                        id="validateSubmit"
                        class="btn text-white px-4"
                        style="background-color:#6C5CE7;"
                        formaction="{{ route('gembala.khotbah.validate', $khotbah) }}"
                        formmethod="POST">
                    <i class="fas fa-check-circle"></i> Validasi & Kirim ke Admin
                </button>
            </div>
        </div>
    </form>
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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const kitabUrl = '{{ route("gembala.api.ayat.pasal", ":kitab") }}';
    const ayatUrl = '{{ route("gembala.api.ayat.ayat", [":kitab", ":pasal"]) }}';

    // No method override needed; routes use POST for save/validate

    // Load pasal when kitab changes
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('kitab-select')) {
            const kitab = e.target.value;
            const rowId = e.target.dataset.rowId;
            const pasalSelect = document.querySelector(`.pasal-select[data-row-id="${rowId}"]`);
            const ayatSelect = document.querySelector(`.ayat-select[data-row-id="${rowId}"]`);

            if (!kitab) {
                pasalSelect.innerHTML = '<option value="">Pilih Pasal</option>';
                pasalSelect.disabled = true;
                ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                ayatSelect.disabled = true;
                return;
            }

            axios.get(kitabUrl.replace(':kitab', kitab))
                .then(response => {
                    const pasals = response.data;
                    pasalSelect.innerHTML = '<option value="">Pilih Pasal</option>';
                    pasals.forEach(pasal => {
                        const option = document.createElement('option');
                        option.value = pasal;
                        option.textContent = pasal;
                        pasalSelect.appendChild(option);
                    });
                    pasalSelect.disabled = false;
                    ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                    ayatSelect.disabled = true;
                });
        }
    });

    // Load ayat when pasal changes
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('pasal-select')) {
            const kitab = document.querySelector(`.kitab-select[data-row-id="${e.target.dataset.rowId}"]`).value;
            const pasal = e.target.value;
            const rowId = e.target.dataset.rowId;
            const ayatSelect = document.querySelector(`.ayat-select[data-row-id="${rowId}"]`);

            if (!pasal) {
                ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                ayatSelect.disabled = true;
                return;
            }

            axios.get(ayatUrl.replace(':kitab', kitab).replace(':pasal', pasal))
                .then(response => {
                    const ayats = response.data;
                    ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                    ayats.forEach(ayat => {
                        const option = document.createElement('option');
                        option.value = ayat.id_ayat_referensi;
                        option.textContent = ayat.ayat;
                        ayatSelect.appendChild(option);
                    });
                    ayatSelect.disabled = false;
                });
        }
    });

    // Add new ayat row
    const addAyatBtn = document.getElementById('addAyatBtn');
    if (addAyatBtn) {
        addAyatBtn.addEventListener('click', function() {
            const container = document.getElementById('ayatContainer');
            const rowId = 'new-' + Date.now();
            const html = `
                <div class="ayat-row" data-row-id="${rowId}">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <select class="form-select form-select-sm kitab-select" data-row-id="${rowId}">
                                <option value="">Pilih Kitab</option>
                                @foreach($kitabs as $kitab)
                                    <option value="{{ $kitab }}">{{ $kitab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm pasal-select" data-row-id="${rowId}" disabled>
                                <option value="">Pilih Pasal</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm ayat-select" name="ayat_referensi[]" data-row-id="${rowId}" disabled>
                                <option value="">Pilih Ayat</option>
                            </select>
                        </div>
                        <div class="col-md-2 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-ayat-btn">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        });
    }

    // Remove ayat row
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-ayat-btn')) {
            e.target.closest('.ayat-row').remove();
        }
    });
});
</script>
@endpush
