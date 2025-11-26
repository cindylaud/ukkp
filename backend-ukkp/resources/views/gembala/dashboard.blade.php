@extends('layouts.jemaat')
@section('title','Dashboard Gembala')
@section('content')
<div class="container py-3">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row g-3">
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="text-muted mb-2">Total Khotbah</h6>
          <h2 class="mb-0">{{ $myKhotbah ?? 0 }}</h2>
          <small class="text-muted">Semua khotbah dalam sistem</small>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="text-muted mb-2">Menunggu Validasi</h6>
          <h2 class="mb-0">{{ $menungguValidasi ?? 0 }}</h2>
          <small class="text-muted">Perlu ditinjau oleh gembala</small>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="text-muted mb-2">Dipublikasikan</h6>
          <h2 class="mb-0">{{ $published ?? 0 }}</h2>
          <small class="text-muted">Sudah dapat dibaca jemaat</small>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-body d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('khotbah.index') }}" class="btn btn-primary">Lihat Khotbah</a>
        @if(Route::has('admin.khotbah.index'))
          <a href="{{ route('admin.khotbah.index') }}" class="btn btn-outline-primary">Kelola Khotbah (Admin)</a>
        @endif
      </div>
      <form action="{{ route('logout') }}" method="POST" class="mb-0">
        @csrf
        <button type="submit" class="btn btn-outline-danger">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
            <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
          </svg>
          Logout
        </button>
      </form>
    </div>
  </div>

  <!-- Khotbah Menunggu Validasi -->
  <div class="card mt-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Khotbah Menunggu Validasi</h5>
      <small class="text-muted">Status: Menunggu Gembala</small>
    </div>
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead>
          <tr>
            <th>Judul</th>
            <th>Pengkhotbah</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse(($pendingKhotbah ?? []) as $k)
            <tr>
              <td>{{ $k->judul }}</td>
              <td class="text-muted">{{ $k->nama_pengkhotbah }}</td>
              <td class="text-muted">{{ optional($k->tanggal_khotbah)->format('d M Y') }}</td>
              <td>
                <button class="btn btn-sm btn-primary" onclick="openValidationModal({{ $k->id_khotbah }})">Validasi</button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-muted">Tidak ada khotbah yang menunggu validasi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Riwayat Validasi Terbaru -->
  <div class="card mt-3 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Riwayat Validasi Terbaru</h5>
      <small class="text-muted">10 terakhir</small>
    </div>
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Judul Khotbah</th>
            <th>Validator</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
          @forelse(($riwayatValidasi ?? []) as $rv)
            <tr>
              <td class="text-muted">{{ optional($rv->tanggal_validasi)->format('d M Y H:i') }}</td>
              <td>{{ optional($rv->khotbah)->judul ?? '—' }}</td>
              <td class="text-muted">{{ optional($rv->user)->nama ?? '—' }}</td>
              <td class="text-muted" style="max-width:280px">{{ \Illuminate\Support\Str::limit($rv->catatan, 120) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-muted">Belum ada riwayat validasi.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Validasi Khotbah -->
  <div class="modal fade" id="validationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Validasi Khotbah: <span id="modalKhotbahTitle"></span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="validationForm" method="POST">
          @csrf
          <div class="modal-body">
            <div class="row g-3">
              <!-- Transkrip -->
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header bg-light">
                    <strong>Transkrip (Speech-to-Text)</strong>
                  </div>
                  <div class="card-body">
                    <textarea class="form-control" name="transkrip_final" id="transkripField" rows="12"></textarea>
                    <small class="text-muted">Koreksi transkrip jika ada kesalahan dari hasil STT.</small>
                  </div>
                </div>
              </div>

              <!-- Ringkasan -->
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header bg-light">
                    <strong>Ringkasan (TextRank)</strong>
                  </div>
                  <div class="card-body">
                    <textarea class="form-control" name="ringkasan_final" id="ringkasanField" rows="12"></textarea>
                    <small class="text-muted">Perbaiki ringkasan agar sesuai pesan utama khotbah.</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Ayat Referensi -->
            <div class="card mt-3">
              <div class="card-header bg-light">
                <strong>Ayat Referensi</strong>
              </div>
              <div class="card-body">
                <div id="existingAyat" class="mb-3"></div>
                <div class="row g-2">
                  <div class="col-md-4">
                    <select class="form-select" id="selectKitab">
                      <option value="">— Pilih Kitab —</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <select class="form-select" id="selectPasal" disabled>
                      <option value="">— Pilih Pasal —</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <select class="form-select" id="selectAyat" disabled>
                      <option value="">— Pilih Ayat —</option>
                    </select>
                  </div>
                  <div class="col-md-2">
                    <button type="button" class="btn btn-outline-secondary w-100" id="btnTambahAyat">Tambah</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Keputusan -->
            <div class="card mt-3">
              <div class="card-header bg-light">
                <strong>Keputusan Validasi</strong>
              </div>
              <div class="card-body">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="keputusan" id="keputusanSetuju" value="setuju" checked>
                  <label class="form-check-label" for="keputusanSetuju">Setuju (Publikasikan)</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="keputusan" id="keputusanEdit" value="edit">
                  <label class="form-check-label" for="keputusanEdit">Edit (Perlu Revisi)</label>
                </div>
                <div class="mt-3">
                  <label for="catatanField" class="form-label">Catatan (opsional):</label>
                  <textarea class="form-control" name="catatan" id="catatanField" rows="3" placeholder="Tambahkan catatan atau saran revisi..."></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Validasi</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
let currentKhotbahId = null;
let selectedAyatIds = [];

function openValidationModal(khotbahId) {
  currentKhotbahId = khotbahId;
  selectedAyatIds = [];
  
  // Fetch khotbah data
  fetch(`/gembala/validate/${khotbahId}`)
    .then(res => res.json())
    .then(data => {
      const k = data.khotbah;
      document.getElementById('modalKhotbahTitle').textContent = k.judul;
      document.getElementById('transkripField').value = k.transkrip_final || k.transkrip_awal || '';
      document.getElementById('ringkasanField').value = k.ringkasan_final || k.ringkasan_awal || '';
      
      // Set form action
      document.getElementById('validationForm').action = `/gembala/validate/${khotbahId}`;
      
      // Display existing ayat
      const existingAyatDiv = document.getElementById('existingAyat');
      if (data.ayat_referensi && data.ayat_referensi.length > 0) {
        selectedAyatIds = data.ayat_referensi.map(a => a.id_ayat_referensi);
        existingAyatDiv.innerHTML = '<strong>Ayat yang sudah ada:</strong><ul class="mb-0">' +
          data.ayat_referensi.map(a => `<li>${a.kitab} ${a.pasal}:${a.ayat}</li>`).join('') +
          '</ul>';
      } else {
        existingAyatDiv.innerHTML = '<em class="text-muted">Belum ada ayat referensi.</em>';
      }
      
      // Load kitab list
      loadKitabList();
      
      // Show modal
      const modal = new bootstrap.Modal(document.getElementById('validationModal'));
      modal.show();
    })
    .catch(err => {
      console.error(err);
      alert('Gagal memuat data khotbah.');
    });
}

function loadKitabList() {
  // Simplified: load from backend or hardcode common books
  const kitabList = ['Kejadian', 'Keluaran', 'Imamat', 'Bilangan', 'Ulangan', 'Yosua', 'Hakim-hakim', 'Rut',
    '1 Samuel', '2 Samuel', '1 Raja-raja', '2 Raja-raja', '1 Tawarikh', '2 Tawarikh', 'Ezra', 'Nehemia', 'Ester',
    'Ayub', 'Mazmur', 'Amsal', 'Pengkhotbah', 'Kidung Agung', 'Yesaya', 'Yeremia', 'Ratapan', 'Yehezkiel', 'Daniel',
    'Hosea', 'Yoel', 'Amos', 'Obaja', 'Yunus', 'Mikha', 'Nahum', 'Habakuk', 'Zefanya', 'Hagai', 'Zakharia', 'Maleakhi',
    'Matius', 'Markus', 'Lukas', 'Yohanes', 'Kisah Para Rasul', 'Roma', '1 Korintus', '2 Korintus', 'Galatia',
    'Efesus', 'Filipi', 'Kolose', '1 Tesalonika', '2 Tesalonika', '1 Timotius', '2 Timotius', 'Titus', 'Filemon',
    'Ibrani', 'Yakobus', '1 Petrus', '2 Petrus', '1 Yohanes', '2 Yohanes', '3 Yohanes', 'Yudas', 'Wahyu'];
  
  const selectKitab = document.getElementById('selectKitab');
  selectKitab.innerHTML = '<option value="">— Pilih Kitab —</option>';
  kitabList.forEach(k => {
    selectKitab.innerHTML += `<option value="${k}">${k}</option>`;
  });
}

document.getElementById('selectKitab').addEventListener('change', function() {
  const kitab = this.value;
  const selectPasal = document.getElementById('selectPasal');
  const selectAyat = document.getElementById('selectAyat');
  
  if (!kitab) {
    selectPasal.disabled = true;
    selectPasal.innerHTML = '<option value="">— Pilih Pasal —</option>';
    selectAyat.disabled = true;
    selectAyat.innerHTML = '<option value="">— Pilih Ayat —</option>';
    return;
  }
  
  // Load pasal
  fetch(`/gembala/api/ayat/pasal/${encodeURIComponent(kitab)}`)
    .then(res => res.json())
    .then(pasalList => {
      selectPasal.innerHTML = '<option value="">— Pilih Pasal —</option>';
      pasalList.forEach(p => {
        selectPasal.innerHTML += `<option value="${p}">${p}</option>`;
      });
      selectPasal.disabled = false;
      selectAyat.disabled = true;
      selectAyat.innerHTML = '<option value="">— Pilih Ayat —</option>';
    });
});

document.getElementById('selectPasal').addEventListener('change', function() {
  const kitab = document.getElementById('selectKitab').value;
  const pasal = this.value;
  const selectAyat = document.getElementById('selectAyat');
  
  if (!pasal) {
    selectAyat.disabled = true;
    selectAyat.innerHTML = '<option value="">— Pilih Ayat —</option>';
    return;
  }
  
  // Load ayat
  fetch(`/gembala/api/ayat/ayat/${encodeURIComponent(kitab)}/${pasal}`)
    .then(res => res.json())
    .then(ayatList => {
      selectAyat.innerHTML = '<option value="">— Pilih Ayat —</option>';
      ayatList.forEach(a => {
        selectAyat.innerHTML += `<option value="${a.id_ayat_referensi}">${a.ayat} - ${a.firman.substring(0, 60)}...</option>`;
      });
      selectAyat.disabled = false;
    });
});

document.getElementById('btnTambahAyat').addEventListener('click', function() {
  const selectAyat = document.getElementById('selectAyat');
  const ayatId = selectAyat.value;
  
  if (!ayatId) {
    alert('Pilih ayat terlebih dahulu.');
    return;
  }
  
  if (selectedAyatIds.includes(parseInt(ayatId))) {
    alert('Ayat sudah ditambahkan.');
    return;
  }
  
  selectedAyatIds.push(parseInt(ayatId));
  
  // Add hidden input
  const form = document.getElementById('validationForm');
  const input = document.createElement('input');
  input.type = 'hidden';
  input.name = 'ayat_referensi[]';
  input.value = ayatId;
  form.appendChild(input);
  
  // Update display
  const kitab = document.getElementById('selectKitab').value;
  const pasal = document.getElementById('selectPasal').value;
  const ayatText = selectAyat.options[selectAyat.selectedIndex].text.split(' - ')[0];
  
  const existingAyatDiv = document.getElementById('existingAyat');
  if (existingAyatDiv.querySelector('ul')) {
    existingAyatDiv.querySelector('ul').innerHTML += `<li>${kitab} ${pasal}:${ayatText}</li>`;
  } else {
    existingAyatDiv.innerHTML = '<strong>Ayat yang dipilih:</strong><ul class="mb-0"><li>' + 
      `${kitab} ${pasal}:${ayatText}</li></ul>`;
  }
  
  alert('Ayat berhasil ditambahkan.');
});
</script>
@endpush
@endsection
