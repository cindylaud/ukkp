@extends('layouts.jemaat')
@section('title','Kesaksian Jemaat')
@section('content')

<!-- Page Header -->
<div class="mb-4 d-flex justify-content-between align-items-start gap-3">
  <div>
    <h2 class="fw-bold mb-1" style="color:#2D2D2D;">Kesaksian</h2>
    <p class="text-muted mb-0">Bagikan dan baca kesaksian iman dari jemaat</p>
  </div>
  @auth
    <a href="{{ route('kesaksian.create') }}" class="btn btn-ukkp" style="border-radius:10px;">
      <i class="bi bi-pencil-square me-2"></i>
      Tulis
    </a>
  @endauth
  
  @guest
    <a href="{{ route('login') }}" class="btn btn-ukkp" style="border-radius:10px;">
      <i class="bi bi-box-arrow-in-right me-2"></i>
      Masuk untuk Tulis
    </a>
  @endguest
</div>

<!-- Filter Bar -->
<div class="card border-0 mb-4" style="border-radius:14px;">
  <div class="card-body">
    <div class="d-flex align-items-center mb-3">
      <i class="bi bi-funnel me-2" style="font-size:1.1rem;color:#6B7280;"></i>
      <h6 class="fw-bold mb-0" style="color:#2D2D2D;">Filter Kesaksian</h6>
    </div>
    <form method="GET">
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-medium small">Cari</label>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kesaksian..." />
        </div>
        <div class="col-6">
          <label class="form-label fw-medium small">Kategori</label>
          <select name="kategori" class="form-select">
            <option value="">Semua</option>
            @foreach($kategoriList as $kat)
              <option value="{{ $kat->nama_kategori }}" @selected(request('kategori')===$kat->nama_kategori)>{{ $kat->nama_kategori }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6">
          <label class="form-label fw-medium small">Status</label>
          <select name="status" class="form-select">
            <option value="">Semua</option>
            <option value="approved" @selected(request('status')==='approved')>Disetujui</option>
            <option value="pending" @selected(request('status')==='pending')>Menunggu</option>
            <option value="rejected" @selected(request('status')==='rejected')>Ditolak</option>
          </select>
        </div>
        <div class="col-12 d-flex align-items-end">
          <button class="btn btn-ukkp w-100" style="border-radius:10px;">
            <i class="bi bi-search me-1"></i>
            Terapkan
          </button>
        </div>
      </div>
    </form>
  </div>
...</div>

<!-- Kesaksian List -->
@if($kesaksians->count() > 0)
  <div class="row g-3 mb-4">
    @foreach($kesaksians as $k)
      <div class="col-12">
        <div class="card border-0 h-100" style="border-radius:14px;">
          <div class="card-body d-flex flex-column gap-2">
            <a href="{{ route('kesaksian.show', $k->id_kesaksian) }}" class="text-decoration-none">
              <h5 class="fw-bold mb-1" style="color:#2D2D2D;">{{ $k->judul }}</h5>
            </a>
            <div class="d-flex align-items-center gap-2 text-muted small">
              <i class="bi bi-person"></i><span>{{ $k->display_nama }}</span>
              <span>•</span>
              <i class="bi bi-calendar3"></i><span>{{ $k->created_at ? $k->created_at->format('d M Y') : 'Baru' }}</span>
            </div>
            <p class="text-muted small mb-0" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;line-height:1.6;">
              @if($k->panduan && $k->panduan->kehidupan_sesudah)
                {{ $k->panduan->kehidupan_sesudah }}
              @elseif($k->isi_kesaksian)
                {{ $k->isi_kesaksian }}
              @else
                Tidak ada ringkasan tersedia.
              @endif
            </p>
            <div class="d-flex justify-content-between align-items-center mt-1">
              <span class="badge bg-light text-muted">{{ $k->kategoriKesaksian->nama_kategori ?? 'Umum' }}</span>
              <div class="d-flex gap-3 align-items-center">
                <button class="btn btn-sm btn-link text-decoration-none p-0 d-flex align-items-center btn-like" 
                        data-id="{{ $k->id_kesaksian }}" 
                        data-liked="{{ $k->likes->where('id_user', auth()->id())->count() ? 'yes' : 'no' }}"
                        title="Like kesaksian ini"
                        style="font-size:1.2rem;">
                  <span class="like-icon">{{ $k->likes->where('id_user', auth()->id())->count() ? '💔' : '❤️' }}</span>
                  <span class="like-count ms-1 fw-semibold" style="font-size:0.875rem; color:#6B7280;">{{ $k->likes->count() }}</span>
                </button>
                <span class="d-flex align-items-center" title="Jumlah laporan" style="font-size:1.1rem;">
                  <span>🚩</span>
                  <span class="ms-1 fw-semibold" style="font-size:0.875rem;color:#6B7280;">{{ $k->reports_count ?? 0 }}</span>
                </span>
              </div>
            </div>
          </div>
          <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
            <a href="{{ route('kesaksian.show', $k->id_kesaksian) }}" class="btn btn-sm btn-ukkp w-100" style="border-radius:10px;">
              <i class="bi bi-book-half me-1"></i>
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

@push('styles')
<style>
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        transform: translateY(-2px);
    }
</style>
@endpush

@push('scripts')
<script>
  async function post(url, body={}) {
    const res = await fetch(url, {
      method: 'POST',
      headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json','Content-Type':'application/json'},
      body: JSON.stringify(body)
    });
    return res.json();
  }

  document.querySelectorAll('.btn-like').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      const liked = btn.dataset.liked === 'yes';
      btn.disabled = true;
      
      const json = await post(`{{ url('kesaksian') }}/${id}/like`);
      if(json.status==='success') {
        const countEl = btn.querySelector('.like-count');
        const iconEl = btn.querySelector('.like-icon');
        
        countEl.textContent = json.data.likes_count;
        
        // Toggle emoji
        if(liked) {
          iconEl.textContent = '❤️';
          btn.dataset.liked = 'no';
        } else {
          iconEl.textContent = '💔';
          btn.dataset.liked = 'yes';
        }
      }
      btn.disabled = false;
    });
  });
</script>
@endpush