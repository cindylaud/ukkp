@extends('layouts.jemaat')

@section('title', $khotbah->judul)

@section('content')
  @auth
    @php
      $isLiked = auth()->user()->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
      $isBookmarked = auth()->user()->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
      $doneRecord = auth()->user()->doneKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->orderBy('mulai', 'desc')->first();
      $isDone = (bool) $doneRecord;
    @endphp
  @endauth

  @guest
    @php
      $isLiked = false;
      $isBookmarked = false;
      $isDone = false;
    @endphp
  @endguest

  <div class="khotbah-show">

  <!-- ================= HERO ================= -->
  <div class="khotbah-hero mb-4">

    @if($khotbah->topiks->count())
      <div class="khotbah-topik mb-2">
        @foreach($khotbah->topiks->take(3) as $t)
          <span class="topic-pill">{{ $t->nama_topik }}</span>
        @endforeach
        @if($khotbah->topiks->count() > 3)
          <span class="topic-pill muted">+{{ $khotbah->topiks->count() - 3 }}</span>
        @endif
      </div>
    @endif

    <h3 class="fw-bold mb-2">{{ $khotbah->judul }}</h3>

    <div class="khotbah-meta">
      <span><i class="bi bi-person"></i> {{ $khotbah->nama_pengkhotbah_display }}</span>
      <span><i class="bi bi-calendar3"></i> {{ optional($khotbah->tanggal_khotbah)->translatedFormat('d F Y') }}</span>
      @if($khotbah->estimasi)
        <span><i class="bi bi-clock"></i> {{ $khotbah->estimasi }} menit</span>
      @endif
    </div>

    @auth
      <div class="action-bar mt-3">
        <button type="button" class="action-btn" data-action="like" data-khotbah-id="{{ $khotbah->id_khotbah }}"
          data-active="{{ $isLiked ? 'true' : 'false' }}">
          <i class="bi bi-heart{{ $isLiked ? '-fill' : '' }}"></i>
          <span>Suka</span>
        </button>

        <button type="button" class="action-btn" data-action="bookmark" data-khotbah-id="{{ $khotbah->id_khotbah }}"
          data-active="{{ $isBookmarked ? 'true' : 'false' }}">
          <i class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }}"></i>
          <span>Simpan</span>
        </button>

        <button type="button" class="action-btn" data-action="done" data-khotbah-id="{{ $khotbah->id_khotbah }}"
          data-active="{{ $isDone ? 'true' : 'false' }}">
          <i class="bi bi-check-circle{{ $isDone ? '-fill' : '' }}"></i>
          <span>Selesai</span>
        </button>

        <button type="button" class="action-btn" id="shareBtn" data-khotbah-id="{{ $khotbah->id_khotbah }}">
          <i class="bi bi-share"></i>
          <span>Bagikan</span>
        </button>
      </div>
    @endauth

  </div>

  <!-- ================= CONTENT ================= -->
  <div class="row g-3">
    <div class="col-lg-8">

      <!-- PESAN UTAMA -->
      <div class="content-card">
        <div class="section-header pesan">
          <div class="icon">
            <i class="bi bi-lightbulb"></i>
          </div>
          <span>Pesan Utama</span>
        </div>

        <div class="content-text">
          {!! nl2br(e($khotbah->ringkasan_final ?? $khotbah->ringkasan_awal ?? 'Belum ada ringkasan.')) !!}
        </div>
      </div>

      <!-- FIRMAN -->
      <div class="content-card">
        <div class="section-header firman">
          <div class="icon">
            <i class="bi bi-book"></i>
          </div>
          <span>Firman Tuhan</span>
        </div>

        <div class="content-text">
          {!! nl2br(e($khotbah->transkrip_final ?? $khotbah->transkrip_awal ?? 'Belum ada transkrip.')) !!}
        </div>
      </div>

      <!-- AYAT REFERENSI (MOBILE) -->
      @include('jemaat.khotbah.partials.ayat', [
        'ayatReferensis' => $khotbah->ayatReferensis,
        'extraClasses' => 'd-block d-lg-none mb-3'
      ])

      <!-- REFLEKSI -->
      @auth
        <div class="content-card refleksi-card">
          <div class="section-header refleksi">
            <div class="icon">
              <i class="bi bi-pen"></i>
            </div>
            <span>Tulis Refleksi</span>
          </div>

          <form id="refleksiForm" method="POST" action="{{ route('khotbah.refleksi.store', $khotbah->id_khotbah) }}">
            @csrf
            <textarea id="refleksiText" name="isi_refleksi" class="form-control mb-3" rows="4"
              placeholder="Apa yang Tuhan ajarkan melalui Firman ini?" required></textarea>
            <button class="btn btn-ukkp" id="submitRefleksi">
              <span class="spinner-border spinner-border-sm d-none"></span>
              <span class="btn-text">Simpan Refleksi</span>
            </button>
          </form>
        </div>
      @endauth

      <!-- KOMENTAR SECTION -->
      <div class="mt-4">
        <!-- FORM KOMENTAR -->
        @auth
          <div class="content-card">
            <div class="section-header komentar">
              <div class="icon">
                <i class="bi bi-chat-left-text"></i>
              </div>
              <span>Bagikan Komentar Anda</span>
            </div>

            <form id="formKomentar" method="POST" action="{{ route('khotbah.review.store', $khotbah) }}">
              @csrf
              <textarea 
                id="inputKomentar"
                class="form-control mb-3" 
                name="komentar"
                placeholder="Tuliskan komentar Anda (min 3, maks 2000 karakter)..."
                rows="3"
                minlength="3"
                maxlength="2000"
                required
                style="border-radius:10px; border:1px solid var(--gray-200); font-size:.95rem;"
              ></textarea>
              <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                  <span id="charCount">0</span> / 2000 karakter
                </small>
                <button 
                  type="submit" 
                  class="btn"
                  style="background:linear-gradient(135deg, #2d6b63 0%, #3d8b7f 100%); color:#fff; border-radius:10px; padding:.6rem 1.5rem; font-weight:600; border:none;"
                >
                  Kirim Komentar
                </button>
              </div>
            </form>
          </div>
        @else
          <div class="content-card" style="background:linear-gradient(135deg,#FEF3C7 0%,#FDE68A 100%);">
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
              <i class="bi bi-info-circle" style="color:#F59E0B; font-size:1.25rem;"></i>
              <strong style="color:#92400E;">Login untuk memberi komentar</strong>
            </div>
            <div>
              <a href="{{ route('login') }}" class="btn btn-sm btn-primary me-2" style="background:linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%); border:none; color:#2D3436; font-weight:600;">
                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
              </a>
              <a href="{{ route('register') }}" class="btn btn-sm btn-outline-secondary" style="border-color:#D97706; color:#92400E;">
                <i class="bi bi-person-plus me-1"></i>Daftar
              </a>
            </div>
          </div>
        @endauth

        <!-- DAFTAR KOMENTAR -->
        <div id="komentarContainer" class="mt-4">
          <h5 class="mb-3" style="color:var(--ukkp-dark); font-weight:600;">
            <i class="bi bi-chat-dots me-2" style="color:#2d6b63;"></i>
            Komentar ({{ $comments->count() }})
          </h5>
          
          @forelse($comments as $comment)
            <div class="content-card mb-3" style="border-left:3px solid #2d6b63;">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <strong style="color:var(--ukkp-dark);">{{ $comment->user->nama }}</strong>
                  <div class="small text-muted">{{ $comment->created_at->diffForHumans() }}</div>
                </div>
              </div>
              <p class="mb-0" style="line-height:1.6; color:var(--gray-700);">{{ $comment->komentar }}</p>
            </div>
          @empty
            <div class="content-card text-center py-4" style="background:var(--gray-50);">
              <i class="bi bi-chat-left-text text-muted" style="font-size:2rem;"></i>
              <p class="text-muted mt-2 mb-0">Belum ada komentar. Jadilah yang pertama!</p>
            </div>
          @endforelse
        </div>
      </div>

    </div>

    <!-- AYAT -->
    <div class="col-lg-4 d-none d-lg-block">
      @include('jemaat.khotbah.partials.ayat', [
        'ayatReferensis' => $khotbah->ayatReferensis,
        'extraClasses' => 'sticky-top',
        'style' => 'top:20px'
      ])
    </div>
  </div>
  </div>
