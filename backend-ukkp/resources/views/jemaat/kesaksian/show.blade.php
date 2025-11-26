@extends('layouts.jemaat')
@section('title', $kesaksian->judul)
@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h3 class="fw-semibold mb-1">{{ $kesaksian->judul }}</h3>
    <p class="text-muted small mb-2">Oleh {{ $kesaksian->display_nama }} • {{ $kesaksian->created_at ? $kesaksian->created_at->format('d M Y') : 'Baru' }}</p>
        <div class="mb-3">
          <span class="badge bg-light text-dark border me-1">{{ $kesaksian->kategoriKesaksian->nama_kategori ?? 'Umum' }}</span>
        </div>

        @if($kesaksian->tipe_penulisan === 'panduan' && $kesaksian->panduan)
          <div class="mb-3">
            <h6 class="fw-bold text-muted">Kondisi Sebelum</h6>
            <p style="white-space:pre-line">{{ $kesaksian->panduan->kondisi_sebelum }}</p>
          </div>
          <div class="mb-3">
            <h6 class="fw-bold text-muted">Perjumpaan dengan Tuhan</h6>
            <p style="white-space:pre-line">{{ $kesaksian->panduan->perjumpaan }}</p>
          </div>
          <div class="mb-3">
            <h6 class="fw-bold text-muted">Kehidupan Sesudah</h6>
            <p style="white-space:pre-line">{{ $kesaksian->panduan->kehidupan_sesudah }}</p>
          </div>
        @else
          <div class="mb-3">
            <p style="white-space:pre-line">{{ $kesaksian->panduan->kehidupan_sesudah ?? $kesaksian->isi_kesaksian }}</p>
          </div>
        @endif

        <div class="d-flex gap-2 mt-4">
          <button id="btnLike" class="btn btn-outline-danger">
            <span id="likeIcon">{{ $kesaksian->likes->where('id_user', auth()->id())->count() ? '💔' : '❤️' }}</span>
            <span id="likeCount">{{ $kesaksian->likes->count() }}</span>
          </button>
          <button id="btnReport" class="btn btn-outline-warning">🚩 Laporkan</button>
          <button id="btnShare" class="btn btn-outline-primary">🔗 Share</button>
          <a href="{{ route('kesaksian.index') }}" class="btn btn-outline-secondary ms-auto">Kembali</a>
        </div>
      </div>
    </div>

    <!-- Placeholder untuk komentar / review (optional future) -->
  </div>
</div>
@push('scripts')
<script>
async function post(url, body={}){
  const res = await fetch(url, {method:'POST', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json','Content-Type':'application/json'}, body:JSON.stringify(body)});
  return res.json();
}

const likeBtn = document.getElementById('btnLike');
likeBtn.addEventListener('click', async ()=>{
  likeBtn.disabled = true;
  const json = await post(`{{ url('kesaksian/'.$kesaksian->id_kesaksian.'/like') }}`);
  if(json.status==='success'){
    const likeCountEl = document.getElementById('likeCount');
    const likeIconEl = document.getElementById('likeIcon');
    likeCountEl.textContent = json.data.likes_count;
    // Determine if current user has a like in returned kesaksian likes array
    const likedNow = json.data.kesaksian.likes.some(l => l.id_user === {{ auth()->id() ?? 'null' }});
    likeIconEl.textContent = likedNow ? '💔' : '❤️';
  }
  likeBtn.disabled = false;
});

const reportBtn = document.getElementById('btnReport');
reportBtn.addEventListener('click', async ()=>{
  const alasan = prompt('Alasan laporan (wajib):');
  if(!alasan) return;
  reportBtn.disabled = true;
  const json = await post(`{{ url('kesaksian/'.$kesaksian->id_kesaksian.'/report') }}`, {report: alasan});
  if(json.status==='success'){
    alert('Laporan dikirim. Jika total mencapai 3, akan ditinjau admin.');
  } else {
    alert(json.message || 'Gagal mengirim laporan.');
  }
  reportBtn.disabled = false;
});

const shareBtn = document.getElementById('btnShare');
shareBtn.addEventListener('click', async ()=>{
  shareBtn.disabled = true;
  const json = await post(`{{ url('kesaksian/'.$kesaksian->id_kesaksian.'/share') }}`);
  if(json.status==='success'){
    alert('Terima kasih sudah membagikan kesaksian ini.');
  }
  shareBtn.disabled = false;
});
</script>
@endpush
@endsection