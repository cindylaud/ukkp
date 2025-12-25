@extends('layouts.jemaat')

@section('title', 'Bookmark Khotbah')

@section('content')

<!-- ================= HERO ================= -->
<div class="khotbah-hero mb-4">
  <h3 class="fw-bold mb-1">Bookmark Khotbah</h3>
  <p class="text-muted mb-0">
    Khotbah yang kamu simpan untuk dibaca nanti
  </p>
</div>

@if($bookmarks->count() === 0)

<!-- ================= EMPTY STATE ================= -->
<div class="empty-card text-center">
  <div class="mb-3" style="font-size:3rem;opacity:.6;">🔖</div>
  <h5 class="fw-bold mb-2">Belum Ada Bookmark</h5>
  <p class="text-muted mb-4">
    Simpan khotbah yang kamu suka untuk akses cepat
  </p>
  <a href="{{ route('khotbah.index') }}" class="btn-read" style="max-width:220px;margin:auto;">
    <i class="bi bi-book me-2"></i>
    Lihat Khotbah
  </a>
</div>

@else

<!-- ================= LIST BOOKMARKS ================= -->
<div class="row g-3 mb-4">
@foreach($bookmarks as $b)
  <div class="col-12">
    <div class="khotbah-card">

      <!-- JUDUL KHOTBAH -->
      <a href="{{ route('khotbah.show', $b->khotbah->id_khotbah) }}" class="text-decoration-none">
        <h5 class="khotbah-title">
          {{ $b->khotbah->judul }}
        </h5>
      </a>

      <!-- META -->
      <div class="khotbah-meta">
        <span>
          <i class="bi bi-person"></i>
          {{ $b->khotbah->nama_pengkhotbah }}
        </span>
        <span>
          <i class="bi bi-calendar3"></i>
          {{ optional($b->khotbah->tanggal_khotbah)->format('d M Y') }}
        </span>
      </div>

      <!-- RINGKASAN (singkat) -->
      <p class="khotbah-summary">
        {{ \Illuminate\Support\Str::limit($b->khotbah->ringkasan_final ?? $b->khotbah->ringkasan_awal ?? 'Belum ada ringkasan.', 180) }}
      </p>

      <!-- ACTION -->
      <div class="d-flex justify-content-between align-items-center mt-3 gap-2">
        <a href="{{ route('khotbah.show', $b->khotbah->id_khotbah) }}"
           class="btn-read flex-fill">
          <i class="bi bi-book-half me-2"></i>
          Baca Khotbah
        </a>
      </div>

    </div>
  </div>
@endforeach
</div>

<!-- ================= PAGINATION ================= -->
<div class="d-flex justify-content-center">
  {{ $bookmarks->links('vendor.pagination.bootstrap-5') }}
</div>

@endif
@endsection

@push('styles')
<style>
/* ===== HERO ===== */
.khotbah-hero{
  padding:16px 18px;
  border-radius:18px;
  background:linear-gradient(135deg,#FFF8DB,#FFF);
  border:1px solid rgba(255,217,61,.35);
}

/* ===== CARD ===== */
.khotbah-card{
  background:#fff;
  border-radius:18px;
  padding:18px;
  box-shadow:0 10px 26px rgba(0,0,0,.08);
  transition:.2s;
}
.khotbah-card:hover{
  transform:translateY(-4px);
  box-shadow:0 16px 36px rgba(0,0,0,.12);
}

/* ===== TITLE ===== */
.khotbah-title{
  font-weight:800;
  font-size:1.05rem;
  line-height:1.4;
  color:#2D3436;
  display:-webkit-box;
  -webkit-line-clamp:2;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

/* ===== META ===== */
.khotbah-meta{
  display:flex;
  gap:14px;
  font-size:.8rem;
  color:#6B7280;
  margin:6px 0 10px;
}

/* ===== CONTENT ===== */
.khotbah-summary{
  font-size:.85rem;
  color:#6B7280;
  line-height:1.6;
  white-space:pre-wrap;
}

/* ===== BUTTON ===== */
.btn-read{
  display:flex;
  align-items:center;
  justify-content:center;
  height:46px;
  border-radius:12px;
  background:linear-gradient(135deg,#4ECDC4,#44A08D);
  color:#fff;
  font-weight:700;
  text-decoration:none;
}
</style>
@endpush
