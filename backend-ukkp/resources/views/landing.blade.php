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
            --purple: #6C5CE7;
            --dark: #2D3436;
            --light: #F8F9FA;
            --muted: #6B7280;
            --border: #e9ecef;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        /* NAVIGATION */
        .navbar-light {
            background: #fff !important;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--dark) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand .brand-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 0.9rem;
        }

        .nav-link {
            color: var(--dark) !important;
            font-weight: 600;
            margin: 0 8px;
        }

        .nav-link:hover {
            color: var(--primary) !important;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, rgba(255, 217, 61, 0.15) 0%, rgba(78, 205, 196, 0.1) 100%);
            border-bottom: 1px solid var(--border);
            padding: 60px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255, 217, 61, 0.08);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
        }

        .hero-subtitle {
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .hero-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .hero-tagline {
            font-size: 1.25rem;
            color: #4b5563;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .hero-description {
            color: var(--muted);
            font-size: 1rem;
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .hero-cta {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary-solid {
            background: linear-gradient(135deg, var(--primary) 0%, #F8C440 100%);
            color: var(--dark);
            border: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 10px 24px rgba(255, 217, 61, 0.3);
        }

        .btn-primary-solid:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(255, 217, 61, 0.4);
            color: var(--dark);
            text-decoration: none;
        }

        .btn-outline-dark {
            background: transparent;
            color: var(--dark);
            border: 2px solid var(--border);
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }

        .btn-outline-dark:hover {
            border-color: var(--dark);
            background: var(--dark);
            color: #fff;
            text-decoration: none;
        }

        /* STATS SECTION */
        .stats-section {
            padding: 60px 0;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 10px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--muted);
            margin-bottom: 48px;
            font-size: 1rem;
        }

        .stat-box {
            text-align: center;
            padding: 32px 24px;
            background: var(--light);
            border-radius: 16px;
            border: 1px solid var(--border);
            transition: all 0.2s ease;
        }

        .stat-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--dark);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 4px;
        }

        .stat-desc {
            color: var(--muted);
            font-size: 0.9rem;
        }

        /* CONTENT SECTION */
        .content-section {
            padding: 60px 0;
        }

        .content-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 36px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .content-title {
            font-size: 1.6rem;
            font-weight: 800;
        }

        .view-all-btn {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: gap 0.2s ease;
        }

        .view-all-btn:hover {
            gap: 10px;
        }

        /* KHOTBAH CARD */
        .khotbah-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .khotbah-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            border-color: var(--primary);
        }

        .khotbah-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .khotbah-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.9rem;
            color: var(--muted);
        }

        .khotbah-preacher {
            font-weight: 600;
            color: var(--dark);
        }

        .khotbah-date {
            font-size: 0.85rem;
        }

        /* KESAKSIAN CARD */
        .kesaksian-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            display: block;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .kesaksian-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            border-color: var(--secondary);
        }

        .kesaksian-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .kesaksian-author {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .kesaksian-cta {
            color: var(--secondary);
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* CTA SECTION */
        .cta-section {
            background: linear-gradient(135deg, rgba(108, 92, 231, 0.15) 0%, rgba(78, 205, 196, 0.1) 100%);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 60px 0;
            text-align: center;
            margin-bottom: 60px;
        }

        .cta-headline {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .cta-description {
            color: var(--muted);
            font-size: 1rem;
            margin-bottom: 32px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* FOOTER */
        .footer {
            background: var(--dark);
            color: #fff;
            padding: 40px 0 20px;
            text-align: center;
        }

        .footer-brand {
            font-weight: 800;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .footer-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .footer-copy {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero {
                padding: 40px 0 60px;
            }

            .hero-title {
                font-size: 2rem;
            }

            .hero-tagline {
                font-size: 1.1rem;
            }

            .hero-cta {
                flex-direction: column;
                align-items: center;
            }

            .btn-primary-solid,
            .btn-outline-dark {
                width: 100%;
            }

            .section-title {
                font-size: 1.4rem;
            }

            .stat-box {
                padding: 24px 16px;
            }

            .stat-number {
                font-size: 2rem;
            }

            .content-section {
                padding: 40px 0;
            }

            .content-header {
                margin-bottom: 24px;
            }

            .content-title {
                font-size: 1.3rem;
                width: 100%;
            }

            .view-all-btn {
                width: 100%;
                justify-content: center;
            }

            .cta-section {
                padding: 40px 0;
            }

            .cta-headline {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.6rem;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}">
                <span class="brand-icon">✨</span>
                Light of Generation
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        @if(Auth::check())
                            <a class="nav-link" href="{{ route('jemaat.dashboard') }}">Dashboard</a>
                        @else
                            <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        @endif
                    </li>
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}" style="background: linear-gradient(135deg, #FFD93D 0%, #F39C12 100%); color: #2D3436; padding: 0.5rem 1.25rem; border-radius: 8px; margin-left: 8px;">
                            Daftar
                        </a>
                    </li>
                    @endguest
                </ul>
            </div>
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
                <div class="hero-cta">
                    <a href="{{ route('login') }}" class="btn-primary-solid">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk Jemaat
                    </a>
                    <a href="#khotbah-section" class="btn-outline-dark">
                        <i class="bi bi-book"></i> Lihat Khotbah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="stats-section">
        <div class="container">
            <h2 class="section-title">Bergabunglah dengan Komunitas Kami</h2>
            <p class="section-subtitle">Sumber inspirasi dan pertumbuhan rohani bersama</p>
            <div class="row g-4">
                <div class="col-md-4 col-sm-6">
                    <div class="stat-box">
                        <div class="stat-number">{{ $totalKhotbah ?? 0 }}</div>
                        <div class="stat-label">Khotbah Tersedia</div>
                        <div class="stat-desc">Firman Tuhan yang membangkitkan iman</div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="stat-box">
                        <div class="stat-number">{{ $totalKesaksian ?? 0 }}</div>
                        <div class="stat-label">Kesaksian Jemaat</div>
                        <div class="stat-desc">Kisah iman yang menginspirasi sesama</div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="stat-box">
                        <div class="stat-number">{{ $totalJemaat ?? 0 }}</div>
                        <div class="stat-label">Jemaat Aktif</div>
                        <div class="stat-desc">Komunitas yang bertumbuh dan saling dukung</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KHOTBAH SECTION -->
    <section class="content-section" id="khotbah-section">
        <div class="container">
            <div class="content-header">
                <h2 class="content-title">Khotbah Terbaru</h2>
                <a href="{{ route('khotbah.index') }}" class="view-all-btn">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row g-4">
                @forelse(($latestKhotbah ?? []) as $k)
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ route('khotbah.show', $k) }}" class="khotbah-card">
                            <h3 class="khotbah-title">{{ $k->judul }}</h3>
                            <div class="khotbah-meta">
                                <span class="khotbah-preacher">{{ $k->nama_pengkhotbah }}</span>
                                <span class="khotbah-date">{{ $k->tanggal_khotbah ? $k->tanggal_khotbah->format('d M Y') : '' }}</span>
                            </div>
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

    <!-- KESAKSIAN SECTION -->
    <section class="content-section">
        <div class="container">
            <div class="content-header">
                <h2 class="content-title">Kesaksian Pilihan</h2>
                <a href="{{ route('kesaksian.index') }}" class="view-all-btn">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row g-4">
                @forelse(($popularKesaksian ?? []) as $s)
                    <div class="col-lg-4 col-md-6">
                        <div class="kesaksian-card">
                            <h3 class="kesaksian-title">{{ $s->judul ?? 'Kesaksian' }}</h3>
                            <p class="kesaksian-author">— {{ $s->user->nama ?? 'Anonim' }}</p>
                            <a href="{{ route('login') }}" class="kesaksian-cta">
                                <i class="bi bi-heart"></i> Login untuk interaksi
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-heart" style="font-size: 3rem; color: var(--border);"></i>
                        <p class="mt-3" style="color: var(--muted);">Belum ada kesaksian. Jadilah yang pertama setelah login!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA LOGIN SECTION -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-headline">Siap bertumbuh lebih dalam?</h2>
            <p class="cta-description">
                Masuk sebagai jemaat untuk berjalan bersama dalam iman, bagikan kesaksian,
                dan terhubung dengan komunitas rohani yang mendukung.
            </p>
            <a href="{{ route('login') }}" class="btn-primary-solid">
                <i class="bi bi-box-arrow-in-right"></i> Masuk Jemaat
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p class="footer-brand">Light of Generation</p>
            <p class="footer-text">Menjadi terang bagi generasi ini melalui Firman dan kesaksian</p>
            <p class="footer-copy">&copy; 2024 Light of Generation. Semua hak dilindungi.</p>
        </div>
    </footer>

    @if(file_exists(public_path('js/bootstrap.bundle.min.js')))
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @else
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @endif
</body>
</html>
