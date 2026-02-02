<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Light of Generation - Teman Rohani Jemaatmu</title>

    @if(file_exists(public_path('css/bootstrap.min.css')))
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #FFD93D;
            --secondary: #FF6B9D;
            --accent: #4ECDC4;
            --highlight: #FFA07A;
            --dark: #2D3436;
            --light: #F8F9FA;
            --muted: #6B7280;
            --border: #e9ecef;
            --primary-gradient: linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%);
            --secondary-gradient: linear-gradient(135deg, #FF6B9D 0%, #4ECDC4 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        a { text-decoration: none; }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* NAVIGATION - MATCH JEMAAT DESIGN */
        .navbar-light {
            background: linear-gradient(135deg, var(--primary) 0%, #FFE9A8 100%) !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            position: sticky;
            top: 0;
            z-index: 1050;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--dark) !important;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #fff, #FFF6CC);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
            flex-shrink: 0;
            overflow: hidden;
        }

        .brand-logo img {
            width: 26px;
            height: 26px;
            object-fit: contain;
        }

        .brand-text { 
            letter-spacing: 0.01em;
            font-weight: 800;
        }

        /* Fix navbar-toggler icon styling */
        .navbar-toggler {
            border: none !important;
            outline: none !important;
        }

        .navbar-toggler:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%232D3436' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 100%;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, rgba(255, 217, 61, 0.16) 0%, rgba(255, 160, 122, 0.16) 40%, rgba(78, 205, 196, 0.12) 100%);
            border-bottom: 1px solid var(--border);
            padding: 70px 0 84px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -12%;
            width: 440px;
            height: 440px;
            border-radius: 50%;
            background: rgba(255, 217, 61, 0.08);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 760px;
            margin: 0 auto;
        }

        .hero-subtitle {
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.85rem;
            margin-bottom: 12px;
        }

        .hero-title {
            font-size: 2.75rem;
            font-weight: 900;
            margin-bottom: 12px;
            line-height: 1.1;
        }

        .hero-tagline {
            font-size: 1.15rem;
            color: #4b5563;
            margin-bottom: 10px;
            line-height: 1.55;
        }

        .hero-description {
            color: var(--muted);
            font-size: 1rem;
            margin: 0 auto;
            line-height: 1.7;
            max-width: 720px;
        }

        /* STATS SECTION */
        .stats-section {
            padding: 60px 0;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            font-size: 1.9rem;
            font-weight: 900;
            text-align: center;
            margin-bottom: 10px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--muted);
            margin-bottom: 44px;
            font-size: 1rem;
        }

        .stat-box {
            text-align: center;
            padding: 30px 22px;
            background: var(--light);
            border-radius: 18px;
            border: 1px solid var(--border);
            transition: all 0.2s ease;
            height: 100%;
        }

        .stat-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            background: var(--secondary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--dark);
            font-weight: 800;
            font-size: 1rem;
            margin-bottom: 4px;
        }

        .stat-desc { color: var(--muted); font-size: 0.9rem; }

        /* CONTENT SECTION */
        .content-section { padding: 60px 0; }

        .content-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 14px;
        }

        .content-title { font-size: 1.6rem; font-weight: 900; }

        .view-all-btn {
            color: #E4A300;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: gap 0.2s ease, transform 0.2s ease;
        }

        .view-all-btn:hover { gap: 10px; transform: translateY(-1px); }

        /* CTA BUTTONS */
        .btn-primary-solid {
            background: var(--primary-gradient);
            color: var(--dark);
            border: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.96rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
            box-shadow: 0 10px 24px rgba(255, 217, 61, 0.30);
        }

        .btn-primary-solid:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(255, 217, 61, 0.40);
            color: var(--dark);
            filter: saturate(1.05);
        }

        .btn-primary-ghost {
            background: rgba(255, 217, 61, 0.12);
            color: var(--dark);
            border: 2px solid rgba(255, 217, 61, 0.8);
            padding: 11px 24px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.96rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
            box-shadow: 0 8px 18px rgba(255, 217, 61, 0.20);
        }

        .btn-primary-ghost:hover {
            background: var(--primary-gradient);
            color: var(--dark);
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(255, 217, 61, 0.35);
        }

        /* KHOTBAH CARD */
        .khotbah-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 20px 18px;
            color: inherit;
            display: block;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
            height: 100%;
        }

        .khotbah-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
            border-color: rgba(255, 217, 61, 0.85);
        }

        .khotbah-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .khotbah-meta {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .khotbah-preacher { font-weight: 700; color: var(--dark); }
        .khotbah-date { font-size: 0.85rem; }

        .khotbah-summary {
            color: #4b5563;
            font-size: 0.93rem;
            line-height: 1.6;
            margin: 0;
            padding-top: 10px;
            border-top: 1px solid rgba(233, 236, 239, 0.9);
        }

        /* KESAKSIAN CARD */
        .kesaksian-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            display: block;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
            color: inherit;
            height: 100%;
        }

        .kesaksian-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
            border-color: rgba(255, 107, 157, 0.65);
        }

        .kesaksian-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .kesaksian-author {
            color: var(--muted);
            font-size: 0.92rem;
            margin-bottom: 10px;
        }

        .kesaksian-excerpt {
            color: #4b5563;
            font-size: 0.93rem;
            line-height: 1.6;
            margin: 0;
        }

        /* CTA SECTION */
        .cta-section {
            background: linear-gradient(135deg, rgba(255, 217, 61, 0.14) 0%, rgba(78, 205, 196, 0.10) 100%);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 60px 0;
            text-align: center;
        }

        .cta-headline { font-size: 1.95rem; font-weight: 900; margin-bottom: 12px; }
        .cta-description {
            color: var(--muted);
            font-size: 1rem;
            margin-bottom: 28px;
            max-width: 640px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* FOOTER */
        .footer {
            background: var(--dark);
            color: #fff;
            padding: 40px 0 20px;
            text-align: center;
        }

        .footer-brand { font-weight: 900; font-size: 1.2rem; margin-bottom: 8px; }
        .footer-text { color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; margin-bottom: 20px; }
        .footer-copy {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero { padding: 46px 0 58px; }
            .hero-title { font-size: 2rem; }
            .hero-tagline { font-size: 1.05rem; }
            .hero-description { font-size: 0.95rem; }

            .content-section { padding: 46px 0; }
            .content-title { font-size: 1.35rem; width: 100%; }
            .view-all-btn { width: 100%; justify-content: center; }

            .cta-section { padding: 46px 0; }
            .cta-headline { font-size: 1.6rem; }

            .cta-actions .btn-primary-solid,
            .cta-actions .btn-primary-ghost { width: 100%; justify-content: center; }
        }

        @media (max-width: 576px) {
            .hero-title { font-size: 1.8rem; }
            .navbar-brand { font-size: 1rem; }
            .brand-logo { height: 34px; width: 34px; }
        }
    </style>
</head>

<body>
@php
    // ===== LOGO HELPER: Check file, cache bust, fallback =====
    $logoPath = 'images/Logo_LG.png';
    $logoAbsPath = public_path($logoPath);
    $logoExists = file_exists($logoAbsPath);
    $logoUrl = $logoExists ? asset($logoPath) . '?v=' . filemtime($logoAbsPath) : null;

    // ===== Masking author name =====
    $maskName = function (?string $name) {
        $name = trim((string) $name);
        if ($name === '') return 'Anonim';
        $len = mb_strlen($name);
        if ($len <= 2) return mb_substr($name, 0, 1) . '*';
        if ($len <= 4) return mb_substr($name, 0, 1) . str_repeat('*', $len - 2) . mb_substr($name, -1);
        return mb_substr($name, 0, 2) . str_repeat('*', $len - 3) . mb_substr($name, -1);
    };
@endphp

<!-- NAVBAR - MATCH JEMAAT DESIGN -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('landing') }}">
            <div class="brand-logo">
                @if($logoExists)
                    <img
                        src="{{ $logoUrl }}"
                        alt="Light of Generation"
                        loading="lazy"
                        decoding="async"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';"
                    />
                    <i class="bi bi-lightbulb-fill" style="font-size:20px;color:#F4C430;display:none;"></i>
                @else
                    <i class="bi bi-lightbulb-fill" style="font-size:20px;color:#F4C430;"></i>
                @endif
            </div>
            <span class="brand-text">Light of Generation</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav-empty"
            aria-controls="nav-empty" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav-empty"></div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <p class="hero-subtitle">Sambut Terang Iman</p>
            <h1 class="hero-title">Light of Generation</h1>
            <p class="hero-tagline">Menjadi terang bagi generasi ini melalui Firman dan kesaksian</p>
            <p class="hero-description">
                Jelajahi khotbah rohani yang membangkitkan semangat, baca kesaksian iman dari sesama jemaat,
                dan tumbuh bersama dalam komunitas Kristen modern yang terbuka dan hangat.
            </p>
        </div>
    </div>
