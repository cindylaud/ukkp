@extends('layouts.jemaat')

@section('title', 'Refleksi Saya')

@section('content')
<!-- Page Header -->
<div class="mb-4 d-flex align-items-center gap-3">
  <div style="width:56px;height:56px;border-radius:16px;background:#F5C542;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(245,197,66,0.35);">
    <span style="font-size:1.75rem;">✍️</span>
  </div>
  <div>
    <h2 class="fw-bold mb-1" style="color:#2D2D2D;">Refleksi Saya</h2>
    <p class="text-muted mb-0">Catatan pribadi dari setiap khotbah yang kamu dengar</p>
  </div>
</div>

@if($refleksis->count() === 0)
  <div class="card border-0" style="border-radius:16px;">
    <div class="card-body text-center py-5">
      <div class="mb-3" style="font-size:3rem; opacity:0.6;">📝</div>
      <h5 class="fw-bold mb-2" style="color:#2D2D2D;">Belum Ada Refleksi</h5>
      <p class="text-muted mb-4">Mulai menulis refleksi dari khotbah yang kamu baca</p>
      <a href="{{ route('khotbah.index') }}" class="btn btn-ukkp" style="border-radius:10px;">
        <i class="bi bi-book me-1"></i>
        Lihat Khotbah
      </a>
    </div>
  </div>
@else
  <div class="row g-4 mb-4">
    @foreach($refleksis as $r)
      <div class="col-12">
        <div class="card border-0 hover-card" style="border-radius:14px; overflow:hidden;">
          <div class="card-body p-3">
            <div class="d-flex align-items-start gap-3">
              <div style="width:48px;height:48px;border-radius:12px;background:#FDF4D7;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-journal-text" style="font-size:1.25rem;color:#8F6B00;"></i>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                      <span class="badge" style="background:#FFF5D6;color:#8F6B00;">{{ $r->created_at->format('d M Y') }}</span>
                      <span class="badge bg-light text-muted">{{ $r->created_at->format('H:i') }}</span>
                    </div>
                    <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="text-decoration-none">
                      <h5 class="fw-bold mb-1" style="color:#2D2D2D;">{{ $r->khotbah->judul }}</h5>
                    </a>
                    <div class="d-flex align-items-center gap-2 text-muted small">
                      <i class="bi bi-person-circle"></i>
                      <span>{{ $r->khotbah->nama_pengkhotbah }}</span>
                    </div>
                  </div>
                  <form action="{{ route('khotbah.refleksi.destroy', [$r->khotbah->id_khotbah, $r->id_refleksi]) }}" method="POST" onsubmit="return confirm('Hapus refleksi ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm" style="border-radius:10px;background:#FFF1F1;color:#B23B3B;border:1px solid #F3D2D2;">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>

                <div class="p-3" style="background:#FFFFFF;border:1px solid #F0EDE6;border-radius:12px;line-height:1.7;white-space:pre-wrap;color:#2D2D2D;">
                  {{ $r->isi_refleksi }}
                </div>

                <div class="mt-3">
                  <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="btn btn-sm btn-ukkp" style="border-radius:10px;">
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
    .hover-card:hover { box-shadow: 0 10px 22px rgba(0,0,0,0.08) !important; transform: translateY(-2px); }
</style>
@endpush
