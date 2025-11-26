@extends('layouts.jemaat')

@section('title', $khotbah->judul)

@section('content')
@php
  $isLiked = auth()->user()->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
  $isBookmarked = auth()->user()->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
  $doneRecord = auth()->user()->doneKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->latest('selesai')->first();
  $isDone = (bool) $doneRecord;
@endphp

<!-- Header Section - Elegant & Modern -->
<div class="card border-0 mb-4" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
  <!-- Gradient Header -->
  <div class="position-relative" style="background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 50%, #4ECDC4 100%); padding: 2rem;">
    <!-- Decorative elements -->
    <div class="position-absolute" style="top: -30px; right: -30px; width: 120px; height: 120px; border-radius: 50%; background: rgba(255, 255, 255, 0.1);"></div>
    <div class="position-absolute" style="bottom: -20px; left: -20px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 255, 255, 0.1);"></div>
    
    <div class="position-relative">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="flex-grow-1 me-3">
          <h1 class="h3 mb-2 text-white fw-bold" style="text-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);">{{ $khotbah->judul }}</h1>
          <div class="d-flex flex-wrap gap-3 align-items-center text-white" style="text-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);">
            <div class="d-flex align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; border-radius: 8px; background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px);">
                <i class="bi bi-person" style="font-size: 0.875rem;"></i>
              </div>
              <span class="fw-medium">{{ $khotbah->nama_pengkhotbah }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; border-radius: 8px; background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px);">
                <i class="bi bi-calendar3" style="font-size: 0.875rem;"></i>
              </div>
              <span>{{ optional($khotbah->tanggal_khotbah)->format('d M Y') }}</span>
            </div>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="d-flex gap-2 flex-shrink-0">
          <button type="button" class="btn btn-light action-btn shadow" data-action="like" data-khotbah-id="{{ $khotbah->id_khotbah }}" data-active="{{ $isLiked ? 'true' : 'false' }}" title="Suka" style="border-radius: 12px; width: 44px; height: 44px; padding: 0; display: flex; align-items: center; justify-content: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-heart{{ $isLiked ? '-fill' : '' }}" style="color: #FF6B9D;" viewBox="0 0 16 16">
              @if($isLiked)
              <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
              @else
              <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>
              @endif
            </svg>
          </button>

          <button type="button" class="btn btn-light action-btn shadow" data-action="bookmark" data-khotbah-id="{{ $khotbah->id_khotbah }}" data-active="{{ $isBookmarked ? 'true' : 'false' }}" title="Simpan" style="border-radius: 12px; width: 44px; height: 44px; padding: 0; display: flex; align-items: center; justify-content: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }}" style="color: #4ECDC4;" viewBox="0 0 16 16">
              @if($isBookmarked)
              <path d="M2 2v13.5a.5.5 0 0 0 .74.439L8 13.069l5.26 2.87A.5.5 0 0 0 14 15.5V2a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2"/>
              @else
              <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1z"/>
              @endif
            </svg>
          </button>

          <button type="button" class="btn btn-light action-btn shadow" data-action="done" data-khotbah-id="{{ $khotbah->id_khotbah }}" data-active="{{ $isDone ? 'true' : 'false' }}" title="Tandai Selesai" style="border-radius: 12px; width: 44px; height: 44px; padding: 0; display: flex; align-items: center; justify-content: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-check{{ $isDone ? '-circle-fill' : '-circle' }}" style="color: #4CAF50;" viewBox="0 0 16 16">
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
      
      <!-- Topik Badges -->
      @if($khotbah->topiks->count() > 0)
      <div class="d-flex gap-2 flex-wrap">
        @foreach($khotbah->topiks->take(5) as $t)
          <span class="badge" style="background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px); color: #fff; border-radius: 12px; padding: 0.4rem 0.9rem; font-weight: 500; border: 1px solid rgba(255, 255, 255, 0.4);">
            {{ $t->nama_topik }}
          </span>
        @endforeach
        @if($khotbah->topiks->count() > 5)
          <span class="badge" style="background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px); color: #fff; border-radius: 12px; padding: 0.4rem 0.9rem; font-weight: 500; border: 1px solid rgba(255, 255, 255, 0.4);">
            +{{ $khotbah->topiks->count() - 5 }}
          </span>
        @endif
      </div>
      @endif
    </div>
  </div>
