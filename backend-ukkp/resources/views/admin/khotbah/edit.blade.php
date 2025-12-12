@extends('layouts.admin')

@section('title', 'Edit Khotbah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Edit Khotbah</h1>
        <p class="text-muted mb-0">{{ $khotbah->judul }}</p>
    </div>
    <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="btn btn-outline-secondary">Kembali ke Detail</a>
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

<form action="{{ route('admin.khotbah.update', $khotbah) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card shadow-sm mb-4">
        <div class="card-header" style="background:#6C5CE7; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
            <h5 class="mb-0" style="font-weight:600;">Informasi Khotbah</h5>
        </div>

        <div class="card-body p-4">
            <div class="row g-4 align-items-start">

                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="color:#2D3436;">Judul Khotbah *</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" name="judul" value="{{ old('judul', $khotbah->judul) }}">
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="color:#2D3436;">Nama Pengkhotbah *</label>
                    <input type="text" class="form-control @error('nama_pengkhotbah') is-invalid @enderror" name="nama_pengkhotbah" value="{{ old('nama_pengkhotbah', $khotbah->nama_pengkhotbah) }}">
                    @error('nama_pengkhotbah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="color:#2D3436;">Audio</label>
                    <div class="p-2 rounded" style="background:#F8F9FA; border:1px solid #e5e5e5;">
                        @if(!empty($audioUrl))
                            <audio controls preload="metadata" style="width:100%;">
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

                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="color:#2D3436;">Tanggal Khotbah *</label>
                    <input type="text" class="form-control @error('tanggal_khotbah') is-invalid @enderror" name="tanggal_khotbah" placeholder="dd/mm/yyyy" value="{{ old('tanggal_khotbah', $khotbah->tanggal_khotbah) }}">
                    @error('tanggal_khotbah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="color:#2D3436;">Durasi Khotbah</label>
                    <input type="text" class="form-control" name="durasi_manual" placeholder="mm:ss atau hh:mm:ss" value="{{ old('durasi_manual', $khotbah->durasi_manual ?? '') }}">
                </div>

                <div class="col-md-12">
                    <div class="p-3 rounded" style="background:#F8F9FA; border:1px solid #e5e5e5;">
                        <span class="badge rounded-pill" style="background:#FFD93D33; color:#8a6a00;">
                            Durasi otomatis: {{ $khotbah->estimasi ? $khotbah->estimasi . ' menit' : 'Belum dihitung' }}
                        </span>

                        <span class="badge rounded-pill ms-2" style="background:#4ECDC433; color:#0d6d63;">
                            Status: {{ $khotbah->statusKhotbah->nama_status ?? 'Diproses' }}
                        </span>

                        <p class="text-muted mt-2 mb-0" style="font-size:13px;">
                            Catatan: durasi manual tidak mempengaruhi durasi otomatis sistem.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Transkrip & Ringkasan Awal -->
    <div class="row mb-4 g-3">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header text-white" style="background-color:#FF6B9D;">
                    <h6 class="mb-0">Transkrip Awal (Admin)</h6>
                </div>
                <div class="card-body">
                    <textarea name="transkrip_awal" class="form-control" rows="14" style="font-family:monospace; font-size:13px;" placeholder="Transkrip hasil STT atau editan admin">{{ old('transkrip_awal', $khotbah->transkrip_awal) }}</textarea>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header text-white" style="background-color:#4ECDC4;">
                    <h6 class="mb-0">Ringkasan Awal (Admin)</h6>
                </div>
                <div class="card-body">
                    <textarea name="ringkasan_awal" class="form-control" rows="14" style="font-family:monospace; font-size:13px;" placeholder="Ringkasan hasil model atau editan admin">{{ old('ringkasan_awal', $khotbah->ringkasan_awal) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Topik Khotbah -->
    <div class="card shadow-sm mb-4">
        <div class="card-header" style="background:#6C5CE7; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
            <h6 class="mb-0" style="font-weight:600;">Topik Khotbah</h6>
        </div>
        <div class="card-body p-4">
            <p class="text-muted small mb-3">Pilih topik yang relevan. Checklist seperti di halaman unggah.</p>
            <div class="row g-3">
                @foreach($topiks as $topik)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="form-check p-3 rounded border h-100" style="border-color:#F1F2F6; background:#FDFDFE;">
                            <input class="form-check-input" type="checkbox" name="topik[]" value="{{ $topik->id_topik_khotbah }}" id="topik{{ $topik->id_topik_khotbah }}"
                                {{ in_array($topik->id_topik_khotbah, old('topik', $khotbah->topiks->pluck('id_topik_khotbah')->toArray())) ? 'checked' : '' }}>
                            <label class="form-check-label" for="topik{{ $topik->id_topik_khotbah }}">
                                <span class="badge" style="background-color:#FFD93D; color:#2D3436;">{{ $topik->nama_topik }}</span>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Ayat Referensi -->
    <div class="card shadow-sm mb-4">
        <div class="card-header" style="background:#6C5CE7; color:white; padding:12px 20px; border-radius:8px 8px 0 0;">
            <h6 class="mb-0" style="font-weight:600;">Ayat Referensi</h6>
        </div>
        <div class="card-body p-4">
            <p class="text-muted small">Tambahkan ayat seperti di halaman detail. Pilih kitab → pasal → ayat.</p>
            <div id="ayatContainer" class="d-flex flex-column gap-3"></div>
            <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addAyatBtn" style="border-color:#6C5CE7; color:#6C5CE7;">
                <i class="fas fa-plus"></i> Tambah Ayat Referensi
            </button>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4 gap-2 flex-wrap">
        <a href="{{ route('admin.khotbah.show', $khotbah) }}" class="btn btn-outline-secondary">Batal</a>
        <div class="d-flex gap-2">
            <button type="submit" class="btn text-white px-4" style="background-color:#FF6B9D;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <button type="button" id="btnKirimGembala" class="btn btn-primary px-4">
                <i class="fas fa-paper-plane"></i> Kirim ke Gembala
            </button>
        </div>
    </div>
</form>

@endsection

@push('styles')
<style>
    .card { border-radius: 10px; }
    .card-header { border-top-left-radius: 10px; border-top-right-radius: 10px; }
    .form-check-input:checked { background-color: #FFD93D; border-color: #FFD93D; }
    .form-check-input:focus { box-shadow: 0 0 0 0.2rem rgba(255, 217, 61, 0.35); }
    .ayat-row { border: 1px solid #F1F2F6; border-radius: 8px; padding: 12px; background: #F8F9FA; }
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
                    window.location.href = data.redirect || '{{ route("admin.khotbah.index") }}';
                } else {
                    alert(data.message || 'Gagal mengirim ke gembala. Silakan coba lagi.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal mengirim ke gembala. Silakan periksa browser console untuk detail error.');
            });
        });
    }
    
    const kitabs = @json($kitabs);
    const existingAyat = @json($khotbah->ayatReferensis->map(function($a){ return [
        'kitab' => $a->kitab,
        'pasal' => $a->pasal,
        'id' => $a->id_ayat_referensi
    ]; }));

    const container = document.getElementById('ayatContainer');
    const addBtn = document.getElementById('addAyatBtn');
    let rowIndex = 0;

    function option(text, value, selected = false) {
        const opt = document.createElement('option');
        opt.value = value;
        opt.textContent = text;
        if (selected) opt.selected = true;
        return opt;
    }

    function buildRow(prefill = null) {
        const row = document.createElement('div');
        row.className = 'ayat-row';
        row.dataset.index = rowIndex;
        row.innerHTML = `
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">Kitab</label>
                    <select class="form-select kitab-select" data-index="${rowIndex}">
                        <option value="">-- Pilih Kitab --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Pasal</label>
                    <select class="form-select pasal-select" data-index="${rowIndex}" disabled>
                        <option value="">-- Pilih Pasal --</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Ayat</label>
                    <select class="form-select ayat-select" name="ayat_referensi[]" data-index="${rowIndex}" disabled>
                        <option value="">-- Pilih Ayat --</option>
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-ayat" title="Hapus">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;

        container.appendChild(row);

        const kitabSelect = row.querySelector('.kitab-select');
        kitabs.forEach(k => kitabSelect.appendChild(option(k, k)));

        if (prefill && prefill.kitab) {
            kitabSelect.value = prefill.kitab;
            loadPasal(rowIndex, prefill.kitab, prefill.pasal, prefill.id);
        }

        rowIndex++;
    }

    function loadPasal(index, kitab, selectedPasal = null, selectedAyat = null) {
        const pasalSelect = container.querySelector(`.pasal-select[data-index="${index}"]`);
        const ayatSelect = container.querySelector(`.ayat-select[data-index="${index}"]`);
        pasalSelect.innerHTML = '';
        pasalSelect.appendChild(option('-- Pilih Pasal --', ''));
        ayatSelect.innerHTML = '';
        ayatSelect.appendChild(option('-- Pilih Ayat --', ''));
        ayatSelect.disabled = true;

        if (!kitab) { pasalSelect.disabled = true; return; }

        fetch(`/admin/khotbah/get-pasal/${encodeURIComponent(kitab)}`)
            .then(r => r.json())
            .then(pasals => {
                pasals.forEach(p => pasalSelect.appendChild(option(p, p, selectedPasal && String(p) === String(selectedPasal))));
                pasalSelect.disabled = false;
                if (selectedPasal) {
                    loadAyat(index, kitab, selectedPasal, selectedAyat);
                }
            })
            .catch(() => { pasalSelect.disabled = true; });
    }

    function loadAyat(index, kitab, pasal, selectedAyat = null) {
        const ayatSelect = container.querySelector(`.ayat-select[data-index="${index}"]`);
        ayatSelect.innerHTML = '';
        ayatSelect.appendChild(option('-- Pilih Ayat --', ''));

        if (!kitab || !pasal) { ayatSelect.disabled = true; return; }

        fetch(`/admin/khotbah/get-ayat/${encodeURIComponent(kitab)}/${pasal}`)
            .then(r => r.json())
            .then(ayats => {
                ayats.forEach(a => ayatSelect.appendChild(option(`${a.ayat} — ${a.firman.substring(0, 60)}...`, a.id_ayat_referensi, selectedAyat && String(a.id_ayat_referensi) === String(selectedAyat))));
                ayatSelect.disabled = false;
            })
            .catch(() => { ayatSelect.disabled = true; });
    }

    addBtn.addEventListener('click', function() {
        buildRow();
    });

    container.addEventListener('change', function(e) {
        if (e.target.classList.contains('kitab-select')) {
            const idx = e.target.dataset.index;
            loadPasal(idx, e.target.value);
        }
        if (e.target.classList.contains('pasal-select')) {
            const idx = e.target.dataset.index;
            const kitab = container.querySelector(`.kitab-select[data-index="${idx}"]`).value;
            loadAyat(idx, kitab, e.target.value);
        }
    });

    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-ayat')) {
            e.preventDefault();
            e.target.closest('.ayat-row')?.remove();
        }
    });

    // Seed existing ayat rows or provide one blank row
    if (existingAyat.length) {
        existingAyat.forEach(a => buildRow(a));
    } else {
        buildRow();
    }
});
</script>
@endpush
