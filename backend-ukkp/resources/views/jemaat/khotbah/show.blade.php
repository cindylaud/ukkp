@extends('layouts.jemaat')

@section('title', $khotbah->judul)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 mb-0">{{ $khotbah->judul }}</h1>
    <div class="text-muted small">{{ $khotbah->nama_pengkhotbah }} • {{ optional($khotbah->tanggal_khotbah)->format('d M Y') }}</div>
  </div>
  <div class="d-flex gap-2">
    @php
      $isLiked = auth()->user()->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
      $isBookmarked = auth()->user()->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
      // Adjusted to new FK column name khotbah_id_khotbah
      $doneRecord = auth()->user()->doneKhotbahs()->where('khotbah_id_khotbah', $khotbah->id_khotbah)->latest('selesai')->first();
      $isDone = (bool) $doneRecord;
    @endphp
    
    <button type="button" class="btn btn-outline-danger btn-sm action-btn" data-action="like" data-khotbah-id="{{ $khotbah->id_khotbah }}" data-active="{{ $isLiked ? 'true' : 'false' }}" title="Suka">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-heart{{ $isLiked ? '-fill' : '' }}" viewBox="0 0 16 16">
        @if($isLiked)
        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
        @else
        <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>
        @endif
      </svg>
    </button>

    <button type="button" class="btn btn-outline-primary btn-sm action-btn" data-action="bookmark" data-khotbah-id="{{ $khotbah->id_khotbah }}" data-active="{{ $isBookmarked ? 'true' : 'false' }}" title="Simpan">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }}" viewBox="0 0 16 16">
        @if($isBookmarked)
        <path d="M2 2v13.5a.5.5 0 0 0 .74.439L8 13.069l5.26 2.87A.5.5 0 0 0 14 15.5V2a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2"/>
        @else
        <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1z"/>
        @endif
      </svg>
    </button>

  <button type="button" class="btn btn-outline-success btn-sm action-btn" data-action="done" data-khotbah-id="{{ $khotbah->id_khotbah }}" data-active="{{ $isDone ? 'true' : 'false' }}" title="Tandai Selesai / Simpan Durasi">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check{{ $isDone ? '-circle-fill' : '-circle' }}" viewBox="0 0 16 16">
        @if($isDone)
        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
        @else
        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
        <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/>
        @endif
      </svg>
    </button>
  </div>
</div>

@php
  $estimasiMenit = $khotbah->estimasi; // integer menit dari admin
  $durasiMenit = $doneRecord?->durasi; // disimpan langsung saat selesai
  $durasiLebihPendek = $doneRecord && $estimasiMenit && $durasiMenit && $durasiMenit < $estimasiMenit;
@endphp

@if($estimasiMenit)
  <div class="alert alert-info py-2 small">
    <strong>⏱️ Estimasi waktu membaca:</strong> {{ $estimasiMenit }} menit
    @if($doneRecord && $durasiMenit)
      <br>
      <strong>Durasi kamu:</strong> {{ $durasiMenit }} menit.
      @if($durasiLebihPendek)
        <div class="mt-1 text-muted">Kamu membaca {{ $estimasiMenit - $durasiMenit }} menit lebih cepat dari estimasi. Luangkan waktu untuk merenungkan lagi bila perlu 💡</div>
      @endif
    @elseif($doneRecord && !$durasiMenit)
      <div class="mt-1 text-muted">Waktu bacamu belum terekam semua nih 🌸 Klik 'selesai' dulu, lalu refresh biar datanya lengkap 💫</div>
    @else
      <div class="mt-1 text-muted">Mulai membaca dan tandai selesai agar durasi kamu tercatat.</div>
    @endif
  </div>