</section>

<!-- STATS SECTION -->
<section class="stats-section">
    <div class="container">
        <h2 class="section-title">Bergabunglah dengan Komunitas Kami</h2>
        <p class="section-subtitle">Sumber inspirasi dan pertumbuhan rohani bersama</p>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="stat-box">
                    <div class="stat-number">{{ $totalKhotbah ?? 0 }}</div>
                    <div class="stat-label">Khotbah Tersedia</div>
                    <div class="stat-desc">Firman Tuhan yang membangkitkan iman</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="stat-box">
                    <div class="stat-number">{{ $totalKesaksian ?? 0 }}</div>
                    <div class="stat-label">Kesaksian Jemaat</div>
                    <div class="stat-desc">Kisah iman yang menginspirasi sesama</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="stat-box">
                    <div class="stat-number">{{ $totalJemaat ?? 0 }}</div>
                    <div class="stat-label">Jemaat Terdaftar</div>
                    <div class="stat-desc">Bertumbuh bersama komunitas LG</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-headline">Mulai perjalanan imanmu hari ini</h2>
        <p class="cta-description">
            Masuk atau daftar untuk mengakses khotbah lengkap, berbagi kesaksian, dan terhubung dengan jemaat lainnya.
        </p>
        <div class="cta-actions">
            <a href="{{ route('login') }}" class="btn-primary-solid">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </a>
            <a href="{{ route('register') }}" class="btn-primary-ghost">
                <i class="bi bi-person-plus"></i> Daftar
            </a>
        </div>
    </div>