</div>

@php
  $estimasiMenit = $khotbah->estimasi;
  $durasiMenit = $doneRecord?->durasi;
  $durasiLebihPendek = $doneRecord && $estimasiMenit && $durasiMenit && $durasiMenit < $estimasiMenit;
@endphp

@if($estimasiMenit)
  <div class="card border-0 mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); background: linear-gradient(135deg, rgba(78, 205, 196, 0.1), rgba(68, 160, 141, 0.05));">
    <div class="card-body p-4">
      <div class="d-flex align-items-start gap-3">
        <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px; border-radius: 14px; background: linear-gradient(135deg, #4ECDC4, #44A08D); box-shadow: 0 4px 12px rgba(78, 205, 196, 0.3);">
          <i class="bi bi-clock-history" style="font-size: 1.75rem; color: #fff;"></i>
        </div>
        <div class="flex-grow-1">
          <div class="d-flex align-items-center gap-2 mb-2">
            <h6 class="mb-0 fw-bold" style="color: #2D3436;">⏱️ Estimasi Waktu Membaca</h6>
            <span class="badge" style="background: linear-gradient(135deg, #4ECDC4, #44A08D); color: white; border-radius: 12px; padding: 0.35rem 0.75rem; font-weight: 600;">{{ $estimasiMenit }} menit</span>
          </div>
          
          @if($doneRecord && $durasiMenit)
            <div class="mt-3 p-3" style="background: linear-gradient(135deg, rgba(76, 175, 80, 0.15), rgba(76, 175, 80, 0.05)); border-radius: 12px; border-left: 4px solid #4CAF50;">
              <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-check-circle-fill" style="color: #4CAF50;"></i>
                <strong style="color: #2D3436;">Durasi kamu:</strong>
                <span class="badge" style="background: #4CAF50; color: white; border-radius: 8px; padding: 0.3rem 0.7rem;">{{ $durasiMenit }} menit</span>
              </div>
              @if($durasiLebihPendek)
                <div class="small" style="color: #5D6D7E;">
                  <i class="bi bi-lightbulb-fill me-1" style="color: #FFD93D;"></i>
                  Kamu membaca <strong>{{ $estimasiMenit - $durasiMenit }} menit lebih cepat</strong> dari estimasi. Luangkan waktu untuk merenungkan lagi bila perlu 💡
                </div>
              @endif
            </div>
          @elseif($doneRecord && !$durasiMenit)
            <div class="mt-3 p-3" style="background: rgba(255, 217, 61, 0.1); border-radius: 12px; border-left: 4px solid #FFD93D;">
              <div class="d-flex align-items-center gap-2 small">
                <i class="bi bi-info-circle-fill" style="color: #F39C12;"></i>
                <span style="color: #2D3436;">Waktu bacamu belum terekam. Klik <strong>'Tandai Selesai'</strong> untuk mencatat durasi.</span>
              </div>
            </div>
          @else
            <div class="mt-3 p-3" style="background: rgba(108, 92, 231, 0.1); border-radius: 12px; border-left: 4px solid #6C5CE7;">
              <div class="d-flex align-items-center gap-2 small">
                <i class="bi bi-play-circle-fill" style="color: #6C5CE7;"></i>
                <span style="color: #2D3436;">Mulai membaca dan tandai selesai agar durasi kamu tercatat.</span>
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endif

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-4">
  <div class="col-lg-8">
    <!-- Pesan Utama -->
    <div class="card border-0 mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
      <div class="card-header border-0" style="background: linear-gradient(135deg, rgba(255, 217, 61, 0.15), rgba(255, 217, 61, 0.05)); padding: 1.25rem 1.5rem;">
        <div class="d-flex align-items-center gap-2">
          <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg, #FFD93D, #F39C12);">
            <span style="font-size: 1rem;">✨</span>
          </div>
          <h5 class="mb-0 fw-bold" style="color: #2D3436;">Pesan Utama</h5>
        </div>
      </div>
      <div class="card-body p-4">
        <div class="content-text" style="color: #2D3436; line-height: 1.8; font-size: 1.05rem;">{!! nl2br(e($khotbah->ringkasan_final ?? $khotbah->ringkasan_awal ?? 'Belum ada ringkasan.')) !!}</div>
      </div>
    </div>

    <!-- Firman Tuhan -->
    <div class="card border-0 mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
      <div class="card-header border-0" style="background: linear-gradient(135deg, rgba(78, 205, 196, 0.15), rgba(78, 205, 196, 0.05)); padding: 1.25rem 1.5rem;">
        <div class="d-flex align-items-center gap-2">
          <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg, #4ECDC4, #44A08D);">
            <span style="font-size: 1rem;">🕊️</span>
          </div>
          <h5 class="mb-0 fw-bold" style="color: #2D3436;">Firman Tuhan</h5>
        </div>
      </div>
      <div class="card-body p-4">
        <div class="content-text" style="color: #2D3436; line-height: 1.8; font-size: 1.05rem;">{!! nl2br(e($khotbah->transkrip_final ?? $khotbah->transkrip_awal ?? 'Belum ada transkrip.')) !!}</div>
      </div>
    </div>

    <div class="card border-0 mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
      <div class="card-header border-0" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.15), rgba(255, 107, 157, 0.05)); padding: 1.25rem 1.5rem;">
        <div class="d-flex align-items-center gap-2">
          <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg, #FF6B9D, #E74C3C);">
            <i class="bi bi-pen" style="font-size: 0.875rem; color: #fff;"></i>
          </div>
          <h5 class="mb-0 fw-bold" style="color: #2D3436;">Tulis Refleksi</h5>
        </div>
      </div>
      <div class="card-body p-4">
        <form id="refleksiForm">
          @csrf
          <textarea id="refleksiText" class="form-control mb-3" name="isi_refleksi" rows="4" placeholder="Apa yang kamu rasakan setelah membaca firman ini? Bagaimana ini akan mengubah hidupmu?" required style="border-radius: 12px; border: 2px solid rgba(255, 107, 157, 0.2); font-size: 1rem; line-height: 1.6;"></textarea>
          <button type="submit" class="btn btn-ukkp-secondary" id="submitRefleksi" style="border-radius: 12px; padding: 0.6rem 1.5rem; font-weight: 600;">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            <i class="bi bi-check-circle me-1"></i>
            <span class="btn-text">Simpan Refleksi</span>
          </button>
        </form>
      </div>
    </div>

    @php
      $userRefleksis = $khotbah->refleksis()->where('id_user', auth()->id())->latest()->get();
    @endphp
    
    @if($userRefleksis->count() > 0)
    <div class="card border-0 mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
      <div class="card-header border-0" style="background: linear-gradient(135deg, rgba(108, 92, 231, 0.15), rgba(108, 92, 231, 0.05)); padding: 1.25rem 1.5rem;">
        <div class="d-flex align-items-center gap-2">
          <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg, #6C5CE7, #5F3DC4);">
            <i class="bi bi-journal-text" style="font-size: 0.875rem; color: #fff;"></i>
          </div>
          <h5 class="mb-0 fw-bold" style="color: #2D3436;">Refleksi Saya</h5>
          <span class="badge ms-auto" style="background: rgba(108, 92, 231, 0.2); color: #6C5CE7; border-radius: 8px; padding: 0.3rem 0.7rem;">{{ $userRefleksis->count() }}</span>
        </div>
      </div>
      <div class="card-body p-4" id="refleksiList">
        @foreach($userRefleksis as $ref)
        <div class="mb-3 p-3" data-refleksi-id="{{ $ref->id_refleksi }}" style="background: linear-gradient(135deg, rgba(108, 92, 231, 0.08), rgba(108, 92, 231, 0.03)); border-radius: 12px; border-left: 4px solid #6C5CE7;">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-clock" style="color: #6C5CE7; font-size: 0.875rem;"></i>
              <span class="small fw-medium" style="color: #6C5CE7;">{{ $ref->created_at->format('d M Y, H:i') }}</span>
            </div>
            <button class="btn btn-sm delete-refleksi" data-refleksi-id="{{ $ref->id_refleksi }}" data-khotbah-id="{{ $khotbah->id_khotbah }}" style="background: rgba(231, 76, 60, 0.1); color: #E74C3C; border: none; border-radius: 8px; padding: 0.25rem 0.75rem;">
              <i class="bi bi-trash" style="font-size: 0.875rem;"></i>
              Hapus
            </button>
          </div>
          <div style="color: #2D3436; line-height: 1.6;">{{ $ref->isi_refleksi }}</div>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>

  <div class="col-lg-4">
    <div class="card border-0 mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); position: sticky; top: 20px;">
      <div class="card-header border-0" style="background: linear-gradient(135deg, rgba(255, 217, 61, 0.15), rgba(255, 217, 61, 0.05)); padding: 1.25rem 1.5rem;">
        <div class="d-flex align-items-center gap-2">
          <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg, #FFD93D, #F39C12);">
            <i class="bi bi-book" style="font-size: 0.875rem; color: #fff;"></i>
          </div>
          <h5 class="mb-0 fw-bold" style="color: #2D3436;">Ayat Referensi</h5>
        </div>
      </div>
      <div class="card-body p-4">
        @php use App\Helpers\KitabHelper; @endphp
        @forelse($khotbah->ayatReferensis as $ar)
          <div class="mb-3 p-3" style="background: linear-gradient(135deg, rgba(255, 217, 61, 0.08), rgba(255, 217, 61, 0.03)); border-radius: 12px; border-left: 4px solid #FFD93D;">
            <div class="fw-bold mb-2" style="color: #F39C12; font-size: 0.95rem;">
              <i class="bi bi-bookmark-fill me-1" style="font-size: 0.875rem;"></i>
              {{ KitabHelper::getNamaLengkap($ar->kitab) }} {{ $ar->pasal }}:{{ $ar->ayat }}
            </div>
            <div class="small" style="color: #5D6D7E; line-height: 1.6;">"{{ $ar->firman }}"</div>
          </div>
        @empty
          <div class="text-center py-3">
            <i class="bi bi-book" style="font-size: 2rem; color: #DFE6E9;"></i>
            <p class="text-muted small mb-0 mt-2">Tidak ada ayat referensi.</p>
          </div>
        @endforelse
      </div>

      @if($khotbah->topiks->count() > 0)
      <div class="border-top" style="background: #F8F9FA; padding: 1.25rem 1.5rem;">
        <div class="d-flex align-items-center gap-2 mb-3">
          <i class="bi bi-tags-fill" style="color: #4ECDC4;"></i>
          <h6 class="mb-0 fw-bold" style="color: #2D3436;">Topik</h6>
        </div>
        <div class="d-flex flex-wrap gap-2">
          @foreach($khotbah->topiks as $t)
            <span class="badge" style="background: linear-gradient(135deg, rgba(78, 205, 196, 0.2), rgba(78, 205, 196, 0.1)); color: #2D3436; border: 1px solid rgba(78, 205, 196, 0.3); border-radius: 12px; padding: 0.4rem 0.9rem; font-weight: 500;">
              {{ $t->nama_topik }}
            </span>
          @endforeach
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
.action-btn {
  transition: all 0.3s ease;
}
.action-btn:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15) !important;
}
.action-btn:active {
  transform: translateY(-2px) scale(0.95);
}
.content-text {
  text-align: justify;
}
.form-control:focus {
  border-color: #FF6B9D;
  box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
}
/* Animation for button clicks */
@keyframes pulse {
  0% { transform: translateY(-4px) scale(1); }
  50% { transform: translateY(-4px) scale(1.05); }
  100% { transform: translateY(-4px) scale(1); }
}
.action-btn.clicked {
  animation: pulse 0.3s ease;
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
      
      // Add clicked animation
      this.classList.add('clicked');
      setTimeout(() => this.classList.remove('clicked'), 300);
      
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
          
          // Show elegant toast notification based on action
          let toastMessage = data.message || 'Berhasil';
          let toastType = 'success';
          
          // Customize message and type based on action and state
          if (action === 'like') {
            if (newState) {
              toastMessage = '❤️ Khotbah ini ditambahkan ke favorit!';
              toastType = 'success';
            } else {
              toastMessage = '💔 Khotbah dihapus dari favorit';
              toastType = 'info';
            }
          } else if (action === 'bookmark') {
            if (newState) {
              toastMessage = '🔖 Khotbah berhasil disimpan!';
              toastType = 'success';
            } else {
              toastMessage = '📑 Bookmark dihapus';
              toastType = 'info';
            }
          } else if (action === 'done') {
            if (newState) {
              toastMessage = '✅ Ditandai selesai! Lanjutkan perjalanan imanmu';
              toastType = 'success';
            } else {
              toastMessage = 'Tanda selesai dihapus';
              toastType = 'info';
            }
          }
          
          // Use global showToast function from layout
          if (typeof window.showToast === 'function') {
            window.showToast(toastMessage, toastType);
          }
        } else {
          console.error('Success false:', data);
          if (typeof window.showToast === 'function') {
            window.showToast(data.message || 'Terjadi kesalahan', 'error');
          }
        }
      } catch (error) {
        console.error('Catch error:', error);
        if (typeof window.showToast === 'function') {
          window.showToast('Terjadi kesalahan: ' + error.message, 'error');
        }
      } finally {
        this.disabled = false;
      }
    });
  });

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
        if (typeof window.showToast === 'function') {
          window.showToast('⚠️ Refleksi tidak boleh kosong', 'warning');
        }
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
          if (typeof window.showToast === 'function') {
            window.showToast('✍️ Refleksimu berhasil tersimpan! Terus renungkan Firman-Nya', 'success');
          }
          refleksiText.value = ''; // Clear form
          
          // Reload page to show new refleksi in list
          setTimeout(() => location.reload(), 1500);
        } else {
          if (typeof window.showToast === 'function') {
            window.showToast(data.message || 'Gagal menyimpan refleksi', 'error');
          }
        }
      } catch (error) {
        console.error('Error:', error);
        if (typeof window.showToast === 'function') {
          window.showToast('Terjadi kesalahan: ' + error.message, 'error');
        }
      } finally {
        submitBtn.disabled = false;
        spinner.classList.add('d-none');
        btnText.textContent = 'Simpan Refleksi';
      }
    });
  }

  // Handle Delete Refleksi with custom confirmation
  document.addEventListener('click', async function(e) {
    if (e.target.closest('.delete-refleksi')) {
      const btn = e.target.closest('.delete-refleksi');
      const refleksiId = btn.dataset.refleksiId;
      const khotbahId = btn.dataset.khotbahId;
      
      // Show custom confirmation toast
      if (!confirm('🗑️ Yakin ingin menghapus refleksi ini? Tindakan ini tidak bisa dibatalkan.')) {
        return;
      }

      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menghapus...';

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
          if (typeof window.showToast === 'function') {
            window.showToast('🗑️ Refleksi berhasil dihapus', 'info');
          }
          
          // Remove from DOM with animation
          const refleksiItem = document.querySelector(`[data-refleksi-id="${refleksiId}"]`);
          if (refleksiItem) {
            refleksiItem.style.transition = 'opacity 0.3s, transform 0.3s';
            refleksiItem.style.opacity = '0';
            refleksiItem.style.transform = 'translateX(20px)';
            setTimeout(() => refleksiItem.remove(), 300);
          }
          
          // If no more refleksi, hide the card
          setTimeout(() => {
            const refleksiList = document.getElementById('refleksiList');
            if (refleksiList && refleksiList.children.length === 0) {
              refleksiList.closest('.card').remove();
            }
          }, 400);
        } else {
          if (typeof window.showToast === 'function') {
            window.showToast(data.message || 'Gagal menghapus refleksi', 'error');
          }
        }
      } catch (error) {
        console.error('Error:', error);
        if (typeof window.showToast === 'function') {
          window.showToast('Terjadi kesalahan: ' + error.message, 'error');
        }
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-trash" style="font-size: 0.875rem;"></i> Hapus';
      }
    }
  });
});
</script>
@endpush
