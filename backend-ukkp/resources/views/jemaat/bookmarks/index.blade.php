@extends('layouts.jemaat')

@section('title', 'Bookmark Khotbah')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <div class="icon-box" style="width: 64px; height: 64px; border-radius: 20px; background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(78, 205, 196, 0.3);">
            <span style="font-size: 2rem;">🔖</span>
        </div>
        <div>
            <h2 class="fw-bold mb-1" style="background: linear-gradient(135deg, #2D3436 0%, #636e72 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Khotbah Tersimpan</h2>
            <p class="text-muted mb-0">Kumpulan khotbah yang telah kamu simpan</p>
        </div>
    </div>
</div>

@if($bookmarks->count() === 0)
  <div class="card border-0" style="background: linear-gradient(135deg, #FFF9E6 0%, #FFE8F0 100%); border-radius: 20px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
    <div class="card-body text-center py-5">
      <div class="mb-3" style="font-size: 4rem; opacity: 0.5;">📑</div>
      <h5 class="fw-bold mb-2">Belum Ada Bookmark</h5>
      <p class="text-muted mb-4">Mulai simpan khotbah favoritmu untuk dibaca nanti</p>
      <a href="{{ route('khotbah.index') }}" class="btn btn-ukkp" style="border-radius: 12px;">
        <i class="bi bi-search me-1"></i>
        Jelajahi Khotbah
      </a>
    </div>
  </div>
@else
  <div class="row g-4 mb-4">
    @foreach($bookmarks as $b)
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 h-100 hover-card" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); transition: all 0.3s;">
          <!-- Card with gradient border effect -->
          <div class="position-relative h-100">
            <div class="position-absolute top-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #FFD93D 0%, #FF6B9D 50%, #4ECDC4 100%);"></div>
            
            <div class="card-body d-flex flex-column p-4">
              <!-- Bookmark Icon -->
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, rgba(78, 205, 196, 0.2), rgba(68, 160, 141, 0.2));">
                  <i class="bi bi-bookmark-fill" style="font-size: 1.25rem; color: #4ECDC4;"></i>
                </div>
                <span class="badge" style="background: rgba(255, 217, 61, 0.2); color: #2D3436; border-radius: 12px; padding: 0.35rem 0.75rem;">
                  <i class="bi bi-clock" style="font-size: 0.75rem;"></i>
                  {{ $b->created_at->diffForHumans() }}
                </span>
              </div>

              <!-- Title -->
              <a href="{{ route('khotbah.show', $b->khotbah->id_khotbah) }}" class="text-decoration-none">
                <h5 class="fw-bold mb-3" style="color: #2D3436; line-height: 1.4;">{{ $b->khotbah->judul }}</h5>
              </a>

              <!-- Info -->
              <div class="mb-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; border-radius: 8px; background: rgba(255, 107, 157, 0.1);">
                    <i class="bi bi-person" style="font-size: 0.875rem; color: #FF6B9D;"></i>
                  </div>
                  <span class="small fw-medium" style="color: #2D3436;">{{ $b->khotbah->nama_pengkhotbah }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <div class="d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; border-radius: 8px; background: rgba(78, 205, 196, 0.1);">
                    <i class="bi bi-calendar3" style="font-size: 0.875rem; color: #4ECDC4;"></i>
                  </div>
                  <span class="small text-muted">{{ optional($b->khotbah->tanggal_khotbah)->format('d M Y') }}</span>
                </div>
              </div>

              <!-- Button -->
              <div class="mt-auto pt-3 border-top">
                <a href="{{ route('khotbah.show', $b->khotbah->id_khotbah) }}" class="btn btn-sm btn-ukkp w-100" style="border-radius: 12px; font-weight: 600;">
                  <i class="bi bi-book-half me-1"></i>
                  Baca Khotbah
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  
  <div class="d-flex justify-content-center">
    {{ $bookmarks->links() }}
  </div>
@endif
@endsection

@push('styles')
<style>
    .hover-card:hover {
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12) !important;
        transform: translateY(-8px);
    }
</style>
@endpush