@endsection

@push('styles')
  <style>
    /* ========== DESIGN SYSTEM VARIABLES (ADMIN STYLE) ========== */
    .khotbah-show {
      /* Brand Colors */
      --ukkp-primary: #FFD93D;      /* Golden Yellow */
      --ukkp-secondary: #FF6B9D;    /* Radiant Pink */
      --ukkp-accent: #4ECDC4;       /* Turquoise */
      --ukkp-highlight: #FFA07A;    /* Soft Coral */
      --ukkp-dark: #2D3436;         /* Charcoal */
      --ukkp-light: #F8F9FA;        /* Soft White (for components, not body) */

      /* Gradients */
      --gradient-primary: linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%);
      --gradient-secondary: linear-gradient(135deg, #FF6B9D 0%, #4ECDC4 100%);

      /* Gray Scale */
      --gray-50: #F9FAFB;
      --gray-100: #F3F4F6;
      --gray-200: #E5E7EB;
      --gray-300: #D1D5DB;
      --gray-400: #9CA3AF;
      --gray-500: #6B7280;
      --gray-600: #4B5563;
      --gray-700: #374151;
      --gray-800: #1F2937;

      /* Functional */
      --border-radius-sm: 8px;
      --border-radius-md: 10px;
      --border-radius-lg: 12px;
      --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
      --shadow-md: 0 1px 3px rgba(0, 0, 0, 0.08);
      --shadow-lg: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* ========== ROW ALIGNMENT ========== */
    .khotbah-show .row {
      align-items: stretch;
    }

    .khotbah-show .col-lg-8,
    .khotbah-show .col-lg-4 {
      display: flex;
      flex-direction: column;
    }

    /* ========== HERO CARD (MODERN DEPTH) ========== */
    .khotbah-show .khotbah-hero {
      background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm, #FFFDF6) 100%);
      border: 1px solid var(--jemaat-border-light, rgba(0,0,0,0.06));
      border-radius: var(--jemaat-radius-lg, 16px);
      box-shadow: var(--jemaat-shadow-card, 0 8px 24px rgba(0,0,0,.08), 0 2px 6px rgba(0,0,0,.04));
      padding: 1.35rem;
      margin-bottom: 1rem;
      position: relative;
      overflow: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .khotbah-show .khotbah-hero:hover {
      box-shadow: var(--jemaat-shadow-card-hover, 0 14px 36px rgba(0,0,0,.12), 0 4px 12px rgba(0,0,0,.06));
      transform: translateY(-2px);
    }

    /* Top accent bar */
    .khotbah-show .khotbah-hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--jemaat-primary, #F4C430), #FFE9A8);
      border-radius: var(--jemaat-radius-lg, 16px) var(--jemaat-radius-lg, 16px) 0 0;
    }

    /* Topic Pills (Neutral) */
    .khotbah-show .khotbah-topik {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-bottom: 0.75rem;
    }

    .khotbah-show .topic-pill {
      background: rgba(13, 148, 136, 0.24);
      color: #044E47;
      font-size: 0.7rem;
      font-weight: 700;
      padding: 0.3rem 0.75rem;
      border-radius: 999px;
      border: 1.5px solid rgba(13, 148, 136, 0.55);
    }

    .khotbah-show .topic-pill.muted {
      background: rgba(13, 148, 136, 0.12);
      color: rgba(13, 148, 136, 0.7);
      border-color: rgba(13, 148, 136, 0.4);
    }

    /* Title & Meta */
    .khotbah-hero h3 {
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--gray-800);
      margin-bottom: 0.5rem;
      line-height: 1.3;
    }

    .khotbah-meta {
      display: flex;
      gap: 1rem;
      font-size: 0.95rem;
      color: var(--gray-700);
      margin-bottom: 0.85rem;
      font-weight: 600;
    }

    .khotbah-meta i {
      margin-right: 0.25rem;
      font-size: 1rem;
      color: var(--gray-600);
    }

    /* ========== ACTION BUTTONS (align with kesaksian) ========== */
    .action-bar {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.65rem;
    }

    @media (min-width: 768px) {
      .action-bar {
        grid-template-columns: repeat(4, 1fr);
      }
    }

    .action-btn {
      background: #FFFFFF;
      border: 1px solid #E5E7EB;
      border-radius: 10px;
      color: var(--gray-600);
      padding: 0.55rem 0.7rem;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      transition: all 0.2s ease;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }

    .action-btn:hover:not(:disabled) {
      background: #F9FAFB;
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
      color: var(--gray-700);
      border-color: #D1D5DB;
    }

    .action-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .action-btn i {
      font-size: 1rem;
    }

    /* Active States - lebih soft */
    .khotbah-show .action-btn[data-action="like"][data-active="true"] {
      background: color-mix(in srgb, #FEE2E2 70%, white 30%);
      border-color: #FCA5A5;
      color: #DC2626;
      box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
    }

    .khotbah-show .action-btn[data-action="bookmark"][data-active="true"] {
      background: color-mix(in srgb, #D1FAE5 70%, white 30%);
      border-color: #34D399;
      color: #047857;
      box-shadow: 0 4px 12px rgba(52, 211, 153, 0.15);
    }

    .khotbah-show .action-btn[data-action="done"][data-active="true"] {
      background: color-mix(in srgb, #FEF3C7 70%, white 30%);
      border-color: #FBBF24;
      color: #B45309;
      box-shadow: 0 4px 12px rgba(251, 191, 36, 0.15);
    }

    /* ========== CONTENT CARDS (MODERN LAYERED SHADOWS) ========== */
    .khotbah-show .content-card {
      background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm, #FFFDF6) 100%);
      border: 1px solid var(--jemaat-border-light, rgba(0, 0, 0, 0.06));
      border-radius: var(--jemaat-radius-card, 16px);
      box-shadow: var(--jemaat-shadow-card, 0 8px 24px rgba(0, 0, 0, 0.08), 0 2px 6px rgba(0, 0, 0, 0.04));
      margin-bottom: 1rem;
      overflow: hidden;
      position: relative;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      flex-direction: column;
    }

    .khotbah-show .content-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--jemaat-shadow-card-hover, 0 14px 36px rgba(0,0,0,.12), 0 4px 12px rgba(0,0,0,.06));
    }

    /* Top accent on hover */
    .khotbah-show .content-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--jemaat-primary, #F4C430), #FFE9A8);
      opacity: 0;
      transition: opacity 0.3s ease;
      border-radius: var(--jemaat-radius-card, 16px) var(--jemaat-radius-card, 16px) 0 0;
    }

    .khotbah-show .content-card:hover::before {
      opacity: 1;
    }

    /* Refleksi card with purple accent */
    .khotbah-show .content-card.refleksi-card::before {
      background: linear-gradient(90deg, #8B5CF6, #A78BFA);
    }

    /* Section Header (Modern with backdrop) */
    .khotbah-show .section-header {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      padding: 1rem 1.25rem;
      background: linear-gradient(180deg, rgba(249, 250, 251, 0.9) 0%, rgba(243, 244, 246, 0.8) 100%);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--jemaat-border, rgba(0,0,0,0.08));
      font-weight: 700;
      font-size: 0.9rem;
      color: var(--jemaat-text-main, #2D3436);
    }

    .khotbah-show .section-header .icon {
      width: 32px;
      height: 32px;
      border-radius: var(--jemaat-radius-sm, 8px);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      flex-shrink: 0;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(249, 250, 251, 0.8));
      border: 1px solid var(--jemaat-border, rgba(0,0,0,0.08));
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    /* Pesan Utama */
    .khotbah-show .section-header.pesan { 
      background: linear-gradient(135deg, rgba(255, 217, 61, 0.32), rgba(255, 217, 61, 0.20));
      color: #374151;
    }
    .khotbah-show .section-header.pesan .icon { 
      color: #D4A500;
      background: rgba(255, 217, 61, 0.25);
      border-color: rgba(255, 217, 61, 0.45);
      border-width: 2px;
    }

    /* Firman Tuhan */
    .khotbah-show .section-header.firman { 
      background: linear-gradient(135deg, rgba(78, 205, 196, 0.32), rgba(78, 205, 196, 0.20));
      color: #374151;
    }
    .khotbah-show .section-header.firman .icon { 
      color: #2B9B93;
      background: rgba(78, 205, 196, 0.25);
      border-color: rgba(78, 205, 196, 0.45);
      border-width: 2px;
    }

    /* Refleksi */
    .khotbah-show .section-header.refleksi { 
      background: linear-gradient(135deg, rgba(108, 92, 231, 0.32), rgba(108, 92, 231, 0.20));
      color: #374151;
    }
    .khotbah-show .section-header.refleksi .icon { 
      color: #5B47C7;
      background: rgba(108, 92, 231, 0.25);
      border-color: rgba(108, 92, 231, 0.45);
      border-width: 2px;
    }

    /* Komentar Section */
    .khotbah-show .section-header.komentar { 
      background: linear-gradient(135deg, rgba(45, 107, 99, 0.32), rgba(45, 107, 99, 0.20));
      color: #374151;
    }
    .khotbah-show .section-header.komentar .icon { 
      color: #2d6b63;
      background: rgba(45, 107, 99, 0.25);
      border-color: rgba(45, 107, 99, 0.45);
      border-width: 2px;
    }

    /* Ayat Referensi */
    .khotbah-show .section-header.ayat-header,
    .khotbah-show .ayat-card .section-header {
      background: linear-gradient(135deg, rgba(78, 205, 196, 0.24), rgba(78, 205, 196, 0.14));
      color: #374151;
    }
    .khotbah-show .section-header.ayat-header .icon,
    .khotbah-show .ayat-card .section-header .icon { 
      color: #2B9B93;
      background: rgba(78, 205, 196, 0.15);
      border-color: rgba(78, 205, 196, 0.3);
    }

    /* Content Text */
    .khotbah-show .content-text {
      padding: 1.25rem 1.15rem;
      line-height: 1.55;
      font-size: 0.82rem;
      color: rgba(45, 52, 54, 0.92);
      text-align: left;
      flex: 1;
    }

    .section-title {
      font-weight: 700;
      font-size: 0.85rem;
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--gray-700);
    }

    /* ========== AYAT REFERENSI (MODERN CARD SYSTEM) ========== */
    .khotbah-show .ayat-box {
      background: linear-gradient(135deg, #FFFFFF 0%, #FFFDF6 100%);
      border: 1px solid var(--jemaat-border-light, rgba(0,0,0,0.06));
      border-left: 3px solid var(--jemaat-accent, #4ECDC4);
      border-radius: var(--jemaat-radius-sm, 10px);
      padding: 0.85rem 1rem;
      margin-bottom: 0.75rem;
      font-size: 0.85rem;
      color: var(--jemaat-text-main, #2D3436);
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.65rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
      transition: all 0.2s ease;
    }

    .khotbah-show .ayat-box:hover {
      transform: translateX(4px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
      border-left-color: var(--jemaat-primary, #F4C430);
    }

    .khotbah-show .ayat-box i {
      color: var(--jemaat-accent, #4ECDC4);
      font-size: 1.1rem;
    }

    /* Ayat Card wrapper & items */
    .khotbah-show .ayat-card {
      padding: 0;
      border-radius: var(--jemaat-radius-card, 16px);
      background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm, #FFFDF6) 100%);
      border: 1px solid var(--jemaat-border-light, rgba(0,0,0,0.06));
      box-shadow: var(--jemaat-shadow-card, 0 8px 24px rgba(0,0,0,.08), 0 2px 6px rgba(0,0,0,.04));
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }
    }

    .khotbah-show .ayat-card .ayat-header {
      border-left: 4px solid var(--jemaat-accent, #4ECDC4);
      background: linear-gradient(135deg, rgba(78, 205, 196, 0.12) 0%, rgba(78, 205, 196, 0.06) 100%);
      border-bottom: 1px solid var(--jemaat-border-light, rgba(0, 0, 0, 0.06));
      color: var(--jemaat-text-main, #2D3436);
    }

    .khotbah-show .ayat-list-wrapper {
      padding: 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      flex: 1;
    }

    .khotbah-show .ayat-item {
      background: linear-gradient(135deg, #FFFFFF 0%, #FFFDF6 100%);
      border: 1px solid var(--jemaat-border-light, rgba(0, 0, 0, 0.06));
      border-left: 3px solid var(--jemaat-accent, #4ECDC4);
      border-radius: var(--jemaat-radius-md, 12px);
      padding: 12px 14px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
      transition: all 0.2s ease;
    }

    .khotbah-show .ayat-item:hover {
      transform: translateX(3px);
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
      border-left-color: var(--jemaat-primary, #F4C430);
    }

    .khotbah-show .ayat-ref {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 700;
      color: var(--jemaat-text-main, #2D3436);
      font-size: 0.75rem;
      line-height: 1.35;
      background: linear-gradient(135deg, rgba(78, 205, 196, 0.15), rgba(78, 205, 196, 0.08));
      padding: 5px 10px;
      border-radius: 12px;
      margin-bottom: 2px;
      border: 1px solid rgba(78, 205, 196, 0.2);
    }

    .khotbah-show .ayat-text {
      font-size: 0.85rem;
      line-height: 1.6;
      color: var(--jemaat-text-muted, #6B7280);
      border-left: 2px solid rgba(78, 205, 196, 0.35);
      padding-left: 0.75rem;
      display: -webkit-box;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 3;
      overflow: hidden;
    }

    @media (max-width: 576px) {
      .khotbah-show .ayat-text {
        -webkit-line-clamp: 4;
      }
    }

    /* ========== FORM ELEMENTS (REFLEKSI) ========== */
    .content-card form {
      padding: 1.15rem;
    }

    .content-card .form-control {
      border: 1px solid var(--gray-300);
      border-radius: var(--border-radius-sm);
      padding: 0.75rem;
      font-size: 0.85rem;
      color: var(--gray-700);
      transition: all 0.2s ease;
      background: var(--gray-50);
    }

    .content-card .form-control:focus {
      outline: none;
      border-color: var(--ukkp-accent);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(78, 205, 196, 0.1);
    }

    .khotbah-show .content-card .btn-ukkp {
      background: #FFFFFF;
      color: rgba(45, 52, 54, 0.92);
      border: 1px solid rgba(0, 0, 0, 0.08);
      border-radius: var(--border-radius-sm);
      padding: 0.65rem 1.5rem;
      font-size: 0.82rem;
      font-weight: 600;
      line-height: 1.55;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .content-card .btn-ukkp:hover:not(:disabled) {
      transform: translateY(-1px);
      box-shadow: var(--shadow-md);
    }

    .content-card .btn-ukkp:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    /* ========== RESPONSIVE MOBILE ========== */
    @media (max-width: 768px) {
      .khotbah-hero {
        padding: 1rem;
      }

      .khotbah-hero h3 {
        font-size: 1.15rem;
      }

      .khotbah-meta {
        flex-direction: column;
        gap: 0.4rem;
      }

      .action-bar {
        grid-template-columns: repeat(4, 1fr);
        gap: 0.35rem;
      }

      .action-btn {
        padding: 0.4rem 0.3rem;
        font-size: 0.62rem;
        flex-direction: column;
        gap: 0.2rem;
        border-width: 1px;
      }

      .action-btn i {
        font-size: 0.85rem;
      }

      .action-btn span {
        display: none;
      }

      .content-text {
        padding: 1rem;
        font-size: 0.85rem;
      }

      .section-header {
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
      }
    }

    /* ================= TOAST NOTIFICATION (CENTER STYLE) ================= */
    .toast-container {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: 9999;
      max-width: 420px;
      width: 90%;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .toast-container::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(2px);
      z-index: -1;
    }

    .toast {
      background: #ffffff;
      border: 1px solid var(--gray-200);
      border-radius: 14px;
      padding: 1.25rem 1.35rem;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      display: flex;
      align-items: center;
      gap: 0.85rem;
      animation: scaleIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .toast.success {
      border-left: 3px solid var(--ukkp-accent);
    }

    .toast.error {
      border-left: 3px solid #EF4444;
    }

    .toast.warning {
      border-left: 3px solid var(--ukkp-primary);
    }

    .toast-icon {
      font-size: 1.35rem;
      flex-shrink: 0;
    }

    .toast.success .toast-icon {
      color: var(--ukkp-accent);
    }

    .toast.error .toast-icon {
      color: #EF4444;
    }

    .toast.warning .toast-icon {
      color: var(--ukkp-primary);
    }

    .toast-content {
      flex: 1;
      font-size: 0.85rem;
      color: var(--gray-700);
      line-height: 1.4;
      font-weight: 500;
    }

    .toast-close {
      background: var(--gray-100);
      border: none;
      color: var(--gray-600);
      cursor: pointer;
      font-size: 1.25rem;
      padding: 0;
      width: 28px;
      height: 28px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: all 0.2s ease;
      font-weight: 700;
    }

    .toast-close:hover {
      background: var(--gray-200);
      color: var(--gray-800);
    }

    @keyframes scaleIn {
      from {
        transform: scale(0.7);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    @keyframes scaleOut {
      from {
        transform: scale(1);
        opacity: 1;
      }
      to {
        transform: scale(0.7);
        opacity: 0;
      }
    }

    .toast.hide {
      animation: scaleOut 0.25s ease-in;
    }

    /* ================= SHARE MODAL (ADMIN STYLE) ================= */
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.4);
      z-index: 9998;
      animation: fadeIn 0.2s ease-out;
    }

    .modal-overlay.active {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .share-modal {
      background: #ffffff;
      border: 1px solid var(--gray-200);
      border-radius: var(--border-radius-lg);
      max-width: 450px;
      width: 100%;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
      animation: slideUp 0.3s ease-out;
      overflow: hidden;
    }

    .share-modal-header {
      padding: 1.15rem 1.25rem;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--gray-50);
    }

    .share-modal-title {
      font-size: 1rem;
      font-weight: 700;
      color: var(--gray-800);
      margin: 0;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .share-modal-title i {
      color: var(--ukkp-accent);
    }

    .share-modal-close {
      background: none;
      border: none;
      font-size: 1.35rem;
      color: var(--gray-400);
      cursor: pointer;
      padding: 0;
      line-height: 1;
      transition: color 0.2s ease;
    }

    .share-modal-close:hover {
      color: var(--gray-700);
    }

    .share-modal-body {
      padding: 1.25rem;
    }

    .share-options {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.75rem;
      margin-bottom: 1rem;
    }

    .share-btn {
      background: #ffffff;
      border: 1px solid var(--gray-200);
      border-radius: var(--border-radius-sm);
      padding: 0.85rem;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s ease;
      color: var(--gray-700);
      box-shadow: var(--shadow-sm);
    }

    .share-btn:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
      border-color: var(--gray-300);
    }

    .share-btn i {
      font-size: 1.5rem;
    }

    .share-btn.whatsapp i {
      color: #25D366;
    }

    .share-btn.facebook i {
      color: #1877F2;
    }

    .share-btn.twitter i {
      color: #1DA1F2;
    }

    .share-btn.telegram i {
      color: #0088CC;
    }

    .share-link-wrapper {
      padding-top: 1rem;
      border-top: 1px solid var(--gray-200);
    }

    .share-link-label {
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--gray-600);
      margin-bottom: 0.5rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .share-link-input-group {
      display: flex;
      gap: 0.5rem;
    }

    .share-link-input {
      flex: 1;
      border: 1px solid var(--gray-300);
      border-radius: var(--border-radius-sm);
      padding: 0.65rem 0.85rem;
      font-size: 0.8rem;
      color: var(--gray-700);
      background: var(--gray-50);
    }

    .share-copy-btn {
      background: var(--gray-800);
      color: #ffffff;
      border: 1px solid var(--gray-700);
      border-radius: var(--border-radius-sm);
      padding: 0.65rem 1.15rem;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .share-copy-btn:hover {
      background: var(--gray-700);
    }

    .share-copy-btn.copied {
      background: var(--ukkp-accent);
      border-color: var(--ukkp-accent);
    }

    /* ================= ANIMATIONS ================= */
    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }

    @keyframes slideUp {
      from {
        transform: translateY(30px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    /* ================= MOBILE RESPONSIVE ADJUSTMENTS ================= */
    @media (max-width: 576px) {
      .share-modal {
        margin: 0.5rem;
        max-width: calc(100% - 1rem);
      }

      .share-options {
        grid-template-columns: 1fr;
        gap: 0.5rem;
      }

      .share-btn {
        flex-direction: row;
        justify-content: flex-start;
        padding: 0.75rem;
      }

      .share-btn i {
        font-size: 1.25rem;
      }

      .share-link-input-group {
        flex-direction: column;
      }

      .share-copy-btn {
        width: 100%;
      }
    }
  </style>
@endpush

@push('scripts')
  <script>
    // ============================================================
    // TOAST NOTIFICATION SYSTEM (PRODUCTION-READY)
    // ============================================================
    const Toast = {
      show(message, type = 'success', duration = 7000) {
        // Pastikan container ada di layout
        let container = document.getElementById('toastContainer');
        if (!container) {
          container = document.createElement('div');
          container.id = 'toastContainer';
          container.className = 'toast-container';
          document.body.appendChild(container);
        }
        
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        const icons = {
          success: '✓',
          error: '✕',
          warning: '⚠'
        };
        
        toast.innerHTML = `
          <span class="toast-icon">${icons[type] || '•'}</span>
          <div class="toast-content">${String(message).substring(0, 200)}</div>
          <button class="toast-close" type="button">×</button>
        `;
        
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', (e) => {
          e.preventDefault();
          this.remove(toast);
        });
        
        container.appendChild(toast);
        
        // Auto-dismiss
        const timeoutId = setTimeout(() => this.remove(toast), duration);
        toast.dataset.timeoutId = timeoutId;
      },
      
      remove(toast) {
        if (!toast) return;
        clearTimeout(parseInt(toast.dataset.timeoutId));
        toast.classList.add('hide');
        setTimeout(() => {
          if (toast.parentNode) toast.remove();
        }, 300);
      }
    };

    // ============================================================
    // COPY TO CLIPBOARD (dengan fallback untuk mobile)
    // ============================================================
    const copyToClipboard = async (text) => {
      // Coba modern API dulu
      if (navigator.clipboard && window.isSecureContext) {
        try {
          await navigator.clipboard.writeText(text);
          return true;
        } catch (err) {
          console.warn('Clipboard API gagal, gunakan fallback');
        }
      }
      
      // Fallback untuk iOS dan browser lama
      try {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        const success = document.execCommand('copy');
        document.body.removeChild(textarea);
        return success;
      } catch (err) {
        console.error('Copy fallback gagal:', err);
        return false;
      }
    };

    // ============================================================
    // MODAL HELPER
    // ============================================================
    const Modal = {
      create(title, content) {
        const overlay = document.createElement('div');
        overlay.className = 'modal-overlay active';
        overlay.innerHTML = `
          <div class="modal">
            <button class="modal-close" type="button">×</button>
            <div class="modal-header">${title}</div>
            <div class="modal-body">${content}</div>
          </div>
        `;
        
        const closeBtn = overlay.querySelector('.modal-close');
        const closeModal = () => {
          overlay.classList.remove('active');
          setTimeout(() => {
            if (overlay.parentNode) overlay.remove();
          }, 200);
        };
        
        closeBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) closeModal();
        });
        
        document.body.appendChild(overlay);
        return overlay;
      }
    };

    // ============================================================
    // MAIN INITIALIZATION
    // ============================================================
    document.addEventListener('DOMContentLoaded', () => {
      const khotbahId = '{{ $khotbah->id_khotbah }}';
      const khotbahTitle = '{{ str_replace("'", "\\'", $khotbah->judul) }}';
      const baseUrl = window.location.origin;
      
      // Ambil CSRF token dari meta tag
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
      
      if (!csrfToken) {
        console.error('CSRF token tidak ditemukan di meta[name="csrf-token"]');
      }

      // ========== REFLEKSI FORM ==========
      const form = document.getElementById('refleksiForm');
      const textarea = document.getElementById('refleksiText');
      const button = document.getElementById('submitRefleksi');

      if (form && textarea && button) {
        const spinner = button.querySelector('.spinner-border');
        const btnText = button.querySelector('.btn-text');

        form.addEventListener('submit', async (event) => {
          event.preventDefault();

          const content = textarea.value.trim();
          if (!content) {
            showActionToast('Refleksi tidak boleh kosong', 'warning');
            return;
          }

          button.disabled = true;
          spinner?.classList.remove('d-none');
          if (btnText) btnText.textContent = 'Menyimpan...';

          const formData = new FormData(form);
          formData.set('isi_refleksi', content);

          try {
            const response = await fetch(form.getAttribute('action'), {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
              },
              body: formData,
            });

            const data = await response.json().catch(() => null);

            if (!response.ok) {
              throw new Error(data?.message || 'Gagal menyimpan refleksi.');
            }

            textarea.value = '';
            showActionToast(data?.message || 'Refleksi berhasil disimpan', 'success');
            
            setTimeout(() => {
              window.location.href = '{{ route('jemaat.refleksi.index') }}';
            }, 1500);
          } catch (error) {
            showActionToast(error?.message || 'Terjadi kesalahan. Coba lagi.', 'error');
          } finally {
            button.disabled = false;
            spinner?.classList.add('d-none');
            if (btnText) btnText.textContent = 'Simpan Refleksi';
          }
        });
      }
    });
  </script>

  <!-- ================= INTERACTION BUTTONS WITH STATE MANAGEMENT ================= -->
  <script>
    document.addEventListener('DOMContentLoaded', async function() {
      const actionButtons = document.querySelectorAll('.action-btn[data-action]');
      const khotbahId = document.querySelector('[data-khotbah-id]')?.getAttribute('data-khotbah-id');

      if (!khotbahId) return;

      // ========== MODERN TOAST NOTIFICATION SYSTEM ==========
      function showActionToast(message, type = 'success', action = null) {
        // Remove existing toasts
        document.querySelectorAll('.action-toast').forEach(t => t.remove());

        // Unified color scheme untuk semua aksi
        const toastStyle = {
          gradient: 'linear-gradient(135deg, #FFD93D 0%, #FFC700 100%)',
          shadow: 'rgba(255, 217, 61, 0.4)',
          color: '#374151'
        };

        // Icon mapping
        const iconMap = {
          like: 'bi-heart-fill',
          bookmark: 'bi-bookmark-fill',
          done: 'bi-check-circle-fill',
          share: 'bi-share',
          success: 'bi-check-circle-fill',
          error: 'bi-x-circle-fill',
          warning: 'bi-exclamation-circle-fill'
        };
        
        const icon = iconMap[action] || iconMap[type] || 'bi-check';

        // Create backdrop
        const backdrop = document.createElement('div');
        backdrop.className = 'action-toast-backdrop';
        backdrop.style.cssText = `
          position: fixed;
          top: 0;
          left: 0;
          right: 0;
          bottom: 0;
          background: rgba(0, 0, 0, 0.35);
          backdrop-filter: blur(2px);
          z-index: 99998;
          animation: fadeIn 0.2s ease;
        `;
        backdrop.addEventListener('click', () => {
          toast.style.animation = 'scaleOut 0.3s ease';
          setTimeout(() => {
            toast.remove();
            backdrop.remove();
          }, 300);
        });

        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'action-toast';
        toast.style.cssText = `
          position: fixed;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          min-width: 360px;
          max-width: 480px;
          padding: 24px 28px;
          background: #FFFFFF;
          color: ${toastStyle.color};
          border-radius: 16px;
          border: 1px solid rgba(229, 231, 235, 0.8);
          box-shadow: 0 16px 48px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0, 0, 0, 0.08);
          font-weight: 600;
          font-size: 15px;
          z-index: 99999;
          display: flex;
          align-items: center;
          gap: 16px;
          animation: scaleIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
          cursor: auto;
          user-select: none;
          line-height: 1.6;
        `;

        toast.innerHTML = `
          <div style="
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, rgba(255, 217, 61, 0.2), rgba(255, 217, 61, 0.1));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
          ">
            <i class="bi ${icon}" style="font-size: 24px; color: #FFD93D;"></i>
          </div>
          <span style="flex: 1; white-space: pre-line; line-height: 1.5;">${message}</span>
          <button 
            style="
              background: rgba(255, 217, 61, 0.15);
              border: 1px solid rgba(255, 217, 61, 0.3);
              width: 28px;
              height: 28px;
              border-radius: 7px;
              cursor: pointer;
              display: flex;
              align-items: center;
              justify-content: center;
              color: #FFD93D;
              font-size: 18px;
              font-weight: bold;
              flex-shrink: 0;
              transition: all 0.2s ease;
            "
            onmouseover="this.style.background='rgba(255, 217, 61, 0.25)'; this.style.borderColor='rgba(255, 217, 61, 0.5)'"
            onmouseout="this.style.background='rgba(255, 217, 61, 0.15)'; this.style.borderColor='rgba(255, 217, 61, 0.3)'"
          >×</button>
        `;

        const closeBtn = toast.querySelector('button');
        closeBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          toast.style.animation = 'scaleOut 0.3s ease';
          setTimeout(() => {
            toast.remove();
            backdrop.remove();
          }, 300);
        });

        document.body.appendChild(backdrop);
        document.body.appendChild(toast);

        // Auto remove after 4 seconds
        setTimeout(() => {
          if (toast.parentElement && backdrop.parentElement) {
            toast.style.animation = 'scaleOut 0.3s ease';
            backdrop.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => {
              toast.remove();
              backdrop.remove();
            }, 300);
          }
        }, 4000);
      }

      // Add animations CSS
      const toastStyle = document.createElement('style');
      toastStyle.textContent = `
        @keyframes scaleIn {
          from {
            transform: translate(-50%, -50%) scale(0.8);
            opacity: 0;
          }
          to {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
          }
        }
        @keyframes scaleOut {
          from {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
          }
          to {
            transform: translate(-50%, -50%) scale(0.8);
            opacity: 0;
          }
        }
        @keyframes fadeIn {
          from {
            opacity: 0;
          }
          to {
            opacity: 1;
          }
        }
        @keyframes fadeOut {
          from {
            opacity: 1;
          }
          to {
            opacity: 0;
          }
        }
      `;
      document.head.appendChild(toastStyle);

      // Function to update button UI based on state
      function updateButtonUI(action, isActive) {
        const button = document.querySelector(`.action-btn[data-action="${action}"]`);
        if (!button) return;

        button.setAttribute('data-active', isActive.toString());
        const icon = button.querySelector('i');

        if (action === 'like') {
          icon.className = isActive ? 'bi bi-heart-fill' : 'bi bi-heart';
        } else if (action === 'bookmark') {
          icon.className = isActive ? 'bi bi-bookmark-fill' : 'bi bi-bookmark';
        } else if (action === 'done') {
          icon.className = isActive ? 'bi bi-check-circle-fill' : 'bi bi-check-circle';
        }
      }

      // Fetch initial state on page load
      try {
        const stateResponse = await fetch(`/khotbah/${khotbahId}/state`, {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        if (stateResponse.ok) {
          const stateData = await stateResponse.json();
          if (stateData.success && stateData.state) {
            updateButtonUI('like', stateData.state.liked);
            updateButtonUI('bookmark', stateData.state.saved);
            updateButtonUI('done', stateData.state.finished);
          }
        }
      } catch (error) {
        console.error('Failed to fetch initial state:', error);
      }

      // Handle button clicks
      actionButtons.forEach(button => {
        button.addEventListener('click', async function(e) {
          e.preventDefault();
          
          const action = this.getAttribute('data-action');
          let endpoint = '';

          if (action === 'like') {
            endpoint = `/khotbah/${khotbahId}/like`;
          } else if (action === 'bookmark') {
            endpoint = `/khotbah/${khotbahId}/bookmark`;
          } else if (action === 'done') {
            endpoint = `/khotbah/${khotbahId}/done`;
          }

          try {
            this.disabled = true;

            const response = await fetch(endpoint, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
              }
            });

            const data = await response.json();

            if (response.ok && data.success) {
              // Update UI dari state yang dikembalikan backend
              if (data.state) {
                updateButtonUI('like', data.state.liked);
                updateButtonUI('bookmark', data.state.saved);
                updateButtonUI('done', data.state.finished);
              }

              // Tampilkan toast notification modern dengan warna sesuai aksi
              // Untuk aksi 'done', tambahkan info compare jika ada
              // Pastikan message selalu ada dengan fallback safe value
              let toastMessage = data.message || 'Berhasil memproses aksi';
              if (action === 'done' && data.meta && data.meta.compare && data.meta.compare !== 'cancel') {
                const compareLabels = {
                  'under': 'lebih cepat',
                  'on_time': 'tepat waktu',
                  'over': 'lebih lama'
                };
                const compareLabel = compareLabels[data.meta.compare] || '';
                if (compareLabel && data.meta.duration && data.meta.estimasi) {
                  toastMessage += ` (${data.meta.duration} menit, ${compareLabel} dari estimasi ${data.meta.estimasi} menit)`;
                }
              }
              showActionToast(toastMessage, 'success', action);
            } else {
              // Tampilkan error toast
              showActionToast(data.message || 'Terjadi kesalahan.', 'error');
            }
          } catch (error) {
            let errorMsg = 'Gagal menghubungi server.';
            
            if (error instanceof SyntaxError) {
              errorMsg = 'Response tidak valid. Periksa console.';
              console.error('JSON Parse Error:', error);
            } else {
              errorMsg = error.message || 'Terjadi kesalahan network';
              console.error('Fetch Error:', error);
            }

            showActionToast(errorMsg, 'error');
          } finally {
            this.disabled = false;
          }
        });
      });
    });
  </script>

  <!-- ================= SHARE BUTTON HANDLER ================= -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const shareBtn = document.getElementById('shareBtn');
      
      if (shareBtn) {
        shareBtn.addEventListener('click', async function(e) {
          e.preventDefault();
          
          const khotbahId = this.getAttribute('data-khotbah-id');
          
          try {
            this.disabled = true;

            const response = await fetch(`/khotbah/${khotbahId}/share`, {
              method: 'GET',
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
              }
            });

            const data = await response.json();

            if (response.ok && data.success) {
              const shareData = data.data;

              // Tampilkan modal share dengan desain modern & elegan
              Swal.fire({
                title: '🔗 Bagikan Khotbah',
                html: `
                  <div style="padding: 4px 8px;">
                    <!-- Link Section -->
                    <div style="margin-bottom: 24px;">
                      <label style="display: block; font-size: 12px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 600;">
                        Link Khotbah
                      </label>
                      <div style="display: flex; gap: 8px; align-items: stretch;">
                        <input 
                          type="text" 
                          id="shareUrl" 
                          value="${shareData.share_url}" 
                          readonly 
                          style="
                            flex: 1; 
                            padding: 12px 14px; 
                            border: 1.5px solid #E5E7EB; 
                            border-radius: 10px; 
                            font-size: 13px; 
                            color: #374151;
                            background: #F9FAFB;
                            font-family: 'Segoe UI', system-ui, sans-serif;
                            transition: all 0.2s ease;
                          "
                          onfocus="this.style.borderColor='#FFD93D'; this.style.background='#FFFBF0';"
                          onblur="this.style.borderColor='#E5E7EB'; this.style.background='#F9FAFB';"
                        >
                        <button 
                          id="copyBtn" 
                          style="
                            padding: 0 18px; 
                            background: linear-gradient(135deg, #FFD93D 0%, #FFC700 100%); 
                            border: none; 
                            border-radius: 10px; 
                            cursor: pointer; 
                            font-weight: 600; 
                            color: #2D3436;
                            font-size: 13px;
                            transition: all 0.2s ease;
                            box-shadow: 0 2px 6px rgba(255, 217, 61, 0.25);
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            white-space: nowrap;
                          "
                          onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(255, 217, 61, 0.35)';"
                          onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 6px rgba(255, 217, 61, 0.25)';"
                        >
                          <i class="bi bi-clipboard" style="font-size: 14px;"></i>
                          <span>Salin</span>
                        </button>
                      </div>
                    </div>
                    
                  
                    <!-- Info Footer -->
                    <div style="
                      padding: 12px; 
                      background: linear-gradient(135deg, #EFF6FF 0%, #F0F9FF 100%); 
                      border-radius: 8px; 
                      border-left: 3px solid #60A5FA;
                      margin-top: 20px;
                    ">
                      <p style="
                        margin: 0; 
                        font-size: 12px; 
                        color: #1E40AF; 
                        display: flex; 
                        align-items: center; 
                        gap: 8px;
                        line-height: 1.5;
                      ">
                        <i class="bi bi-info-circle" style="font-size: 14px; flex-shrink: 0;"></i>
                        <span>Tautan dapat dibuka oleh siapa pun untuk membaca khotbah ini</span>
                      </p>
                    </div>
                  </div>
                `,
                showConfirmButton: false,
                showCloseButton: true,
                background: '#FFFFFF',
                width: '480px',
                padding: '24px 20px 20px',
                customClass: {
                  popup: 'share-modal-popup',
                  title: 'share-modal-title',
                  closeButton: 'share-modal-close',
                  htmlContainer: 'share-modal-content'
                },
                didOpen: () => {
                  // Add custom styles
                  const style = document.createElement('style');
                  style.textContent = `
                    .share-modal-popup {
                      border-radius: 16px !important;
                      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15) !important;
                    }
                    .share-modal-title {
                      font-size: 20px !important;
                      font-weight: 700 !important;
                      color: #1F2937 !important;
                      padding: 0 0 16px 0 !important;
                      margin: 0 !important;
                      border-bottom: 2px solid #F3F4F6 !important;
                    }
                    .share-modal-close {
                      width: 32px !important;
                      height: 32px !important;
                      border-radius: 8px !important;
                      background: #F3F4F6 !important;
                      color: #6B7280 !important;
                      font-size: 22px !important;
                      transition: all 0.2s ease !important;
                      top: 16px !important;
                      right: 16px !important;
                    }
                    .share-modal-close:hover {
                      background: #E5E7EB !important;
                      color: #374151 !important;
                      transform: rotate(90deg) !important;
                    }
                    .share-modal-content {
                      margin: 0 !important;
                      padding: 16px 0 0 0 !important;
                    }
                  `;
                  document.head.appendChild(style);

                  // Handle copy button with better feedback
                  const copyBtn = document.getElementById('copyBtn');
                  const urlInput = document.getElementById('shareUrl');
                  
                  copyBtn.addEventListener('click', function() {
                    urlInput.select();
                    navigator.clipboard.writeText(urlInput.value).then(() => {
                      // Visual feedback
                      const originalHTML = this.innerHTML;
                      this.innerHTML = '<i class="bi bi-check-circle-fill" style="font-size: 14px;"></i><span>Tersalin!</span>';
                      this.style.background = 'linear-gradient(135deg, #10B981 0%, #059669 100%)';
                      this.style.color = 'white';
                      
                      // Show success toast
                      const toast = document.createElement('div');
                      toast.style.cssText = `
                        position: fixed;
                        bottom: 24px;
                        right: 24px;
                        padding: 12px 20px;
                        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
                        color: white;
                        border-radius: 10px;
                        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
                        font-weight: 600;
                        font-size: 14px;
                        z-index: 99999;
                        animation: slideInUp 0.3s ease;
                        display: flex;
                        align-items: center;
                        gap: 8px;
                      `;
                      toast.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>Link berhasil disalin!</span>';
                      document.body.appendChild(toast);
                      
                      setTimeout(() => {
                        toast.style.animation = 'slideOutDown 0.3s ease';
                        setTimeout(() => toast.remove(), 300);
                      }, 2000);
                      
                      // Reset button after 2.5s
                      setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.style.background = 'linear-gradient(135deg, #FFD93D 0%, #FFC700 100%)';
                        this.style.color = '#2D3436';
                      }, 2500);
                    }).catch(err => {
                      console.error('Failed to copy:', err);
                      const errorToast = document.createElement('div');
                      errorToast.style.cssText = `
                        position: fixed;
                        bottom: 24px;
                        right: 24px;
                        padding: 12px 20px;
                        background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
                        color: white;
                        border-radius: 10px;
                        box-shadow: 0 4px 16px rgba(239, 68, 68, 0.3);
                        font-weight: 600;
                        font-size: 14px;
                        z-index: 99999;
                      `;
                      errorToast.innerHTML = '<i class="bi bi-x-circle-fill"></i> Gagal menyalin link';
                      document.body.appendChild(errorToast);
                      setTimeout(() => errorToast.remove(), 2500);
                    });
                  });
                  
                  // Add animations
                  const animStyle = document.createElement('style');
                  animStyle.textContent = `
                    @keyframes slideInUp {
                      from {
                        transform: translateY(100%);
                        opacity: 0;
                      }
                      to {
                        transform: translateY(0);
                        opacity: 1;
                      }
                    }
                    @keyframes slideOutDown {
                      from {
                        transform: translateY(0);
                        opacity: 1;
                      }
                      to {
                        transform: translateY(100%);
                        opacity: 0;
                      }
                    }
                  `;
                  document.head.appendChild(animStyle);
                }
              });
            } else {
              Swal.fire({
                title: 'Gagal',
                text: data.message || 'Gagal membuat link',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF6B9D',
                background: '#FDFCF6'
              });
            }
          } catch (error) {
            console.error('Share error:', error);
            Swal.fire({
              title: 'Error',
              text: 'Gagal memproses share',
              icon: 'error',
              confirmButtonText: 'OK',
              confirmButtonColor: '#FF6B9D',
              background: '#FDFCF6'
            });
          } finally {
            this.disabled = false;
          }
        });
      }

      // ========== KOMENTAR FORM HANDLER ==========
      const formKomentar = document.getElementById('formKomentar');
      if (formKomentar) {
        const inputKomentar = document.getElementById('inputKomentar');
        const charCount = document.getElementById('charCount');
        const komentarContainer = document.getElementById('komentarContainer');

        // Character counter
        inputKomentar?.addEventListener('input', () => {
          charCount.textContent = inputKomentar.value.length;
        });

        formKomentar.addEventListener('submit', async (event) => {
          event.preventDefault();

          const komentar = inputKomentar.value.trim();
          if (!komentar) {
            Toast.show('Komentar tidak boleh kosong', 'warning');
            return;
          }

          if (komentar.length < 3) {
            Toast.show('Komentar minimal 3 karakter', 'warning');
            return;
          }

          const btn = formKomentar.querySelector('button[type="submit"]');
          btn.disabled = true;

          const formData = new FormData(formKomentar);

          try {
            const response = await fetch(formKomentar.getAttribute('action'), {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
              },
              body: formData,
            });

            const data = await response.json().catch(() => null);

            if (!response.ok) {
              throw new Error(data?.message || 'Gagal mengirim komentar.');
            }

            inputKomentar.value = '';
            charCount.textContent = '0';
            Toast.show(data?.message || 'Komentar berhasil dikirim!', 'success');

            // Reload comments setelah 1 detik
            setTimeout(() => {
              location.reload();
            }, 1000);

          } catch (error) {
            console.error('Komentar error:', error);
            Toast.show(error.message || 'Gagal mengirim komentar', 'error');
          } finally {
            btn.disabled = false;
          }
        });
      }
    });
  </script>
@endpush