@extends('layouts.jemaat')
@section('title', $kesaksian->judul)

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
{{-- BACK BUTTON --}}
<div class="mb-3">
  <a href="{{ route('kesaksian.index') }}"
     class="btn btn-light back-btn">
    <i class="bi bi-arrow-left me-1"></i>
    Kembali
  </a>
</div>

    {{-- ================== CARD UTAMA ================== --}}
    <div class="faith-card mb-4">
      <div class="card-body p-4 p-lg-5">

        {{-- TAG & TANGGAL --}}
        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
          <span class="badge badge-faith">
            {{ $kesaksian->kategoriKesaksian->nama_kategori ?? 'Umum' }}
          </span>
          <span class="badge bg-light text-muted">
            {{ $kesaksian->created_at?->format('d M Y') }}
          </span>
        </div>

        {{-- JUDUL --}}
        <h2 class="fw-bold mb-2 text-dark" style="line-height:1.45">
          {{ $kesaksian->judul }}
        </h2>

        {{-- PENULIS --}}
        <p class="text-muted small mb-4">
          Oleh <strong>{{ $kesaksian->display_nama }}</strong>
        </p>

        {{-- ================== ISI ================== --}}
        <div class="content-text">

          @if($kesaksian->tipe_penulisan === 'panduan' && $kesaksian->panduan)

            <section class="faith-section">
              <h6 class="section-title">Kondisi Sebelum</h6>
              <p>{{ $kesaksian->panduan->kondisi_sebelum }}</p>
            </section>

            <section class="faith-section">
              <h6 class="section-title">Perjumpaan dengan Tuhan</h6>
              <p>{{ $kesaksian->panduan->perjumpaan }}</p>
            </section>

            <section class="faith-section">
              <h6 class="section-title">Kehidupan Sesudah</h6>
              <p>{{ $kesaksian->panduan->kehidupan_sesudah }}</p>
            </section>

          @else
            <p style="white-space:pre-line">
              {{ $kesaksian->panduan->kehidupan_sesudah ?? $kesaksian->isi_kesaksian }}
            </p>
          @endif

        </div>

        {{-- ================== ACTION BAR ================== --}}
        <div class="action-bar mt-5">

          @auth
          <button id="btnLike" class="btn btn-light action-btn">
            <i class="bi bi-heart{{ auth()->user()->likes->where('id_kesaksian',$kesaksian->id_kesaksian)->count() ? '-fill text-danger' : '' }}"></i>
            <span id="likeCount">{{ $kesaksian->likes->count() }}</span>
          </button>

          <button id="btnReport" class="btn btn-light action-btn">
            <i class="bi bi-flag"></i>
            <span class="d-none d-md-inline">Laporkan</span>
          </button>

          <button id="btnShare" class="btn btn-light action-btn">
            <i class="bi bi-share"></i>
            <span class="d-none d-md-inline">Bagikan</span>
          </button>
          @endauth

          
        </div>

      </div>
    </div>

    {{-- ================== GUEST ALERT ================== --}}
    @guest
    <div class="card border-0 mt-3 guest-card">
      <div class="card-body">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Login untuk interaksi</strong> — Suka, bagikan, dan laporkan kesaksian.
        <div class="mt-2">
          <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
            Masuk Sekarang
          </a>
        </div>
      </div>
    </div>
    @endguest

  </div>
</div>

@endsection

@push('styles')
<style>
/* ===== CARD UTAMA ===== */
.faith-card{
  background:#fff;
  border-radius:18px;
  box-shadow:0 14px 36px rgba(0,0,0,.08);
  position:relative;
  overflow:hidden;
}
.faith-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:5px;
  background:linear-gradient(
    to right,
    var(--ukkp-primary),
    var(--ukkp-accent)
  );
}

/* ===== CONTENT ===== */
.content-text{
  line-height:1.9;
  color:var(--ukkp-dark);
  text-align:justify;
}

/* ===== SECTION ===== */
.faith-section{
  margin-bottom:2rem;
}
.section-title{
  font-weight:600;
  color:#6B7280;
  margin-bottom:.5rem;
}

/* ===== BADGE ===== */
.badge-faith{
  background:color-mix(in srgb, var(--ukkp-primary) 20%, white);
  color:#8F6B00;
  font-weight:600;
  border-radius:8px;
}

.back-btn{
  display: inline-flex;
  align-items: center;
  gap: .35rem;

  font-size: .85rem;          /* 🔑 dikecilin */
  font-weight: 600;

  padding: .35rem .65rem;     /* 🔑 lebih tipis */
  border-radius: 8px;

  background: color-mix(in srgb, var(--ukkp-primary) 22%, white);
  color: var(--ukkp-dark);
  border: 1px solid var(--ukkp-primary);

  line-height: 1;
}

.back-btn i{
  font-size: .85rem;          /* icon ikut kecil */
}

.back-btn:hover{
  background: var(--ukkp-primary);
  transform: translateX(-2px);
}


<div class="action-bar mt-5">

  {{-- LIKE --}}
  @auth
    <button id="btnLike" class="btn btn-light action-btn">
      <i class="bi bi-heart{{ auth()->user()->likes->where('id_kesaksian',$kesaksian->id_kesaksian)->count() ? '-fill text-danger' : '' }}"></i>
      <span id="likeCount">{{ $kesaksian->likes->count() }}</span>
    </button>
  @else
    <button class="btn btn-light action-btn" disabled>
      <i class="bi bi-heart"></i>
      <span>{{ $kesaksian->likes->count() }}</span>
    </button>
  @endauth

  {{-- REPORT --}}
  @auth
    <button id="btnReport" class="btn btn-light action-btn">
      <i class="bi bi-flag"></i>
      <span class="d-none d-md-inline">Laporkan</span>
    </button>
  @else
    <button class="btn btn-light action-btn" disabled>
      <i class="bi bi-flag"></i>
      <span class="d-none d-md-inline">Laporkan</span>
    </button>
  @endauth

  {{-- SHARE (SEMUA BOLEH) --}}
  <button id="btnShare" class="btn btn-light action-btn">
    <i class="bi bi-share"></i>
    <span class="d-none d-md-inline">Bagikan</span>
  </button>
</div>

</style>
@endpush
