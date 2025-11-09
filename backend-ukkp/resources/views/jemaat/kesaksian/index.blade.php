@extends('layouts.jemaat')
@section('title','Kesaksian Jemaat')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Kesaksian Jemaat</h4>
  <a href="{{ route('kesaksian.create') }}" class="btn btn-primary">Tulis Kesaksian</a>
</div>

<!-- Filter Bar -->
<form method="GET" class="card mb-3">
  <div class="card-body row g-2 align-items-end">
    <div class="col-md-4">
      <label class="form-label small text-muted">Cari</label>
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Judul atau isi..." />
    </div>
    <div class="col-md-3">
      <label class="form-label small text-muted">Kategori</label>
      <select name="kategori" class="form-select">
        <option value="">Semua</option>
        @foreach($kategoriList as $kat)
          <option value="{{ $kat->nama_kategori }}" @selected(request('kategori')===$kat->nama_kategori)>{{ $kat->nama_kategori }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label small text-muted">Status</label>
      <select name="status" class="form-select">
        <option value="">Semua</option>
        <option value="approved" @selected(request('status')==='approved')>Disetujui</option>
        <option value="pending" @selected(request('status')==='pending')>Menunggu</option>
        <option value="rejected" @selected(request('status')==='rejected')>Ditolak</option>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-outline-secondary w-100">Filter</button>
    </div>
  </div>
</form>

<!-- Kesaksian List -->
<div class="row g-3">
  @forelse($kesaksians as $k)
    <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="mb-0 fw-semibold">{{ $k->judul }}</h6>
            <span class="badge bg-light text-dark border">{{ $k->kategoriKesaksian->nama_kategori ?? 'Umum' }}</span>
          </div>
          <p class="text-muted small mb-2">Oleh {{ $k->display_nama }} • {{ $k->created_at ? $k->created_at->diffForHumans() : 'Baru saja' }}</p>
          <p class="flex-grow-1 mb-3" style="white-space:pre-line">{{ Str::limit($k->panduan?->kehidupan_sesudah ?? '', 180) }}</p>
          <div class="d-flex justify-content-between align-items-center mt-auto">
            <div class="d-flex gap-2">
              <button class="btn btn-sm btn-outline-danger btn-like" data-id="{{ $k->id_kesaksian }}" data-liked="{{ $k->likes->where('id_user', auth()->id())->count() ? 'yes' : 'no' }}">
                <span class="like-icon">{{ $k->likes->where('id_user', auth()->id())->count() ? '💔' : '❤️' }}</span>
                <span class="like-count">{{ $k->likes->count() }}</span>
              </button>
              <button class="btn btn-sm btn-outline-warning btn-report" data-id="{{ $k->id_kesaksian }}">
                🚩 Laporkan
              </button>
            </div>
            <a href="{{ route('kesaksian.show', $k->id_kesaksian) }}" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="alert alert-info">Belum ada kesaksian</div>
    </div>
  @endforelse
</div>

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
      btn.disabled = true;
      const json = await post(`{{ url('kesaksian') }}/${id}/like`);
      if(json.status==='success') {
        const countEl = btn.querySelector('.like-count');
        const iconEl = btn.querySelector('.like-icon');
        countEl.textContent = json.data.likes_count;
        // toggle icon
        const likedNow = json.data.likes_count > 0 && json.data.kesaksian.likes.some(l => l.id_user === {{ auth()->id() ?? 'null' }});
        iconEl.textContent = likedNow ? '💔' : '❤️';
      }
      btn.disabled = false;
    });
  });

  document.querySelectorAll('.btn-report').forEach(btn => {
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      const alasan = prompt('Alasan laporan (wajib diisi):');
      if(!alasan) return;
      btn.disabled = true;
      const json = await post(`{{ url('kesaksian') }}/${id}/report`, {report: alasan});
      if(json.status==='success') {
        alert('Laporan dikirim. Jika mencapai 3 laporan akan ditinjau admin.');
      }
      btn.disabled = false;
    });
  });
</script>
@endpush
@endsection