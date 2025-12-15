@extends('layouts.jemaat')
@section('title', $kesaksian->judul)
@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="card border-0" style="border-radius:14px;">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge" style="background:#FFF5D6;color:#8F6B00;">{{ $kesaksian->kategoriKesaksian->nama_kategori ?? 'Umum' }}</span>
          <span class="badge bg-light text-muted">{{ $kesaksian->created_at ? $kesaksian->created_at->format('d M Y') : 'Baru' }}</span>
        </div>
        <h3 class="fw-semibold mb-2" style="color:#2D2D2D;">{{ $kesaksian->judul }}</h3>
        <p class="text-muted small mb-3">Oleh {{ $kesaksian->display_nama }}</p>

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

        @auth
          <div class="d-flex gap-2 mt-4 flex-wrap">
            <button id="btnLike" class="btn btn-light" style="border-radius:10px;">
              <i class="bi bi-heart{{ auth()->user()->likes->where('id_kesaksian', $kesaksian->id_kesaksian)->count() ? '-fill' : '' }}" style="color: #FF6B9D;"></i>
              <span id="likeCount">{{ $kesaksian->likes->count() }}</span>
            </button>
            <button id="btnReport" class="btn btn-light" style="border-radius:10px;">
              <i class="bi bi-flag"></i> Laporkan
            </button>
            <button id="btnShare" class="btn btn-light" style="border-radius:10px;">
              <i class="bi bi-share"></i> Bagikan
            </button>
            <a href="{{ route('kesaksian.index') }}" class="btn btn-ukkp ms-auto" style="border-radius:10px;">Kembali</a>
          </div>
        @endauth
        
        @guest
          <div class="alert alert-info" role="alert" style="border-radius: 8px; background: #E7F3FF; border: 1px solid #B3E5FC; color: #01579B; margin-top: 20px;">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Login untuk interaksi</strong> — Suka, bagikan, dan laporkan kesaksian untuk membangun komunitas yang sehat.
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary" style="margin-top: 8px; display: inline-block;">Masuk Sekarang</a>
          </div>
        @endguest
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

@auth
const likeBtn = document.getElementById('btnLike');
if(likeBtn) {
  likeBtn.addEventListener('click', async ()=>{
    likeBtn.disabled = true;
    const json = await post(`{{ url('kesaksian/'.$kesaksian->id_kesaksian.'/like') }}`);
    if(json.status==='success'){
      const likeCountEl = document.getElementById('likeCount');
      const likeIconEl = likeBtn.querySelector('i');
      likeCountEl.textContent = json.data.likes_count;
      const likedNow = json.data.kesaksian.likes.some(l => l.id_user === {{ auth()->id() }});
      likeIconEl.classList.toggle('bi-heart-fill', likedNow);
      likeIconEl.classList.toggle('bi-heart', !likedNow);
    }
    likeBtn.disabled = false;
  });
}

const reportBtn = document.getElementById('btnReport');
if(reportBtn) {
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
}

const shareBtn = document.getElementById('btnShare');
if(shareBtn) {
  shareBtn.addEventListener('click', async ()=>{
    shareBtn.disabled = true;
    const json = await post(`{{ url('kesaksian/'.$kesaksian->id_kesaksian.'/share') }}`);
    if(json.status==='success'){
      alert('Terima kasih sudah membagikan kesaksian ini.');
    }
    shareBtn.disabled = false;
  });
}
@endauth
</script>
@endpush
@endsection