@endif

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header bg-white"><strong>✨ Pesan Utama</strong></div>
      <div class="card-body">
        <div class="mb-0">{!! nl2br(e($khotbah->ringkasan_final ?? $khotbah->ringkasan_awal ?? 'Belum ada ringkasan.')) !!}</div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header bg-white"><strong>🕊️ Firman</strong></div>
      <div class="card-body">
        <div class="mb-0">{!! nl2br(e($khotbah->transkrip_final ?? $khotbah->transkrip_awal ?? 'Belum ada transkrip.')) !!}</div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header bg-white"><strong>Tulis Refleksi</strong></div>
      <div class="card-body">
        <form id="refleksiForm">
          @csrf
          <textarea id="refleksiText" class="form-control mb-2" name="isi_refleksi" rows="3" placeholder="Apa yang kamu rasain setekah membaca firman ini?" required></textarea>
          <button type="submit" class="btn btn-primary" id="submitRefleksi">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            <span class="btn-text">Simpan Refleksi</span>
          </button>
        </form>
      </div>
    </div>

    @php
      $userRefleksis = $khotbah->refleksis()->where('id_user', auth()->id())->latest()->get();
    @endphp
    
    @if($userRefleksis->count() > 0)
    <div class="card mb-3">
      <div class="card-header bg-white"><strong>Refleksi Saya</strong></div>
      <div class="card-body" id="refleksiList">
        @foreach($userRefleksis as $ref)
        <div class="border-bottom pb-2 mb-2" data-refleksi-id="{{ $ref->id_refleksi }}">
          <div class="small text-muted mb-1">{{ $ref->created_at->format('d M Y, H:i') }}</div>
          <div class="mb-1">{{ $ref->isi_refleksi }}</div>
          <button class="btn btn-sm btn-outline-danger delete-refleksi" data-refleksi-id="{{ $ref->id_refleksi }}" data-khotbah-id="{{ $khotbah->id_khotbah }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
              <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
              <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
            </svg>
            Hapus
          </button>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>

  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header bg-white"><strong>Ayat Referensi</strong></div>
      <div class="card-body">
        @php use App\Helpers\KitabHelper; @endphp
        @forelse($khotbah->ayatReferensis as $ar)
          <div class="mb-2">
            <div class="fw-semibold">{{ KitabHelper::getNamaLengkap($ar->kitab) }} {{ $ar->pasal }}:{{ $ar->ayat }}</div>
            <div class="small text-muted">{{ $ar->firman }}</div>
          </div>
        @empty
          <div class="text-muted">Tidak ada ayat referensi.</div>
        @endforelse
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-white"><strong>Topik</strong></div>
      <div class="card-body d-flex flex-wrap gap-2">
        @foreach($khotbah->topiks as $t)
          <span class="badge bg-light text-dark border">{{ $t->nama_topik }}</span>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
