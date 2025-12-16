@extends('layouts.jemaat')

@section('title','Kesaksian Jemaat')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="d-flex align-items-center gap-3 mb-4">
  <div class="d-flex align-items-center justify-content-center"
       style="width:40px;height:40px;border-radius:10px;background:#F5C542;">
    <i class="bi bi-megaphone" style="font-size:1.2rem;color:#2D2D2D;"></i>
  </div>
  <div class="flex-grow-1">
    <h4 class="fw-bold mb-0" style="color:#2D2D2D;">Kesaksian</h4>
    <small class="text-muted">Bagikan dan baca kesaksian iman dari jemaat</small>
  </div>

  @auth
    <a href="{{ route('kesaksian.create') }}" class="btn btn-ukkp btn-sm" style="border-radius:8px;">
      ✍️ Tulis
    </a>
  @endauth
</div>

{{-- ================= FILTER ================= --}}
<div class="card border-0 mb-4" style="border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,.05)">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="bi bi-sliders" style="color:#6B7280;"></i>
      <h6 class="mb-0 fw-semibold">Saring Kesaksian</h6>
    </div>

    <form method="GET">
      <div class="row g-3">
        <div class="col-12">
          <input type="text" name="q" value="{{ request('q') }}"
                 class="form-control"
                 placeholder="Cari kesaksian..."
                 style="border-radius:10px;">
        </div>

        <div class="col-6">
          <select name="kategori" class="form-select" style="border-radius:10px;">
            <option value="">Semua Kategori</option>
            @foreach($kategoriList as $kat)
              <option value="{{ $kat->nama_kategori }}"
                @selected(request('kategori')===$kat->nama_kategori)>
                {{ $kat->nama_kategori }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-6">
          <select name="status" class="form-select" style="border-radius:10px;">
            <option value="">Semua Status</option>
            <option value="approved" @selected(request('status')==='approved')>Disetujui</option>
            <option value="pending"  @selected(request('status')==='pending')>Menunggu</option>
            <option value="rejected" @selected(request('status')==='rejected')>Ditolak</option>
          </select>
        </div>

        <div class="col-12">
          <button class="btn btn-ukkp w-100" style="border-radius:10px;">
            Terapkan Pilihan
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- ================= LIST ================= --}}
@if($kesaksians->count())
<div class="row g-3 mb-4">
@foreach($kesaksians as $k)
  <div class="col-12">
    <div class="card border-0 h-100"
         style="border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.06)">
      <div class="card-body p-4 d-flex flex-column gap-2">

        {{-- TAG --}}
        <div>
          <span class="badge"
                style="background:#EAE6DF;color:#2D2D2D;border-radius:6px;">
            {{ $k->kategoriKesaksian->nama_kategori ?? 'Umum' }}
          </span>
        </div>

        {{-- JUDUL --}}
        <a href="{{ route('kesaksian.show',$k->id_kesaksian) }}"
           class="text-decoration-none">
          <h5 class="fw-bold mb-1" style="color:#2D2D2D;">
            {{ $k->judul }}
          </h5>
        </a>

        {{-- META --}}
        <div class="d-flex align-items-center gap-2 small text-muted">
          <i class="bi bi-person"></i>{{ $k->display_nama }}
          <span>•</span>
          <i class="bi bi-calendar3"></i>
          {{ $k->created_at?->format('d M Y') }}
        </div>

        {{-- RINGKASAN --}}
        <p class="text-muted small mb-1"
           style="line-height:1.6;
                  display:-webkit-box;
                  -webkit-line-clamp:3;
                  -webkit-box-orient:vertical;
                  overflow:hidden;">
          {{ $k->panduan->kehidupan_sesudah ?? $k->isi_kesaksian ?? 'Tidak ada ringkasan.' }}
        </p>

        {{-- ACTION --}}
        <div class="d-flex justify-content-between align-items-center mt-2">
          <div class="d-flex gap-3 align-items-center">

            {{-- LIKE --}}
            <button class="btn btn-link p-0 btn-like"
                    data-id="{{ $k->id_kesaksian }}"
                    data-liked="{{ $k->likes->where('id_user',auth()->id())->count() ? 'yes':'no' }}">
              <i class="bi
                {{ $k->likes->where('id_user',auth()->id())->count()
                    ? 'bi-heart-fill text-danger'
                    : 'bi-heart text-muted' }}"></i>
              <small class="ms-1 text-muted fw-semibold">
                {{ $k->likes->count() }}
              </small>
            </button>

            {{-- REPORT --}}
            <span class="text-muted d-flex align-items-center">
              <i class="bi bi-flag"></i>
              <small class="ms-1 fw-semibold">
                {{ $k->reports_count ?? 0 }}
              </small>
            </span>
          </div>
        </div>

        {{-- BUTTON --}}
        <a href="{{ route('kesaksian.show',$k->id_kesaksian) }}"
           class="btn btn-ukkp btn-sm w-100 mt-2"
           style="border-radius:10px;">
          Baca Selengkapnya
        </a>

      </div>
    </div>
  </div>
@endforeach
</div>

<div class="d-flex justify-content-center">
  {{ $kesaksians->links() }}
</div>
@endif

@endsection

@push('scripts')
<script>
async function post(url){
  const res = await fetch(url,{
    method:'POST',
    headers:{
      'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,
      'Accept':'application/json'
    }
  });
  return res.json();
}

document.querySelectorAll('.btn-like').forEach(btn=>{
  btn.addEventListener('click',async()=>{
    const id = btn.dataset.id;
    const liked = btn.dataset.liked==='yes';
    btn.disabled=true;

    const json = await post(`/kesaksian/${id}/like`);
    if(json.status==='success'){
      const icon = btn.querySelector('i');
      const count = btn.querySelector('small');

      count.textContent = json.data.likes_count;

      if(liked){
        icon.className='bi bi-heart text-muted';
        btn.dataset.liked='no';
      }else{
        icon.className='bi bi-heart-fill text-danger';
        btn.dataset.liked='yes';
      }
    }
    btn.disabled=false;
  });
});
</script>
@endpush
