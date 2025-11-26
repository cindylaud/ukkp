@extends('layouts.jemaat')

@section('title', 'Refleksi Saya')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <div class="icon-box" style="width: 64px; height: 64px; border-radius: 20px; background: linear-gradient(135deg, #FF6B9D 0%, #E74C3C 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(255, 107, 157, 0.3);">
            <span style="font-size: 2rem;">✍️</span>
        </div>
        <div>
            <h2 class="fw-bold mb-1" style="background: linear-gradient(135deg, #2D3436 0%, #636e72 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Refleksi Saya</h2>
            <p class="text-muted mb-0">Catatan pribadi dari setiap khotbah yang kamu dengar</p>
        </div>
    </div>
</div>

@if($refleksis->count() === 0)
  <div class="card border-0" style="background: linear-gradient(135deg, #FFE8F0 0%, #E0F7F6 100%); border-radius: 20px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
    <div class="card-body text-center py-5">
      <div class="mb-3" style="font-size: 4rem; opacity: 0.5;">📝</div>
      <h5 class="fw-bold mb-2">Belum Ada Refleksi</h5>
      <p class="text-muted mb-4">Mulai menulis refleksi dari khotbah yang kamu baca</p>
      <a href="{{ route('khotbah.index') }}" class="btn btn-ukkp" style="border-radius: 12px;">
        <i class="bi bi-book me-1"></i>
        Lihat Khotbah
      </a>
    </div>
  </div>
@else
  <div class="row g-4 mb-4">
    @foreach($refleksis as $r)
      <div class="col-12">
        <div class="card border-0 hover-card" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); transition: all 0.3s;">
          <!-- Gradient top border -->
          <div class="position-absolute top-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #FF6B9D 0%, #FFD93D 50%, #4ECDC4 100%);"></div>
          
          <div class="card-body p-4">
            <div class="row">
              <!-- Left side - Icon & Metadata -->
              <div class="col-auto">
                <div class="d-flex flex-column align-items-center gap-3">
                  <div class="d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, rgba(255, 107, 157, 0.2), rgba(231, 76, 60, 0.2));">
                    <i class="bi bi-journal-text" style="font-size: 1.5rem; color: #FF6B9D;"></i>
                  </div>
                  <div class="text-center">
                    <div class="badge" style="background: rgba(78, 205, 196, 0.2); color: #2D3436; border-radius: 12px; padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                      <i class="bi bi-calendar3"></i><br>
                      {{ $r->created_at->format('d M Y') }}
                    </div>
                  </div>
                </div>
              </div>

              <!-- Right side - Content -->
              <div class="col">
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <div class="flex-grow-1">
                    <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="text-decoration-none">
                      <h5 class="fw-bold mb-2" style="color: #2D3436;">{{ $r->khotbah->judul }}</h5>
                    </a>
                    <div class="d-flex align-items-center gap-2 text-muted small">
                      <i class="bi bi-person-circle"></i>
                      <span>{{ $r->khotbah->nama_pengkhotbah }}</span>
                      <span>•</span>
                      <i class="bi bi-clock"></i>
                      <span>{{ $r->created_at->format('H:i') }}</span>
                    </div>
                  </div>
                  <form action="{{ route('khotbah.refleksi.destroy', [$r->khotbah->id_khotbah, $r->id_refleksi]) }}" method="POST" onsubmit="return confirm('Hapus refleksi ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm" style="border-radius: 12px; background: rgba(231, 76, 60, 0.1); color: #E74C3C; border: 1px solid rgba(231, 76, 60, 0.2);">
                      <i class="bi bi-trash"></i>
                      Hapus
                    </button>
                  </form>
                </div>

                <!-- Refleksi Content -->
                <div class="p-3" style="background: linear-gradient(135deg, #FFF9E6 0%, #FFE8F0 100%); border-radius: 16px; border-left: 4px solid #FF6B9D;">
                  <div style="color: #2D3436; line-height: 1.8; white-space: pre-wrap;">{{ $r->isi_refleksi }}</div>
                </div>

                <!-- Actions -->
                <div class="mt-3">
                  <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="btn btn-sm btn-ukkp" style="border-radius: 12px;">
                    <i class="bi bi-book-half me-1"></i>
                    Baca Khotbah
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  
  <div class="d-flex justify-content-center">
    {{ $refleksis->links() }}
  </div>
@endif
@endsection

@push('styles')
<style>
    .hover-card:hover {
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12) !important;
        transform: translateY(-4px);
    }
</style>
@endpush