.action-btn {
  transition: all 0.2s ease;
}
.action-btn:hover {
  transform: scale(1.1);
}
.toast-container {
  position: fixed;
  top: 70px; /* keep centered toast positioning */
  left: 50%;
  transform: translateX(-50%);
  z-index: 1050;
}
.toast-container .alert {
  padding: .4rem .75rem;
  font-size: .875rem;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const actionButtons = document.querySelectorAll('.action-btn');
  
  actionButtons.forEach(btn => {
    btn.addEventListener('click', async function() {
      const action = this.dataset.action;
      const khotbahId = this.dataset.khotbahId;
      const isActive = this.dataset.active === 'true';
      
      // Disable button during request
      this.disabled = true;
      
      try {
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        
        if (!csrfToken) {
          console.error('CSRF token not found');
          showToast('CSRF token tidak ditemukan', 'danger');
          this.disabled = false;
          return;
        }
        
        console.log('Sending request to:', `/khotbah/${khotbahId}/${action}`);
        
        const response = await fetch(`/khotbah/${khotbahId}/${action}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin'
        });
        
        console.log('Response status:', response.status);
        
        if (!response.ok) {
          const errorText = await response.text();
          console.error('Response error:', errorText);
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Response data:', data);
        
        if (data.success) {
          // Update button state
          const newState = !isActive;
          this.dataset.active = newState ? 'true' : 'false';
          
          // Update icon
          const svg = this.querySelector('svg');
          if (action === 'like') {
            svg.innerHTML = newState 
              ? '<path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>'
              : '<path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>';
            svg.classList.toggle('bi-heart', !newState);
            svg.classList.toggle('bi-heart-fill', newState);
          } else if (action === 'bookmark') {
            svg.innerHTML = newState
              ? '<path d="M2 2v13.5a.5.5 0 0 0 .74.439L8 13.069l5.26 2.87A.5.5 0 0 0 14 15.5V2a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2"/>'
              : '<path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1z"/>';
            svg.classList.toggle('bi-bookmark', !newState);
            svg.classList.toggle('bi-bookmark-fill', newState);
          } else if (action === 'done') {
            svg.innerHTML = newState
              ? '<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>'
              : '<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/>';
            svg.classList.toggle('bi-check-circle', !newState);
            svg.classList.toggle('bi-check-circle-fill', newState);
          }
          
          // Show toast notification
          showToast(data.message || 'Berhasil', 'success');
        } else {
          console.error('Success false:', data);
          showToast(data.message || 'Terjadi kesalahan', 'danger');
        }
      } catch (error) {
        console.error('Catch error:', error);
        showToast('Terjadi kesalahan: ' + error.message, 'danger');
      } finally {
        this.disabled = false;
      }
    });
  });
  
  function showToast(message, type = 'success') {
    // Create toast container if not exists
  let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show`;
  toast.style.minWidth = '220px';
    toast.innerHTML = `
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    container.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => toast.remove(), 150);
    }, 3000);
  }

  // Handle Refleksi Form
  const refleksiForm = document.getElementById('refleksiForm');
  const refleksiText = document.getElementById('refleksiText');
  const submitBtn = document.getElementById('submitRefleksi');
  const spinner = submitBtn.querySelector('.spinner-border');
  const btnText = submitBtn.querySelector('.btn-text');

  if (refleksiForm) {
    refleksiForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      
      const isiRefleksi = refleksiText.value.trim();
      if (!isiRefleksi) {
        showToast('Refleksi tidak boleh kosong', 'warning');
        return;
      }

      // Show loading
      submitBtn.disabled = true;
      spinner.classList.remove('d-none');
      btnText.textContent = 'Menyimpan...';

      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const response = await fetch('{{ route("khotbah.refleksi.store", $khotbah->id_khotbah) }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify({ isi_refleksi: isiRefleksi })
        });

        const data = await response.json();

        if (data.status === 'success') {
          // Custom friendly message after saving refleksi
          showToast('Refleksimu tersimpan 💖 Terus ambil waktu buat ngobrol sama Tuhan lewat setiap firman-Nya ya 🌿', 'success');
          refleksiText.value = ''; // Clear form
          
          // Reload page to show new refleksi in list
          setTimeout(() => location.reload(), 1000);
        } else {
          showToast(data.message || 'Gagal menyimpan refleksi', 'danger');
        }
      } catch (error) {
        console.error('Error:', error);
        showToast('Terjadi kesalahan: ' + error.message, 'danger');
      } finally {
        submitBtn.disabled = false;
        spinner.classList.add('d-none');
        btnText.textContent = 'Simpan Refleksi';
      }
    });
  }

  // Handle Delete Refleksi
  document.addEventListener('click', async function(e) {
    if (e.target.closest('.delete-refleksi')) {
      const btn = e.target.closest('.delete-refleksi');
      const refleksiId = btn.dataset.refleksiId;
      const khotbahId = btn.dataset.khotbahId;
      
      if (!confirm('Yakin ingin menghapus refleksi ini?')) {
        return;
      }

      btn.disabled = true;

      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const response = await fetch(`/khotbah/${khotbahId}/refleksi/${refleksiId}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin'
        });

        const data = await response.json();

        if (data.status === 'success') {
          showToast(data.message, 'success');
          
          // Remove from DOM
          const refleksiItem = document.querySelector(`[data-refleksi-id="${refleksiId}"]`);
          if (refleksiItem) {
            refleksiItem.remove();
          }
          
          // If no more refleksi, hide the card
          const refleksiList = document.getElementById('refleksiList');
          if (refleksiList && refleksiList.children.length === 0) {
            refleksiList.closest('.card').remove();
          }
        } else {
          showToast(data.message || 'Gagal menghapus refleksi', 'danger');
        }
      } catch (error) {
        console.error('Error:', error);
        showToast('Terjadi kesalahan: ' + error.message, 'danger');
      } finally {
        btn.disabled = false;
      }
    }
  });
});
</script>
@endpush
