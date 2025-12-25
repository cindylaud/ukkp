@extends('layouts.jemaat')

@section('title', 'Khotbah')

@section('content')

<!-- ================= PAGE HEADER ================= -->
<div class="khotbah-hero mb-4">
  <h3 class="fw-bold mb-1">Renungkan Firman</h3>
  <p class="text-muted mb-0">Temukan hikmat dan penguatan iman melalui khotbah</p>
</div>

<!-- ================= FILTER ================= -->
<div class="filter-card mb-4">
  <h6 class="filter-title mb-3">Telusuri Khotbah</h6>

  <form method="GET" action="{{ route('khotbah.index') }}">
    <div class="row g-3">

      {{-- Topik --}}
      <div class="col-12">
        <label class="form-label small fw-semibold">Topik</label>
        @php
          $selectedTopik = request('topik');
          $selectedTopikNama = 'Semua Topik';
          if ($selectedTopik) {
            $found = $topiks->firstWhere('id_topik_khotbah', $selectedTopik);
            if ($found) $selectedTopikNama = $found->nama_topik;
          }
        @endphp

        <div class="dropdown w-100">
          <button class="filter-input dropdown-toggle w-100 text-start" type="button"
            data-bs-toggle="dropdown">
            {{ $selectedTopikNama }}
          </button>

          <ul class="dropdown-menu w-100 shadow-sm">
            <li>
              <a class="dropdown-item {{ !$selectedTopik ? 'active' : '' }}"
                href="{{ route('khotbah.index', request()->except('topik')) }}">
                Semua Topik
              </a>
            </li>
            @foreach($topiks as $topik)
              <li>
                <a class="dropdown-item {{ (string)$selectedTopik === (string)$topik->id_topik_khotbah ? 'active' : '' }}"
                  href="{{ route('khotbah.index', array_merge(request()->except('page'), ['topik'=>$topik->id_topik_khotbah])) }}">
                  {{ $topik->nama_topik }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>

      {{-- Pengkhotbah --}}
      <div class="col-12">
        <label class="form-label small fw-semibold">Pengkhotbah</label>
        <input type="text" name="pengkhotbah"
          value="{{ request('pengkhotbah') }}"
          class="filter-input"
          placeholder="Cari nama pengkhotbah...">
      </div>

      {{-- Tanggal --}}
      <div class="col-12">
        <label class="form-label small fw-semibold">Tanggal</label>
        <input type="date" name="tanggal"
          value="{{ request('tanggal') }}"
          class="filter-input">
      </div>

      {{-- Button --}}
      <div class="col-12">
        <button class="btn-filter w-100">
          <i class="bi bi-search me-2"></i> Terapkan Filter
        </button>
      </div>

    </div>
  </form>
</div>

<!-- ================= LIST KHOTBAH ================= -->
@if($khotbahs->count() === 0)
  <div class="empty-card">
    <i class="bi bi-book"></i>
    <p>Belum ada khotbah tersedia</p>
  </div>
@else
  <div class="row g-3 mb-4">
    @foreach($khotbahs as $k)
      <div class="col-12">
        <div class="khotbah-card">

          {{-- Topik --}}
          <div class="khotbah-topik">
            @foreach($k->topiks->take(2) as $t)
              <span class="topic-pill">{{ $t->nama_topik }}</span>
            @endforeach
            @if($k->topiks->count() > 2)
              <span class="topic-more">+{{ $k->topiks->count()-2 }}</span>
            @endif
          </div>

          {{-- Judul --}}
          <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="text-decoration-none">
            <h5 class="khotbah-title">{{ $k->judul }}</h5>
          </a>

          {{-- Meta --}}
          <div class="khotbah-meta">
            <span><i class="bi bi-person"></i> {{ $k->nama_pengkhotbah }}</span>
            <span><i class="bi bi-calendar3"></i> {{ optional($k->tanggal_khotbah)->format('d M Y') }}</span>
          </div>

          {{-- Ringkasan --}}
          <p class="khotbah-summary">
            {{ $k->ringkasan_final ?? $k->ringkasan_awal ?? 'Renungkan Firman Tuhan dalam khotbah ini.' }}
          </p>

          {{-- CTA --}}
          <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="btn-read">
            <i class="bi bi-book-half me-2"></i> Baca Khotbah
          </a>

        </div>
      </div>
    @endforeach
  </div>

 <div class="d-flex justify-content-center">
  {{ $khotbahs->links('vendor.pagination.bootstrap-5') }}
</div>

@endif

@endsection

@push('styles')
<style>
/* ===== HERO ===== */
.khotbah-hero{
  padding: 16px 18px;
  border-radius: 18px;
  background: linear-gradient(135deg,#FFF8DB,#FFF);
  border: 1px solid rgba(255,217,61,.35);
}

/* ===== FILTER ===== */
.filter-card{
  background:#fff;
  border-radius:18px;
  padding:20px;
  box-shadow:0 10px 30px rgba(0,0,0,.08);
}
.filter-title{
  font-weight:700;
}
.filter-input{
  width:100%;
  height:46px;
  border-radius:12px;
  border:2px solid #E5E7EB;
  padding:0 14px;
  font-size:.9rem;
}
.filter-input:focus{
  border-color:#FFD93D;
  outline:none;
}
.btn-filter{
  height:40px;                
  border:none;
  border-radius:10px;
  background:linear-gradient(135deg,#FFD93D,#F39C12);
  font-weight:600;             
  font-size:0.85rem;           
  box-shadow:0 4px 14px rgba(255,217,61,.35);
}

/* ===== KHOTBAH CARD ===== */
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

.khotbah-topik{
  display:flex;
  gap:6px;
  flex-wrap:wrap;
  margin-bottom:8px;
}
.topic-pill{
  background:rgba(108,92,231,.12);
  color:#6C5CE7;
  font-size:.65rem;
  font-weight:600;
  padding:3px 8px;
  border-radius:999px;
}
.topic-more{
  font-size:.65rem;
  padding:3px 8px;
  background:#ECECEC;
  border-radius:999px;
}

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

.khotbah-meta{
  display:flex;
  gap:14px;
  font-size:.8rem;
  color:#6B7280;
  margin:6px 0 10px;
}
.khotbah-meta i{ margin-right:4px; }

.khotbah-summary{
  font-size:.85rem;
  color:#6B7280;
  line-height:1.6;
  -webkit-line-clamp:3;
  display:-webkit-box;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

.btn-read{
  display:flex;
  align-items:center;
  justify-content:center;
  margin-top:12px;
  height:46px;
  border-radius:12px;
  background:linear-gradient(135deg,#4ECDC4,#44A08D);
  color:#fff;
  font-weight:700;
  text-decoration:none;
}

/* EMPTY */
.empty-card{
  background:#fff;
  padding:48px 24px;
  text-align:center;
  border-radius:18px;
}
.empty-card i{
  font-size:3rem;
  color:#E5E7EB;
}
/* ================= PAGINATION (TEKS ID) ================= */
.pagination{
  gap: 8px;
}

.pagination .page-item{
  margin: 0;
}

.pagination .page-link{
  padding: 6px 14px;
  border-radius: 10px;
  border: 1px solid #E5E7EB;
  font-size: 0.85rem;
  font-weight: 600;
  color: #2D3436;
  background: #fff;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  transition: all .15s ease;
}

/* hover */
.pagination .page-link:hover{
  background: rgba(255,217,61,0.25);
  border-color: rgba(255,217,61,0.6);
  transform: translateY(-1px);
}

/* active */
.pagination .page-item.active .page-link{
  background: linear-gradient(135deg,#FFD93D,#F39C12);
  color: #2D3436;
  border: none;
  box-shadow: 0 6px 16px rgba(255,217,61,.4);
}

/* disabled */
.pagination .page-item.disabled .page-link{
  background: #F3F4F6;
  color: #9CA3AF;
  border-color: #E5E7EB;
  box-shadow: none;
}

</style>
@endpush
