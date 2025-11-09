@extends('layouts.jemaat')

@section('title', 'Khotbah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Khotbah</h1>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="GET" action="{{ route('khotbah.index') }}">
      <div class="row g-2 align-items-end">
        <div class="col-md-4">
          <label class="form-label small">Topik</label>
          <select name="topik" class="form-select">
            <option value="">Semua Topik</option>
            @foreach($topiks as $topik)
              <option value="{{ $topik->id_topik_khotbah }}" {{ request('topik') == $topik->id_topik_khotbah ? 'selected' : '' }}>{{ $topik->nama_topik }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label small">Pengkhotbah</label>
          <input type="text" name="pengkhotbah" value="{{ request('pengkhotbah') }}" class="form-control" placeholder="Cari nama...">
        </div>
        <div class="col-md-3">
          <label class="form-label small">Tanggal</label>
          <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control">
        </div>
        <div class="col-md-1 d-grid">
          <button class="btn btn-primary" type="submit">Filter</button>
        </div>
      </div>
    </form>
  </div>
</div>

@if($khotbahs->count() === 0)
  <div class="text-center text-muted py-5">Belum ada khotbah</div>
@else
  <div class="row g-3">
    @foreach($khotbahs as $k)
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-1"><a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="text-decoration-none">{{ $k->judul }}</a></h5>
            <div class="text-muted small mb-2">{{ $k->nama_pengkhotbah }} • {{ optional($k->tanggal_khotbah)->format('d M Y') }}</div>
            <p class="card-text text-truncate" style="-webkit-line-clamp: 3; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden;">{{ $k->ringkasan_final ?? $k->ringkasan_awal ?? 'Tidak ada ringkasan.' }}</p>
            <div class="mt-auto d-flex gap-1 flex-wrap">
              @foreach($k->topiks as $t)
                <span class="badge bg-light text-dark border">{{ $t->nama_topik }}</span>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-3 d-flex justify-content-end">{{ $khotbahs->links() }}</div>
@endif
@endsection
