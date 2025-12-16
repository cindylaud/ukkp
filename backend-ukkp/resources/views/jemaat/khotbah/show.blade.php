  @extends('layouts.jemaat')

  @section('title', $khotbah->judul)

  @section('content')
  @auth
    @php
      $isLiked = auth()->user()->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
      $isBookmarked = auth()->user()->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
      $doneRecord = auth()->user()->doneKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->latest('selesai')->first();
      $isDone = (bool) $doneRecord;
    @endphp
  @endauth

  @guest
    @php
      $isLiked = false;
      $isBookmarked = false;
      $doneRecord = null;
      $isDone = false;
    @endphp
  @endguest

  <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); background: #FFFFFF;">
    <div class="card-body p-4">
      @if($khotbah->topiks->count() > 0)
      <div class="d-flex gap-2 flex-wrap mb-3">
        @foreach($khotbah->topiks->take(3) as $t)
          <span class="badge" style="background: #EAE6DF; color: #2D2D2D; border-radius: 6px; padding: 0.35rem 0.75rem; font-weight: 500; font-size: 0.8rem;">
            {{ $t->nama_topik }}
          </span>
        @endforeach
        @if($khotbah->topiks->count() > 3)
          <span class="badge" style="background: #EAE6DF; color: #6B7280; border-radius: 6px; padding: 0.35rem 0.75rem; font-weight: 500; font-size: 0.8rem;">
            +{{ $khotbah->topiks->count() - 3 }}
          </span>
        @endif
      </div>
      @endif
      
      <h1 class="h4 mb-3 fw-bold" style="color: #2D2D2D; line-height: 1.4;">{{ $khotbah->judul }}</h1>
      
      <div class="d-flex flex-wrap gap-3 mb-3" style="color: #6B7280; font-size: 0.9rem;">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-person" style="font-size: 1rem;"></i>
          <span>{{ $khotbah->nama_pengkhotbah }}</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-calendar3" style="font-size: 1rem;"></i>
          <span>{{ optional($khotbah->tanggal_khotbah)->format('d M Y') }}</span>
        </div>
      </div>
      
      @auth
        <div class="d-flex gap-2 flex-wrap">
          <button type="button" class="btn btn-outline-secondary action-btn" 
                  data-action="like" 
                  data-khotbah-id="{{ $khotbah->id_khotbah }}" 
                  data-active="{{ $isLiked ? 'true' : 'false' }}" 
                  title="Suka" 
                  style="border-radius: 8px; flex: 1 1 auto; padding: 0.5rem 0.8rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; {{ $isLiked ? 'background: #F5C542; border-color: #F5C542; color: #2D2D2D;' : '' }}">
            <i class="bi bi-heart{{ $isLiked ? '-fill' : '' }}" style="font-size: 1.1rem;"></i>
            <span>Suka</span>
          </button>

          <button type="button" class="btn btn-outline-secondary action-btn" 
                  data-action="bookmark" 
                  data-khotbah-id="{{ $khotbah->id_khotbah }}" 
                  data-active="{{ $isBookmarked ? 'true' : 'false' }}" 
                  title="Simpan" 
                  style="border-radius: 8px; flex: 1 1 auto; padding: 0.5rem 0.8rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; {{ $isBookmarked ? 'background: #6B9080; border-color: #6B9080; color: #FFFFFF;' : '' }}">
            <i class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }}" style="font-size: 1.1rem;"></i>
            <span>Simpan</span>
          </button>

          <button type="button" class="btn btn-outline-secondary action-btn" 
                  data-action="done" 
                  data-khotbah-id="{{ $khotbah->id_khotbah }}" 
                  data-active="{{ $isDone ? 'true' : 'false' }}" 
                  title="Tandai Selesai" 
                  style="border-radius: 8px; flex: 1 1 auto; padding: 0.5rem 0.8rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; {{ $isDone ? 'background: #6B9080; border-color: #6B9080; color: #FFFFFF;' : '' }}">
            <i class="bi bi-check{{ $isDone ? '-circle-fill' : '-circle' }}" style="font-size: 1.1rem;"></i>
            <span>Selesai</span>
          </button>

          <button type="button" class="btn btn-outline-secondary action-btn" 
                  id="shareBtn"
                  title="Bagikan" 
                  style="border-radius: 8px; flex: 1 1 auto; padding: 0.5rem 0.8rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
            <i class="bi bi-share" style="font-size: 1.1rem;"></i>
            <span>Bagikan</span>
          </button>
        </div>
      @endauth
      
      @guest
        <div class="alert alert-info" role="alert" style="border-radius: 8px; background: #E7F3FF; border: 1px solid #B3E5FC; color: #01579B;">
          <i class="bi bi-info-circle me-2"></i>
          <strong>Login untuk interaksi</strong> — Suka, simpan, dan tandai selesai khotbah untuk melacak perjalanan imanmu.
          <a href="{{ route('login') }}" class="btn btn-sm btn-primary" style="margin-top: 8px; display: inline-block;">Masuk Sekarang</a>
        </div>
      @endguest
    </div>
  </div>

  @php
    $estimasiMenit = $khotbah->estimasi;
    $durasiMenit = $doneRecord?->durasi;
    $durasiLebihPendek = $doneRecord && $estimasiMenit && $durasiMenit && $durasiMenit < $estimasiMenit;
  @endphp

  @auth
  @if($estimasiMenit)
    <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); background: #FFFFFF;">
      <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
          <!-- <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; border-radius: 10px; background: #6B9080;">
            <i class="bi bi-clock-history" style="font-size: 1.5rem; color: #fff;"></i>
          </div> -->
          <div class="flex-grow-1">
            <div class="d-flex align-items-center gap-2 mb-2">
              <h6 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 0.95rem;">Estimasi Waktu</h6>
              <span class="badge" style="background: #F5C542; color: #2D2D2D; border-radius: 6px; padding: 0.3rem 0.65rem; font-weight: 600; font-size: 0.85rem;">{{ $estimasiMenit }} menit</span>
            </div>
            
            @if($doneRecord && $durasiMenit)
              <div class="mt-2 p-3" style="background: #EAE6DF; border-radius: 8px; border-left: 3px solid #6B9080;">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <i class="bi bi-check-circle-fill" style="color: #6B9080; font-size: 0.9rem;"></i>
                  <strong style="color: #2D2D2D; font-size: 0.85rem;">Durasi kamu:</strong>
                  <span class="badge" style="background: #6B9080; color: white; border-radius: 6px; padding: 0.25rem 0.6rem; font-size: 0.8rem;">{{ $durasiMenit }} menit</span>
                </div>
                @if($durasiLebihPendek)
                  <div class="small" style="color: #6B7280; font-size: 0.8rem;">
                    <i class="bi bi-lightbulb me-1" style="color: #F5C542;"></i>
                    Kamu membaca <strong>{{ $estimasiMenit - $durasiMenit }} menit lebih cepat</strong>. Luangkan waktu untuk merenungkan lebih dalam.
                  </div>
                @endif
              </div>
            @elseif($doneRecord && !$durasiMenit)
              <div class="mt-2 p-3" style="background: #EAE6DF; border-radius: 8px; border-left: 3px solid #F5C542;">
                <div class="d-flex align-items-center gap-2 small">
                  <i class="bi bi-info-circle-fill" style="color: #F5C542; font-size: 0.9rem;"></i>
                  <span style="color: #2D2D2D; font-size: 0.85rem;">Waktu bacamu belum terekam. Klik <strong>'Tandai Selesai'</strong> untuk mencatat durasi.</span>
                </div>
              </div>
            @else
              <div class="mt-2 p-3" style="background: #EAE6DF; border-radius: 8px; border-left: 3px solid #6B9080;">
                <div class="d-flex align-items-center gap-2 small">
                  <i class="bi bi-play-circle-fill" style="color: #6B9080; font-size: 0.9rem;"></i>
                  <span style="color: #2D2D2D; font-size: 0.85rem;">Mulai merenungkan Firman dan tandai selesai untuk mencatat perjalananmu.</span>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  @endif
  @endauth

  @if(session('success'))
    <div class="alert alert-success" style="border-radius: 8px;">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger" style="border-radius: 8px;">{{ session('error') }}</div>
  @endif

  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
        <div class="card-header border-0" style="background: #FAFAFA; padding: 1rem 1.25rem;">
          <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background: #F5C542;">
              <i class="bi bi-lightbulb" style="font-size: 1rem; color: #2D2D2D;"></i>
            </div>
            <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 1rem;">Pesan Utama</h5>
          </div>
        </div>
        <div class="card-body p-4">
          <div class="content-text text-justify">
  {!! nl2br(e($khotbah->ringkasan_final ?? $khotbah->ringkasan_awal ?? 'Belum ada ringkasan.')) !!}</div>
        </div>
      </div>

      <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
        <div class="card-header border-0" style="background: #FAFAFA; padding: 1rem 1.25rem;">
          <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background: #6B9080;">
              <i class="bi bi-book" style="font-size: 1rem; color: #fff;"></i>
            </div>
            <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 1rem;">Firman Tuhan</h5>
          </div>
        </div>
        <div class="card-body p-4">
          <div class="content-text text-justify">{!! nl2br(e($khotbah->transkrip_final ?? $khotbah->transkrip_awal ?? 'Belum ada transkrip.')) !!}</div>
        </div>
      </div>

      <div class="d-block d-lg-none">
        <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
          <div class="card-header border-0" style="background: #FAFAFA; padding: 1rem 1.25rem;">
            <div class="d-flex align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background: #F5C542;">
                <i class="bi bi-bookmark" style="font-size: 0.9rem; color: #2D2D2D;"></i>
              </div>
              <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 1rem;">Ayat Referensi</h5>
            </div>
          </div>
          <div class="card-body p-4">
            @forelse($khotbah->ayatReferensis as $ar)
              <div class="mb-3 p-3" style="background: #FAFAFA; border-radius: 8px; border-left: 3px solid #F5C542; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);">
                <div class="fw-semibold mb-2" style="color: #2D2D2D; font-size: 0.9rem;">
                  <i class="bi bi-book-fill me-1" style="font-size: 0.85rem; color: #F5C542;"></i>
                  {{ \App\Helpers\KitabHelper::getNamaLengkap($ar->kitab) }} {{ $ar->pasal }}:{{ $ar->ayat }}
                </div>
                <div class="small" style="color: #6B7280; line-height: 1.6; font-size: 0.85rem;">"{{ $ar->firman }}"</div>
              </div>
            @empty
              <div class="text-center py-3">
                <i class="bi bi-book" style="font-size: 2rem; color: #E5E7EB;"></i>
                <p class="text-muted small mb-0 mt-2" style="font-size: 0.85rem;">Belum ada ayat referensi.</p>
              </div>
            @endforelse
          </div>
        </div>
      </div>

      @auth
      <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
        <div class="card-header border-0" style="background: #FAFAFA; padding: 1rem 1.25rem;">
          <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background: #F5C542;">
              <i class="bi bi-pen" style="font-size: 0.9rem; color: #2D2D2D;"></i>
            </div>
            <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 1rem;">Tulis Refleksi</h5>
          </div>
        </div>
        <div class="card-body p-4">
          <form id="refleksiForm">
            @csrf
            <textarea id="refleksiText" class="form-control mb-3" name="isi_refleksi" rows="4" placeholder="Bagaimana Firman ini menyentuh hatimu? Apa yang ingin kamu lakukan setelah ini?" required style="border-radius: 8px; border: 2px solid #E5E7EB; font-size: 0.95rem; line-height: 1.6;"></textarea>
            <button type="submit" class="btn" id="submitRefleksi" style="background: #6B9080; color: #fff; border-radius: 8px; padding: 0.65rem 1.5rem; font-weight: 600; min-height: 44px;">
              <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
              <i class="bi bi-check-circle me-1"></i>
              <span class="btn-text">Simpan Refleksi</span>
            </button>
          </form>
        </div>
      </div>
      @endauth

      @guest
      <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); background: #FEF3E2;">
        <div class="card-header border-0" style="background: rgba(245, 197, 66, 0.2); padding: 1rem 1.25rem; border-bottom: 1px solid rgba(245, 197, 66, 0.3);">
          <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background: #F5C542;">
              <i class="bi bi-lock" style="font-size: 0.9rem; color: #2D2D2D;"></i>
            </div>
            <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 1rem;">Tulis Refleksi</h5>
          </div>
        </div>
        <div class="card-body p-4">
          <div class="alert alert-warning mb-0" style="background: rgba(245, 197, 66, 0.15); border: 1px solid rgba(245, 197, 66, 0.4); border-radius: 8px; color: #8F6B00;">
            <div class="d-flex align-items-start gap-3">
              <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.2rem; margin-top: 2px; flex-shrink: 0;"></i>
              <div>
                <h6 class="mb-2" style="color: #8F6B00; font-weight: 700;">Login untuk Menulis Refleksi</h6>
                <p class="mb-3" style="color: #6B7280; font-size: 0.95rem;">Refleksi pribadi membantu kamu merenungkan Firman secara lebih dalam. Login untuk mulai menulis refleksimu dan melacak perjalanan imanmu.</p>
                <a href="{{ route('login') }}" class="btn btn-warning" style="background: #F5C542; color: #2D2D2D; border: none; border-radius: 8px; padding: 0.5rem 1.25rem; font-weight: 600;">
                  <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endguest

      @php
        $userRefleksis = auth()->check() ? $khotbah->refleksis()->where('id_user', auth()->id())->latest()->get() : collect([]);
      @endphp
      
      @auth
      @if($userRefleksis->count() > 0)
      <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
        <div class="card-header border-0" style="background: #FAFAFA; padding: 1rem 1.25rem;">
          <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background: #6B9080;">
              <i class="bi bi-journal-text" style="font-size: 0.9rem; color: #fff;"></i>
            </div>
            <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 1rem;">Refleksi Saya</h5>
            <span class="badge ms-auto" style="background: #EAE6DF; color: #2D2D2D; border-radius: 6px; padding: 0.3rem 0.7rem; font-size: 0.8rem;">{{ $userRefleksis->count() }}</span>
          </div>
        </div>
        <div class="card-body p-4" id="refleksiList">
          @foreach($userRefleksis as $ref)
          <div class="mb-3 p-3" data-refleksi-id="{{ $ref->id_refleksi }}" style="background: #FAFAFA; border-radius: 8px; border-left: 3px solid #6B9080;">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-clock" style="color: #6B7280; font-size: 0.85rem;"></i>
                <span class="small fw-medium" style="color: #6B7280; font-size: 0.8rem;">{{ $ref->created_at->format('d M Y, H:i') }}</span>
              </div>
              <button class="btn btn-sm delete-refleksi" data-refleksi-id="{{ $ref->id_refleksi }}" data-khotbah-id="{{ $khotbah->id_khotbah }}" style="background: #FEE2E2; color: #DC2626; border: none; border-radius: 6px; padding: 0.25rem 0.75rem; font-size: 0.8rem;">
                <i class="bi bi-trash" style="font-size: 0.8rem;"></i>
                Hapus
              </button>
            </div>
            <div style="color: #2D2D2D; line-height: 1.6; font-size: 0.9rem;">{{ $ref->isi_refleksi }}</div>
          </div>
          @endforeach
        </div>
      </div>
      @endif
      @endauth
    </div>

    <div class="col-lg-4">
      <div class="d-none d-lg-block">
        <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); position: sticky; top: 20px;">
          <div class="card-header border-0" style="background: #FAFAFA; padding: 1rem 1.25rem;">
            <div class="d-flex align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background: #F5C542;">
                <i class="bi bi-bookmark" style="font-size: 0.9rem; color: #2D2D2D;"></i>
              </div>
              <h5 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 1rem;">Ayat Referensi</h5>
            </div>
          </div>
          <div class="card-body p-4">
            @forelse($khotbah->ayatReferensis as $ar)
              <div class="mb-3 p-3" style="background: #FFFFFF; border-radius: 8px; border-left: 3px solid #F5C542; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);">
                <div class="fw-semibold mb-2" style="color: #2D2D2D; font-size: 0.9rem;">
                  <i class="bi bi-book-fill me-1" style="font-size: 0.85rem; color: #F5C542;"></i>
                  {{ \App\Helpers\KitabHelper::getNamaLengkap($ar->kitab) }} {{ $ar->pasal }}:{{ $ar->ayat }}
                </div>
                <div class="small" style="color: #6B7280; line-height: 1.6; font-size: 0.85rem;">"{{ $ar->firman }}"</div>
              </div>
            @empty
              <div class="text-center py-3">
                <i class="bi bi-book" style="font-size: 2rem; color: #E5E7EB;"></i>
                <p class="text-muted small mb-0 mt-2" style="font-size: 0.85rem;">Belum ada ayat referensi.</p>
              </div>
            @endforelse
          </div>
        </div>
      </div>

      @if($khotbah->topiks->count() > 0)
      <div class="card border-0 mb-3" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06); position: sticky; top: 20px;">
        <div class="card-header border-0" style="background: #FAFAFA; padding: 1rem 1.25rem;">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-tags-fill" style="color: #6B9080; font-size: 0.9rem;"></i>
            <h6 class="mb-0 fw-semibold" style="color: #2D2D2D; font-size: 0.9rem;">Topik Terkait</h6>
          </div>
        </div>
        <div class="card-body p-4 pt-0">
          <div class="d-flex flex-wrap gap-2 mt-3">
            @foreach($khotbah->topiks as $t)
              <span class="badge" style="background: #EAE6DF; color: #2D2D2D; border: 1px solid #D1CCC0; border-radius: 6px; padding: 0.35rem 0.75rem; font-weight: 500; font-size: 0.8rem;">
                {{ $t->nama_topik }}
              </span>
            @endforeach
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
  @endsection

  @push('styles')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
  /* Base Style Button */
  .action-btn {
    transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Efek membal (bouncy) */
    border: 1px solid #e5e7eb;
    color: #4b5563;
    font-weight: 500;
    white-space: nowrap; /* Mencegah teks turun baris di dalam tombol */
  }
  .text-justify {
    text-align: justify;
    text-justify: inter-word;
    line-height: 1.8;
  }

  /* Hover Effect */
  .action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  }

  /* Active/Press Effect */
  .action-btn:active {
    transform: translateY(1px);
  }

  /* Animation class when clicked (JavaScript triggers this) */
  .action-btn.clicked {
    animation: pop 0.4s ease;
  }

  @keyframes pop {
    0% { transform: scale(1); }
    50% { transform: scale(1.15); } /* Membesar sedikit */
    100% { transform: scale(1); }
  }

  /* RESPONSIVE TEXT STYLING - Mobile First */
  .content-text {
    text-align: justify;
    text-justify: inter-word; /* Lebih natural spacing */
    line-height: 1.8;
    word-break: break-word;
    hyphens: auto;
    -webkit-hyphens: auto;
    -moz-hyphens: auto;
  }

  /* Desktop: justify dengan spacing yang lebih baik */
  @media (min-width: 768px) {
    .content-text {
      text-align: justify;
      max-width: 100%;
    }
  }

  .form-control:focus {
    border-color: #6B9080;
    box-shadow: 0 0 0 0.2rem rgba(107, 144, 128, 0.25);
  }

  /* Responsiveness adjustments for mobile text */
  @media (max-width: 576px) {
    .action-btn {
      font-size: 0.85rem; /* Perkecil teks sedikit di HP */
      padding: 0.5rem 0.6rem !important;
    }
    .action-btn i {
      font-size: 1rem !important;
    }
  }
  </style>
  @endpush

  @push('scripts')
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // SAFE ELEMENT QUERY - Hindari null error
    // ============================================
    
    // Action buttons (like, bookmark, done) - hanya untuk user login
    const actionButtons = document.querySelectorAll('.action-btn');
    
    if (actionButtons.length > 0) {
      actionButtons.forEach(btn => {
        // Logic khusus tombol "Bagikan" (karena belum ada backend)
        if (btn.id === 'shareBtn') {
          btn.addEventListener('click', function() {
            // Tambah efek animasi
            this.classList.add('clicked');
            
            // Ganti icon sebentar jadi 'check' biar user tau sudah diklik
            const icon = this.querySelector('i');
            const originalClass = icon.className;
            
            icon.className = 'bi bi-clipboard-check'; // Ubah icon
            this.style.background = '#EAE6DF'; // Ubah warna dikit
            
            // Kembalikan ke asal setelah animasi
            setTimeout(() => {
              this.classList.remove('clicked');
              icon.className = originalClass;
              this.style.background = '';
            }, 1500);
            
            // (Optional) Toast dummy
            if (typeof window.showToast === 'function') {
              window.showToast('Fitur bagikan akan segera hadir!', 'info');
            }
          });
          return; // Stop here, jangan jalankan fetch untuk tombol share
        }

        // Logic untuk tombol lain (Like, Save, Done)
        btn.addEventListener('click', async function() {
        const action = this.dataset.action;
        const khotbahId = this.dataset.khotbahId;
        const isActive = this.dataset.active === 'true';
        
        // Add clicked animation
        this.classList.add('clicked');
        setTimeout(() => this.classList.remove('clicked'), 300);
        
        // Disable button during request
        this.disabled = true;
        
        try {
          // Get CSRF token
          const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
          
          if (!csrfToken) {
            console.error('CSRF token not found');
            showToast('CSRF token tidak ditemukan', 'danger');
            this.disabled = false;
            return;
          }
          
          console.log('Sending request to:', `/khotbah/${khotbahId}/${action}`);
          
          const response = await fetch(`/khotbah/${khotbahId}/${action}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
          });
          
          console.log('Response status:', response.status);
          
          if (!response.ok) {
            const errorText = await response.text();
            console.error('Response error:', errorText);
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          
          const data = await response.json();
          console.log('Response data:', data);
          
          if (data.success) {
            // Update button state
            const newState = !isActive;
            this.dataset.active = newState ? 'true' : 'false';
            
            // Update icon
            const svg = this.querySelector('svg');
            if (action === 'like') {
              const icon = this.querySelector('i');
              if (newState) {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill');
                this.style.background = '#F5C542';
                this.style.borderColor = '#F5C542';
                this.style.color = '#2D2D2D';
              } else {
                icon.classList.remove('bi-heart-fill');
                icon.classList.add('bi-heart');
                this.style.background = '';
                this.style.borderColor = '';
                this.style.color = '';
              }
            } else if (action === 'bookmark') {
              const icon = this.querySelector('i');
              if (newState) {
                icon.classList.remove('bi-bookmark');
                icon.classList.add('bi-bookmark-fill');
                this.style.background = '#6B9080';
                this.style.borderColor = '#6B9080';
                this.style.color = '#FFFFFF';
              } else {
                icon.classList.remove('bi-bookmark-fill');
                icon.classList.add('bi-bookmark');
                this.style.background = '';
                this.style.borderColor = '';
                this.style.color = '';
              }
            } else if (action === 'done') {
              const icon = this.querySelector('i');
              if (newState) {
                icon.classList.remove('bi-check-circle');
                icon.classList.add('bi-check-circle-fill');
                this.style.background = '#6B9080';
                this.style.borderColor = '#6B9080';
                this.style.color = '#FFFFFF';
              } else {
                icon.classList.remove('bi-check-circle-fill');
                icon.classList.add('bi-check-circle');
                this.style.background = '';
                this.style.borderColor = '';
                this.style.color = '';
              }
            }
            
            // Show elegant toast notification based on action
            let toastMessage = data.message || 'Berhasil';
            let toastType = 'success';
            
            // Customize message and type based on action and state
            if (action === 'like') {
              if (newState) {
                toastMessage = '❤️ Khotbah ini ditambahkan ke favorit!';
                toastType = 'success';
              } else {
                toastMessage = '💔 Khotbah dihapus dari favorit';
                toastType = 'info';
              }
            } else if (action === 'bookmark') {
              if (newState) {
                toastMessage = '🔖 Khotbah berhasil disimpan!';
                toastType = 'success';
              } else {
                toastMessage = '📑 Bookmark dihapus';
                toastType = 'info';
              }
            } else if (action === 'done') {
              if (newState) {
                toastMessage = '✅ Ditandai selesai! Lanjutkan perjalanan imanmu';
                toastType = 'success';
              } else {
                toastMessage = 'Tanda selesai dihapus';
                toastType = 'info';
              }
            }
            
            // Use global showToast function from layout
            if (typeof window.showToast === 'function') {
              window.showToast(toastMessage, toastType);
            }
          } else {
            console.error('Success false:', data);
            if (typeof window.showToast === 'function') {
              window.showToast(data.message || 'Terjadi kesalahan', 'error');
            }
          }
        } catch (error) {
          console.error('Catch error:', error);
          if (typeof window.showToast === 'function') {
            window.showToast('Terjadi kesalahan: ' + error.message, 'error');
          }
        } finally {
          this.disabled = false;
        }
      });
    });
    } // End if (actionButtons.length > 0)

    // ============================================
    // REFLEKSI FORM - Hanya ada untuk user login
    // Cek elemen sebelum akses untuk hindari error
    // ============================================
    const refleksiForm = document.getElementById('refleksiForm');
    const refleksiText = document.getElementById('refleksiText');
    const submitBtn = document.getElementById('submitRefleksi');

    // PENTING: Cek semua elemen ada dulu sebelum querySelector child
    if (refleksiForm && refleksiText && submitBtn) {
      const spinner = submitBtn.querySelector('.spinner-border');
      const btnText = submitBtn.querySelector('.btn-text');

      refleksiForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const isiRefleksi = refleksiText.value.trim();
        if (!isiRefleksi) {
          if (typeof window.showToast === 'function') {
            window.showToast('⚠️ Refleksi tidak boleh kosong', 'warning');
          }
          return;
        }

        // Show loading
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        btnText.textContent = 'Menyimpan...';

        try {
          const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
          const response = await fetch('{{ route("khotbah.refleksi.store", $khotbah->id_khotbah) }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify({ isi_refleksi: isiRefleksi })
          });

          const data = await response.json();

          if (data.status === 'success') {
            // Custom friendly message after saving refleksi
            if (typeof window.showToast === 'function') {
              window.showToast('✍️ Refleksimu berhasil tersimpan! Terus renungkan Firman-Nya', 'success');
            }
            refleksiText.value = ''; // Clear form
            
            // Reload page to show new refleksi in list
            setTimeout(() => location.reload(), 1500);
          } else {
            if (typeof window.showToast === 'function') {
              window.showToast(data.message || 'Gagal menyimpan refleksi', 'error');
            }
          }
        } catch (error) {
          console.error('Error:', error);
          if (typeof window.showToast === 'function') {
            window.showToast('Terjadi kesalahan: ' + error.message, 'error');
          }
        } finally {
          submitBtn.disabled = false;
          spinner.classList.add('d-none');
          btnText.textContent = 'Simpan Refleksi';
        }
      });
    } // End if (refleksiForm && refleksiText && submitBtn)

    // ============================================
    // DELETE REFLEKSI - Event delegation aman
    // ============================================
    // Menggunakan event delegation sehingga tidak perlu cek elemen di awal
    document.addEventListener('click', async function(e) {
      if (e.target.closest('.delete-refleksi')) {
        const btn = e.target.closest('.delete-refleksi');
        const refleksiId = btn.dataset.refleksiId;
        const khotbahId = btn.dataset.khotbahId;
        
        // Show custom confirmation toast
        if (!confirm('🗑️ Yakin ingin menghapus refleksi ini? Tindakan ini tidak bisa dibatalkan.')) {
          return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menghapus...';

        try {
          const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
          const response = await fetch(`/khotbah/${khotbahId}/refleksi/${refleksiId}`, {
            method: 'DELETE',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
          });

          const data = await response.json();

          if (data.status === 'success') {
            if (typeof window.showToast === 'function') {
              window.showToast('🗑️ Refleksi berhasil dihapus', 'info');
            }
            
            // Remove from DOM with animation
            const refleksiItem = document.querySelector(`[data-refleksi-id="${refleksiId}"]`);
            if (refleksiItem) {
              refleksiItem.style.transition = 'opacity 0.3s, transform 0.3s';
              refleksiItem.style.opacity = '0';
              refleksiItem.style.transform = 'translateX(20px)';
              setTimeout(() => refleksiItem.remove(), 300);
            }
            
            // If no more refleksi, hide the card
            setTimeout(() => {
              const refleksiList = document.getElementById('refleksiList');
              if (refleksiList && refleksiList.children.length === 0) {
                refleksiList.closest('.card').remove();
              }
            }, 400);
          } else {
            if (typeof window.showToast === 'function') {
              window.showToast(data.message || 'Gagal menghapus refleksi', 'error');
            }
          }
        } catch (error) {
          console.error('Error:', error);
          if (typeof window.showToast === 'function') {
            window.showToast('Terjadi kesalahan: ' + error.message, 'error');
          }
        } finally {
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-trash" style="font-size: 0.875rem;"></i> Hapus';
        }
      }
    });
  });
  </script>
  @endpush