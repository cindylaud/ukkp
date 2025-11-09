@extends('layouts.admin')

@section('title', 'Unggah Khotbah Baru')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Unggah Khotbah Baru</h1>
    <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

                        <form action="{{ route('admin.khotbah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="judul" class="form-label">Judul Khotbah</label>
                                        <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tanggal" class="form-label">Tanggal Khotbah</label>
                                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
                                    </div>

                  <div class="col-md-6">
                    <label for="topik_id" class="form-label">Topik Khotbah</label>
                    <select class="form-select" id="topik_id" name="topik_id" required>
                      <option value="">Pilih Topik</option>
                      @foreach($topiks as $topik)
                        <option value="{{ $topik->id_topik_khotbah }}" {{ old('topik_id') == $topik->id_topik_khotbah ? 'selected' : '' }}>
                          {{ $topik->nama_topik }}
                        </option>
                      @endforeach
                    </select>
                  </div>                                    <div class="col-12">
                                        <label for="deskripsi" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="file_khotbah" class="form-label">File Khotbah (PDF)</label>
                                        <input type="file" class="form-control" id="file_khotbah" name="file_khotbah" accept=".pdf" required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Ayat Referensi</label>
                                        <div class="ayat-referensi-container" id="ayatContainer">
                                            <div class="ayat-referensi-row mb-3 p-3 border rounded" data-index="0">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Kitab</label>
                                                        <select class="form-select kitab-select" name="ayat_referensi[0][kitab]" data-index="0" required>
                                                            <option value="">Pilih Kitab</option>
                                                            @foreach($kitabs as $singkatan => $namaLengkap)
                                                                <option value="{{ $singkatan }}">{{ $namaLengkap }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label small">Pasal</label>
                                                        <select class="form-select pasal-select" name="ayat_referensi[0][pasal]" data-index="0" required disabled>
                                                            <option value="">Pilih Pasal</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Ayat</label>
                                                        <select class="form-select ayat-select" name="ayat_referensi[0][id_ayat]" data-index="0" required disabled>
                                                            <option value="">Pilih Ayat</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end">
                                                        <button type="button" class="btn btn-danger btn-sm w-100 remove-ayat" style="display: none;">×</button>
                                                    </div>
                                                </div>
                                                <div class="ayat-preview mt-2" data-index="0" style="display: none;">
                                                    <div class="alert alert-info mb-0 small">
                                                        <strong class="ayat-reference"></strong>
                                                        <p class="mb-0 mt-1 ayat-text"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-success btn-sm mt-2" id="addAyatBtn">+ Tambah Ayat Referensi</button>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-3">
                                    <button type="submit" class="btn btn-primary">Unggah Khotbah</button>
                                </div>
            </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let ayatIndex = 1;
    const container = document.getElementById('ayatContainer');
    const addBtn = document.getElementById('addAyatBtn');
    
    // Add new ayat referensi row
    addBtn.addEventListener('click', function() {
        const newRow = document.createElement('div');
        newRow.className = 'ayat-referensi-row mb-3 p-3 border rounded';
        newRow.dataset.index = ayatIndex;
        newRow.innerHTML = `
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label small">Kitab</label>
                    <select class="form-select kitab-select" name="ayat_referensi[${ayatIndex}][kitab]" data-index="${ayatIndex}" required>
                        <option value="">Pilih Kitab</option>
                        @foreach($kitabs as $singkatan => $namaLengkap)
                            <option value="{{ $singkatan }}">{{ $namaLengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Pasal</label>
                    <select class="form-select pasal-select" name="ayat_referensi[${ayatIndex}][pasal]" data-index="${ayatIndex}" required disabled>
                        <option value="">Pilih Pasal</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Ayat</label>
                    <select class="form-select ayat-select" name="ayat_referensi[${ayatIndex}][id_ayat]" data-index="${ayatIndex}" required disabled>
                        <option value="">Pilih Ayat</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm w-100 remove-ayat">×</button>
                </div>
            </div>
            <div class="ayat-preview mt-2" data-index="${ayatIndex}" style="display: none;">
                <div class="alert alert-info mb-0 small">
                    <strong class="ayat-reference"></strong>
                    <p class="mb-0 mt-1 ayat-text"></p>
                </div>
            </div>
        `;
        container.appendChild(newRow);
        ayatIndex++;
        updateRemoveButtons();
    });
    
    // Remove ayat referensi row
    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-ayat')) {
            e.target.closest('.ayat-referensi-row').remove();
            updateRemoveButtons();
        }
    });
    
    // Update visibility of remove buttons
    function updateRemoveButtons() {
        const rows = container.querySelectorAll('.ayat-referensi-row');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-ayat');
            if (rows.length === 1) {
                removeBtn.style.display = 'none';
            } else {
                removeBtn.style.display = 'block';
            }
        });
    }
    
    // Handle kitab change - load pasal
    container.addEventListener('change', function(e) {
        if (e.target.classList.contains('kitab-select')) {
            const index = e.target.dataset.index;
            const kitab = e.target.value;
            const pasalSelect = container.querySelector(`.pasal-select[data-index="${index}"]`);
            const ayatSelect = container.querySelector(`.ayat-select[data-index="${index}"]`);
            
            if (kitab) {
                // Fetch pasal options
                const url = "{{ url('admin/api/ayat/pasal') }}/" + encodeURIComponent(kitab);
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        pasalSelect.innerHTML = '<option value="">Pilih Pasal</option>';
                        data.forEach(pasal => {
                            pasalSelect.innerHTML += `<option value="${pasal}">${pasal}</option>`;
                        });
                        pasalSelect.disabled = false;
                        
                        // Reset ayat dropdown and preview
                        ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                        ayatSelect.disabled = true;
                        
                        const preview = container.querySelector(`.ayat-preview[data-index="${index}"]`);
                        preview.style.display = 'none';
                    })
                    .catch(error => console.error('Error loading pasal:', error));
            } else {
                pasalSelect.innerHTML = '<option value="">Pilih Pasal</option>';
                pasalSelect.disabled = true;
                ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                ayatSelect.disabled = true;
                
                const preview = container.querySelector(`.ayat-preview[data-index="${index}"]`);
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
            
            if (kitab && pasal) {
                // Fetch ayat options
                const url = "{{ url('admin/api/ayat/ayat') }}/" + encodeURIComponent(kitab) + "/" + pasal;
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                        data.forEach(ayat => {
                            const option = document.createElement('option');
                            option.value = ayat.id_ayat_referensi;
                            option.textContent = ayat.ayat;
                            option.dataset.firman = ayat.firman;
                            option.dataset.ayatText = ayat.ayat;
                            ayatSelect.appendChild(option);
                        });
                        ayatSelect.disabled = false;
                    })
                    .catch(error => console.error('Error loading ayat:', error));
            } else {
                ayatSelect.innerHTML = '<option value="">Pilih Ayat</option>';
                ayatSelect.disabled = true;
            }
        }
        
        // Handle ayat change - show preview
        if (e.target.classList.contains('ayat-select')) {
            const index = e.target.dataset.index;
            const selectedOption = e.target.options[e.target.selectedIndex];
            const preview = container.querySelector(`.ayat-preview[data-index="${index}"]`);
            
            if (selectedOption.value && selectedOption.dataset.firman) {
                const kitabSelect = container.querySelector(`.kitab-select[data-index="${index}"]`);
                const pasalSelect = container.querySelector(`.pasal-select[data-index="${index}"]`);
                
                const kitabText = kitabSelect.options[kitabSelect.selectedIndex].text;
                const pasal = pasalSelect.value;
                const ayatText = selectedOption.dataset.ayatText;
                const firman = selectedOption.dataset.firman;
                
                preview.querySelector('.ayat-reference').textContent = `${kitabText} ${pasal}:${ayatText}`;
                preview.querySelector('.ayat-text').textContent = firman;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }
    });
    
    updateRemoveButtons();
});
</script>
@endpush