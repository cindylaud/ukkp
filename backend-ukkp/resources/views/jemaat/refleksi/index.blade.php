@extends('layouts.jemaat')

@section('title', 'Refleksi Saya')

@section('content')
<h1 class="h4 mb-3">Refleksi Saya</h1>

@if($refleksis->count() === 0)
  <div class="text-muted">Belum ada refleksi.</div>
@else
  <div class="list-group">
    @foreach($refleksis as $r)
      <div class="list-group-item">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="fw-semibold"><a href="{{ route('khotbah.show', $r->khotbah->id_khotbah) }}" class="text-decoration-none">{{ $r->khotbah->judul }}</a></div>
            <div class="small text-muted">{{ $r->created_at->format('d M Y H:i') }}</div>
          </div>
          <form action="{{ route('khotbah.refleksi.destroy', [$r->khotbah->id_khotbah, $r->id_refleksi]) }}" method="POST" onsubmit="return confirm('Hapus refleksi ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Hapus</button>
          </form>
        </div>
        <div class="mt-2">{!! nl2br(e($r->isi_refleksi)) !!}</div>
      </div>
    @endforeach
  </div>
  <div class="mt-3 d-flex justify-content-end">{{ $refleksis->links() }}</div>
@endif
@endsection
