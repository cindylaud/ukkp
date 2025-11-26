@extends('layouts.jemaat')

@section('title', 'Khotbah')

@section('content')
  <!-- Page Header -->
  <div class="mb-4">
    <div class="d-flex align-items-center gap-3 mb-3">
      <div class="icon-box"
        style="width: 64px; height: 64px; border-radius: 20px; background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(255, 217, 61, 0.3);">
        <span style="font-size: 2rem;">📖</span>
      </div>
      <div>
        <h2 class="fw-bold mb-1"
          style="background: linear-gradient(135deg, #2D3436 0%, #636e72 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
          Khotbah</h2>
        <p class="text-muted mb-0">Dengarkan khotbah dan renungkan Firman Tuhan</p>
      </div>
    </div>
  </div>

  <!-- Filter Section -->
  <div class="card border-0 mb-4"
    style="background: linear-gradient(135deg, #FFF9E6 0%, #FFE8F0 50%, #E0F7F6 100%); box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
    <div class="card-body">
      <div class="d-flex align-items-center mb-3">
        <div class="d-flex align-items-center justify-content-center me-2"
          style="width: 32px; height: 32px; border-radius: 10px; background: rgba(255, 217, 61, 0.3);">
          <i class="bi bi-funnel" style="font-size: 1rem; color: #F39C12;"></i>
        </div>
        <h6 class="fw-bold mb-0">Filter Khotbah</h6>
      </div>
      <form method="GET" action="{{ route('khotbah.index') }}">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label fw-medium small">Topik</label>
            <select name="topik" class="form-select"
              style="border-radius: 12px; border: 2px solid rgba(255, 217, 61, 0.3);">
              <option value="">Semua Topik</option>
              @foreach($topiks as $topik)
                <option value="{{ $topik->id_topik_khotbah }}" {{ request('topik') == $topik->id_topik_khotbah ? 'selected' : '' }}>{{ $topik->nama_topik }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-medium small">Pengkhotbah</label>
            <input type="text" name="pengkhotbah" value="{{ request('pengkhotbah') }}" class="form-control"
              placeholder="Cari nama pengkhotbah..."
              style="border-radius: 12px; border: 2px solid rgba(255, 217, 61, 0.3);">
          </div>
          <div class="col-md-3">
            <label class="form-label fw-medium small">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control"
              style="border-radius: 12px; border: 2px solid rgba(255, 217, 61, 0.3);">
          </div>
          <div class="col-md-1 d-flex align-items-end">
            <button class="btn btn-ukkp w-100" type="submit" style="border-radius: 12px; height: 38px;">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Khotbah List -->
  @if($khotbahs->count() === 0)
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-center py-5">
          <i class="bi bi-mic text-muted" style="font-size: 4rem;"></i>
          <p class="text-muted mt-3 mb-0">Belum ada khotbah yang tersedia</p>
        </div>
      </div>
    </div>
  @else
    <div class="row g-4 mb-4">
      @foreach($khotbahs as $k)
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 h-100 hover-shadow"
            style="transition: all 0.3s; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
            <!-- Card Header with gradient -->
            <div class="position-relative"
              style="background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 100%); padding: 1.5rem;">
              <div class="position-absolute"
                style="top: -20px; right: -20px; width: 100px; height: 100px; border-radius: 50%; background: rgba(255, 255, 255, 0.1);">
              </div>
              <div class="position-absolute"
                style="bottom: -30px; left: -30px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 255, 255, 0.1);">
              </div>
              <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="text-decoration-none">
                <h5 class="fw-bold text-white mb-0 position-relative" style="text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);">
                  {{ $k->judul }}</h5>
              </a>
            </div>

            <div class="card-body d-flex flex-column" style="background: #fff;">
              <!-- Info -->
              <div class="mb-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="d-flex align-items-center justify-content-center"
                    style="width: 24px; height: 24px; border-radius: 8px; background: rgba(78, 205, 196, 0.1);">
                    <i class="bi bi-person" style="font-size: 0.875rem; color: #4ECDC4;"></i>
                  </div>
                  <span class="small fw-medium" style="color: #2D3436;">{{ $k->nama_pengkhotbah }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <div class="d-flex align-items-center justify-content-center"
                    style="width: 24px; height: 24px; border-radius: 8px; background: rgba(255, 107, 157, 0.1);">
                    <i class="bi bi-calendar3" style="font-size: 0.875rem; color: #FF6B9D;"></i>
                  </div>
                  <span class="small text-muted">{{ optional($k->tanggal_khotbah)->format('d M Y') }}</span>
                </div>
              </div>

              <!-- Ringkasan -->
              <p class="text-muted small mb-3"
                style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                {{ $k->ringkasan_final ?? $k->ringkasan_awal ?? 'Tidak ada ringkasan.' }}
              </p>

              <!-- Topik -->
              <div class="mt-auto">
                <div class="d-flex gap-1 flex-wrap">
                  @foreach($k->topiks->take(3) as $t)
                    <span class="badge"
                      style="background: linear-gradient(135deg, rgba(255, 217, 61, 0.2), rgba(255, 107, 157, 0.2)); color: #2D3436; border: 1px solid rgba(255, 217, 61, 0.3); border-radius: 12px; padding: 0.35rem 0.75rem; font-weight: 500;">{{ $t->nama_topik }}</span>
                  @endforeach
                  @if($k->topiks->count() > 3)
                    <span class="badge"
                      style="background: rgba(78, 205, 196, 0.2); color: #2D3436; border: 1px solid rgba(78, 205, 196, 0.3); border-radius: 12px; padding: 0.35rem 0.75rem; font-weight: 500;">+{{ $k->topiks->count() - 3 }}</span>
                  @endif
                </div>
              </div>
            </div>

            <!-- Card Footer -->
            <div class="card-footer border-0"
              style="background: linear-gradient(135deg, #F8F9FA 0%, #E8EAED 100%); padding: 1rem 1.5rem;">
              <a href="{{ route('khotbah.show', $k->id_khotbah) }}" class="btn btn-sm btn-ukkp w-100"
                style="border-radius: 12px; font-weight: 600;">
                <i class="bi bi-play-circle me-1"></i>
                Baca Selengkapnya
              </a>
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
    .hover-shadow:hover {
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12) !important;
      transform: translateY(-8px);
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #FFD93D;
      box-shadow: 0 0 0 0.25rem rgba(255, 217, 61, 0.25);
    }
  </style>
@endpush