</section>

<!-- KHOTBAH SECTION -->
<section class="content-section" id="khotbah-section">
    <div class="container">
        <div class="content-header">
            <h2 class="content-title">Khotbah Terbaru</h2>
            <a href="{{ route('khotbah.index') }}" class="view-all-btn" data-auth-required="1">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse(($latestKhotbah ?? []) as $k)
                @php
                    $summaryRaw = $k->ringkasan_final
                        ?? $k->ringkasan_awal
                        ?? $k->pesan_utama
                        ?? '';
                @endphp
                <div class="col-lg-4 col-md-6 col-12">
                    <a href="{{ route('khotbah.guest-show', $k) }}" class="khotbah-card">
                        <h3 class="khotbah-title">{{ $k->judul }}</h3>

                        <div class="khotbah-meta">
                            <span class="khotbah-preacher">{{ $k->nama_pengkhotbah_display }}</span>
                            <span class="khotbah-date">
                                {{ $k->tanggal_khotbah ? $k->tanggal_khotbah->format('d M Y') : '' }}
                            </span>
                        </div>

                        <p class="khotbah-summary line-clamp-2">
                            {{ \Illuminate\Support\Str::limit(trim($summaryRaw), 140) }}
                        </p>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-book" style="font-size: 3rem; color: var(--border);"></i>
                    <p class="mt-3" style="color: var(--muted);">Belum ada khotbah. Nantikan segera!</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- KESAKSIAN TERBARU SECTION -->
<section class="content-section">
    <div class="container">
        <div class="content-header">
            <h2 class="content-title">Kesaksian Terbaru</h2>
            <a href="{{ route('kesaksian.index') }}" class="view-all-btn" data-auth-required="1">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse(($latestKesaksian ?? []) as $s)
                <div class="col-lg-4 col-md-6 col-12">
                    <a href="{{ route('kesaksian.guest-show', $s) }}" class="kesaksian-card">
                        <h3 class="kesaksian-title">{{ $s->judul ?? 'Kesaksian' }}</h3>
                        <p class="kesaksian-author">— {{ \App\Helpers\AuthorDisplayHelper::displayAuthorPublic($s) }}</p>
                        <p class="kesaksian-excerpt line-clamp-2">
                            {{ $s->excerpt }}
                        </p>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-chat-heart" style="font-size: 3rem; color: var(--border);"></i>
                    <p class="mt-3" style="color: var(--muted);">
                        Belum ada kesaksian. Jadilah yang pertama setelah login!
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <p class="footer-brand">Light of Generation</p>
        <p class="footer-text">Menjadi terang bagi generasi ini melalui Firman dan kesaksian</p>
        <p class="footer-copy">&copy; 2026 Light of Generation. Semua hak dilindungi.</p>
    </div>
</footer>

@if(file_exists(public_path('js/bootstrap.bundle.min.js')))
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
@else
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const authRequiredElements = document.querySelectorAll('[data-auth-required="1"]');

        authRequiredElements.forEach(el => {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                Swal.fire({
                    title: 'Harap Login Terlebih Dahulu',
                    text: 'Silakan masuk atau daftar untuk melihat semua khotbah/kesaksian.',
                    icon: 'warning',
                    showConfirmButton: true,
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: 'Masuk',
                    cancelButtonText: 'Daftar',
                    denyButtonText: 'Nanti saja',
                    confirmButtonColor: '#FFD93D',
                    cancelButtonColor: '#6c757d',
                    denyButtonColor: '#adb5bd',
                    allowOutsideClick: false,
                    allowEscapeKey: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route('login') }}';
                    } else if (result.isDismissed && result.dismiss === Swal.DismissReason.cancel) {
                        window.location.href = '{{ route('register') }}';
                    }
                    // deny => do nothing
                });
            }, { passive: false });
        });
    });
</script>
</body>
</html>
