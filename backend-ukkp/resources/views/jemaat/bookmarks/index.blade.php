@extends('layouts.jemaat')

@section('title', 'Bookmark Khotbah')

@section('content')
<h1 class="h4 mb-3">Khotbah Tersimpan</h1>

@if($bookmarks->count() === 0)
  <div class="text-muted">Belum ada bookmark.</div>
@else
  <div class="list-group">
    @foreach($bookmarks as $b)
      <a class="list-group-item list-group-item-action" href="{{ route('khotbah.show', $b->khotbah->id_khotbah) }}">
        <div class="d-flex justify-content-between">
          <div>
            <div class="fw-semibold">{{ $b->khotbah->judul }}</div>
            <div class="small text-muted">{{ $b->khotbah->nama_pengkhotbah }} • {{ optional($b->khotbah->tanggal_khotbah)->format('d M Y') }}</div>
          </div>
          <div class="small text-muted">Disimpan {{ $b->created_at->diffForHumans() }}</div>
        </div>
      </a>
    @endforeach
  </div>
  <div class="mt-3 d-flex justify-content-end">{{ $bookmarks->links() }}</div>
@endif
@endsection
