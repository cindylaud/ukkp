@extends('layouts.jemaat')

@section('title', 'Refleksi Saya')

@section('content')

<!-- ================= HERO ================= -->
<div class="khotbah-hero mb-4">
  <h3 class="fw-bold mb-1">Refleksi Saya</h3>
  <p class="text-muted mb-0">
    Catatan pribadi dari setiap khotbah yang kamu baca
  </p>
</div>

@if($refleksis->count() === 0)

<!-- ================= EMPTY STATE ================= -->
<div class="empty-card text-center">
  <div class="mb-3" style="font-size:3rem;opacity:.6;">📝</div>
  <h5 class="fw-bold mb-2">Belum Ada Refleksi</h5>
  <p class="text-muted mb-4">
    Mulai menulis refleksi dari khotbah yang kamu baca
  </p>
  <a href="{{ route('khotbah.index') }}" class="btn-read" style="max-width:220px;margin:auto;">
    <i class="bi bi-book me-2"></i>
    Lihat Khotbah
  </a>
</div>

@else

<!-- ================= LIST REFLEKSI ================= -->
<div class="row g-3 mb-4">
@foreach($refleksis as $r)
  <div class="col-12">
    <div class="khotbah-card">

      <!-- TAG TANGGAL -->
      <div class="khotbah-topik">
        <span class="topic-pill">
          {{ $r->created_at ? $r->created_at->format('d M Y') : 'Tanggal tidak tersedia' }}
        </span>
      </div>

      <!-- JUDUL KHOTBAH -->
      <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="text-decoration-none">
        <h5 class="khotbah-title">
          {{ $r->khotbah->judul }}
        </h5>
      </a>

      <!-- META -->
      <div class="khotbah-meta">
        <span>
          <i class="bi bi-person"></i>
          {{ $r->khotbah->nama_pengkhotbah }}
        </span>
        <span>
          <i class="bi bi-clock"></i>
          {{ $r->created_at ? $r->created_at->format('H:i') : '-' }}
        </span>
      </div>

      <!-- ISI REFLEKSI -->
      <p class="khotbah-summary">
        {{ $r->isi_refleksi }}
      </p>

      <!-- ACTION -->
      <div class="d-flex align-items-center gap-2 mt-3">
  <a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}"
     class="btn-read-sm flex-grow-1">
    <i class="bi bi-book-half"></i>
    <span>Baca Khotbah</span>
  </a>

  <form action="{{ route('khotbah.refleksi.destroy', [$r->khotbah->id_khotbah, $r->id_refleksi]) }}"
        method="POST"
        onsubmit="return confirm('Hapus refleksi ini?')">
    @csrf
    @method('DELETE')
    <button class="btn-delete-sm" type="submit">
      <i class="bi bi-trash"></i>
    </button>
  </form>
</div>


    </div>
  </div>
@endforeach
</div>

<!-- ================= PAGINATION ================= -->
<div class="d-flex justify-content-center">
  {{ $refleksis->links('vendor.pagination.bootstrap-5') }}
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

/* ===== TAG ===== */
.khotbah-topik{
  display:flex;
  gap:6px;
  margin-bottom:6px;
}
.topic-pill{
  background:rgba(108,92,231,.12);
  color:#6C5CE7;
  font-size:.65rem;
  font-weight:600;
  padding:3px 8px;
  border-radius:999px;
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


/* ===== SMALL READ BUTTON ===== */
.btn-read-sm{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:6px;
  height:36px;
  padding:0 14px;
  border-radius:10px;
  background:linear-gradient(135deg,#4ECDC4,#44A08D);
  color:#fff;
  font-weight:600;
  font-size:.8rem;
  text-decoration:none;
  box-shadow:0 4px 12px rgba(78,205,196,.35);
}

.btn-read-sm i{
  font-size:.9rem;
}

.btn-read-sm:hover{
  opacity:.9;
}

/* ===== SMALL DELETE BUTTON ===== */
.btn-delete-sm{
  width:36px;
  height:36px;
  border-radius:10px;
  border:1px solid #F3D2D2;
  background:#FFF1F1;
  color:#B23B3B;
  display:flex;
  align-items:center;
  justify-content:center;
}

.btn-delete-sm i{
  font-size:.85rem;
}

.btn-delete-sm:hover{
  background:#FEE2E2;
}

/* EMPTY */
.empty-card{
  background:#fff;
  padding:48px 24px;
  border-radius:18px;
}

/* PAGINATION */
.pagination .page-link{
  border-radius:10px;
  font-size:.85rem;
}
</style>
@endpush
