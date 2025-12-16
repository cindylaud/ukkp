@extends('layouts.jemaat')

@section('title', 'Khotbah')

@section('content')
  <!-- Page Header - Simple & Clean -->
  <div class="mb-4">
    <div class="d-flex align-items-center gap-3 mb-3">
      <!-- <div class="icon-box" style="width: 60px; height: 60px; border-radius: 16px; background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(255, 217, 61, 0.4);">
          <i class="bi bi-book" style="font-size: 2rem; color: #2D3436;"></i>
        </div> -->
      <div>
        <h4 class="fw-bold mb-1" style="color: #2D3436;">Renungkan Firman</h4>
        <!-- <p class="text-muted mb-0" style="color: #636e72; font-size: 0.9rem;">Temukan hikmat dalam setiap khotbah</p> -->
      </div>
    </div>
  </div>

  <!-- Filter Section -->
  <div class="card border-0 mb-4"
    style="background: #FFFFFF; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06); border-radius: 18px;">
    <div class="card-body p-4">
      <div class="d-flex align-items-center mb-3">
        <!-- <div class="d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #6C5CE7 0%, rgba(108, 92, 231, 0.85) 100%); box-shadow: 0 4px 12px rgba(108, 92, 231, 0.3);">
            <i class="bi bi-funnel" style="font-size: 0.95rem; color: #fff;"></i>
          </div> -->
        <h6 class="fw-semibold mb-0" style="color: #2D3436; font-size: 1rem;">Telusuri Khotbah</h6>
      </div>
      <form method="GET" action="{{ route('khotbah.index') }}">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-medium small" style="color: #2D3436;">Topik</label>
            @php
              $selectedTopik = request('topik');
              $selectedTopikNama = 'Semua Topik';

              if ($selectedTopik) {
                $found = $topiks->firstWhere('id_topik_khotbah', $selectedTopik);
                if ($found) {
                  $selectedTopikNama = $found->nama_topik;
                }
              }
            @endphp

            <div class="dropdown w-100">
              <button class="btn w-100 text-start d-flex align-items-center justify-content-between" type="button"
                data-bs-toggle="dropdown" aria-expanded="false" style="
        border-radius: 10px;
        border: 2px solid #E5E7EB;
        background: #fff;
        height: 48px;
        font-weight: 500;
      ">
                <span>{{ $selectedTopikNama }}</span>
                <span class="ms-2">▾</span>
              </button>

              <ul class="dropdown-menu w-100 shadow-sm mt-2" style="border-radius: 14px; padding: 6px 0;">

                {{-- Semua Topik --}}
                <li>
                  <a class="dropdown-item {{ !$selectedTopik ? 'active' : '' }}"
                    href="{{ route('khotbah.index', request()->except('topik')) }}">
                    Semua Topik
                  </a>
                </li>

                @foreach($topiks as $topik)
                  <li>
                    <a class="dropdown-item {{ (string) $selectedTopik === (string) $topik->id_topik_khotbah ? 'active' : '' }}"
                      href="{{ route('khotbah.index', array_merge(request()->except('page'), ['topik' => $topik->id_topik_khotbah])) }}">
                      {{ $topik->nama_topik }}
                    </a>
                  </li>
                @endforeach
              </ul>
            </div>

          </div>
          <div class="col-12">
            <label class="form-label fw-medium small" style="color: #2D3436;">Pengkhotbah</label>
            <input type="text" name="pengkhotbah" value="{{ request('pengkhotbah') }}" class="form-control"
              placeholder="Cari nama pengkhotbah..." style="border-radius: 10px; border: 2px solid #E5E7EB;">
          </div>
          <div class="col-12">
            <label class="form-label fw-medium small" style="color: #2D3436;">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control"
              style="border-radius: 10px; border: 2px solid #E5E7EB;">
          </div>
          <div class="col-12">
            <button class="btn w-100" type="submit"
              style="background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); color: #2D3436; border-radius: 10px; height: 48px; border: none; font-weight: 600; box-shadow: 0 6px 18px rgba(255, 217, 61, 0.35);">
              <i class="bi bi-search me-1"></i> Terapkan Filter
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Khotbah List -->
  @if($khotbahs->count() === 0)
    <div class="card border-0" style="box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06); border-radius: 18px;">
      <div class="card-body">
        <div class="text-center py-5">
          <i class="bi bi-book text-muted" style="font-size: 3rem; color: #E5E7EB;"></i>
          <p class="text-muted mt-3 mb-0" style="color: #636e72;">Belum ada khotbah yang tersedia</p>
        </div>
      </div>
    </div>
  @else
    <div class="row g-3 mb-4">
      @foreach($khotbahs as $k)
        <div class="col-12">
          <div class="card border-0 h-100 hover-card"
            style="transition: all 0.2s; border-radius: 18px; overflow: hidden; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06); background: #FFFFFF;">

            <div class="card-body d-flex flex-column p-4">
              <!-- Topik Badges First -->
              <div class="mb-3">
                <div class="d-flex gap-1 flex-wrap">
                  @foreach($k->topiks->take(2) as $t)
                    <span class="badge"
                      style="background: linear-gradient(135deg, rgba(108, 92, 231, 0.15), rgba(108, 92, 231, 0.08)); color: #6C5CE7; border-radius: 8px; padding: 0.35rem 0.75rem; font-weight: 600; font-size: 0.75rem;">{{ $t->nama_topik }}</span>
                  @endforeach
                  @if($k->topiks->count() > 2)
                    <span class="badge"
                      style="background: rgba(45, 52, 54, 0.08); color: #636e72; border-radius: 8px; padding: 0.35rem 0.75rem; font-weight: 600; font-size: 0.75rem;">+{{ $k->topiks->count() - 2 }}</span>
                  @endif
                </div>
              </div>

              <!-- Title -->
              <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="text-decoration-none">
                <h5 class="fw-bold mb-3" style="color: #2D3436; font-size: 1.15rem; line-height: 1.4;">{{ $k->judul }}</h5>
              </a>

              <!-- Info -->
              <div class="mb-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <i class="bi bi-person" style="font-size: 0.95rem; color: #636e72;"></i>
                  <span class="small fw-medium" style="color: #2D3436; font-size: 0.85rem;">{{ $k->nama_pengkhotbah }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-calendar3" style="font-size: 0.95rem; color: #636e72;"></i>
                  <span class="small"
                    style="color: #636e72; font-size: 0.85rem;">{{ optional($k->tanggal_khotbah)->format('d M Y') }}</span>
                </div>
              </div>

              <!-- Ringkasan -->
              <p class="small mb-3"
                style="color: #636e72; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.7; font-size: 0.85rem;">
                {{ $k->ringkasan_final ?? $k->ringkasan_awal ?? 'Renungkan Firman Tuhan dalam khotbah ini.' }}
              </p>

              <!-- Button -->
              <div class="mt-auto">
                <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="btn btn-sm w-100"
                  style="background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%); color: #fff; border-radius: 10px; font-weight: 600; min-height: 48px; display: flex; align-items: center; justify-content: center; border: none; box-shadow: 0 6px 18px rgba(78, 205, 196, 0.35);">
                  <i class="bi bi-book-half me-2" style="font-size: 1.1rem;"></i>
                  Baca Khotbah
                </a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
      {{ $khotbahs->links() }}
    </div>
  @endif
@endsection

@push('styles')
  <style>
    .hover-card:hover {
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12) !important;
      transform: translateY(-6px);
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #FFD93D;
      box-shadow: 0 0 0 0.25rem rgba(255, 217, 61, 0.25);
    }
  </style>
@endpush