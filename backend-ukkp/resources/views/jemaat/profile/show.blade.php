@extends('layouts.jemaat')

@section('title', 'Profile')

@section('content')
<div class="row">
    <!-- Biodata Section -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;font-weight:600;">
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>
                <h4 class="mb-1">{{ $user->nama }}</h4>
                <p class="text-muted mb-3">
                    <small>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-person-badge" viewBox="0 0 16 16">
                            <path d="M6.5 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                            <path d="M4.5 0A2.5 2.5 0 0 0 2 2.5V14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2.5A2.5 2.5 0 0 0 11.5 0zM3 2.5A1.5 1.5 0 0 1 4.5 1h7A1.5 1.5 0 0 1 13 2.5v10.795a4.2 4.2 0 0 0-.776-.492C11.392 12.387 10.063 12 8 12s-3.392.387-4.224.803a4.2 4.2 0 0 0-.776.492z"/>
                        </svg>
                        {{ ucfirst($user->role) }}
                    </small>
                </p>

                <div class="text-start mt-4">
                    <div class="mb-3">
                        <label class="text-muted small">Username</label>
                            <p class="mb-0 fw-medium">{{ $user->username ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Email</label>
                            <p class="mb-0 fw-medium">{{ $user->email ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">No. Telepon</label>
                        <p class="mb-0 fw-medium">{{ $user->no_telp ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Bergabung</label>
                            <p class="mb-0 fw-medium">
                                @if($user->tanggal_join)
                                    {{ \Carbon\Carbon::parse($user->tanggal_join)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </p>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                            <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                        </svg>
                        Edit Profile
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <h6 class="card-title mb-3">Statistik Aktivitas</h6>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Khotbah Disukai</span>
                    <span class="badge bg-primary">{{ $stats['total_khotbah_disukai'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Khotbah Bookmark</span>
                    <span class="badge bg-info">{{ $stats['total_khotbah_bookmark'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Khotbah Selesai</span>
                    <span class="badge bg-success">{{ $stats['total_khotbah_selesai'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Refleksi Ditulis</span>
                    <span class="badge bg-secondary">{{ $stats['total_refleksi'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Kesaksian Ditulis</span>
                    <span class="badge bg-warning text-dark">{{ $stats['total_kesaksian_ditulis'] }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Kesaksian Disukai</span>
                    <span class="badge bg-danger">{{ $stats['total_kesaksian_disukai'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Sections -->
    <div class="col-lg-8">
        <!-- Khotbah Tabs -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <ul class="nav nav-tabs card-header-tabs" id="khotbahTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="liked-khotbah-tab" data-bs-toggle="tab" data-bs-target="#liked-khotbah" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-heart-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                            </svg>
                            Disukai ({{ $stats['total_khotbah_disukai'] }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bookmark-khotbah-tab" data-bs-toggle="tab" data-bs-target="#bookmark-khotbah" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bookmark-fill" viewBox="0 0 16 16">
                                <path d="M2 2v13.5a.5.5 0 0 0 .74.439L8 13.069l5.26 2.87A.5.5 0 0 0 14 15.5V2a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2"/>
                            </svg>
                            Bookmark ({{ $stats['total_khotbah_bookmark'] }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="done-khotbah-tab" data-bs-toggle="tab" data-bs-target="#done-khotbah" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg>
                            Selesai ({{ $stats['total_khotbah_selesai'] }})
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="khotbahTabsContent">
                    <!-- Liked Khotbah -->
                    <div class="tab-pane fade show active" id="liked-khotbah" role="tabpanel">
                        @forelse(($user->likeKhotbahs ?? collect()) as $like)
                            <div class="border-bottom pb-3 mb-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('khotbah.show', $like->khotbah->id_khotbah) }}" class="text-decoration-none text-dark">
                                        {{ $like->khotbah->judul }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
                                        <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"/>
                                        <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
                                    </svg>
                                    Disukai {{ $like->created_at->diffForHumans() }}
                                </small>
                                @if(($like->khotbah->topiks ?? collect())->isNotEmpty())
                                    <div class="mt-2">
                                        @foreach($like->khotbah->topiks->take(3) as $topik)
                                            <span class="badge bg-light text-dark me-1">{{ $topik->nama_topik }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada khotbah yang disukai</p>
                        @endforelse
                    </div>

                    <!-- Bookmark Khotbah -->
                    <div class="tab-pane fade" id="bookmark-khotbah" role="tabpanel">
                        @forelse(($user->bookmarkKhotbahs ?? collect()) as $bookmark)
                            <div class="border-bottom pb-3 mb-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('khotbah.show', $bookmark->khotbah->id_khotbah) }}" class="text-decoration-none text-dark">
                                        {{ $bookmark->khotbah->judul }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
                                        <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"/>
                                        <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
                                    </svg>
                                    Disimpan {{ $bookmark->created_at->diffForHumans() }}
                                </small>
                                @if(($bookmark->khotbah->topiks ?? collect())->isNotEmpty())
                                    <div class="mt-2">
                                        @foreach($bookmark->khotbah->topiks->take(3) as $topik)
                                            <span class="badge bg-light text-dark me-1">{{ $topik->nama_topik }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada khotbah yang di-bookmark</p>
                        @endforelse
                    </div>

                    <!-- Done Khotbah -->
                    <div class="tab-pane fade" id="done-khotbah" role="tabpanel">
                        @forelse(($user->doneKhotbahs ?? collect()) as $done)
                            <div class="border-bottom pb-3 mb-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('khotbah.show', $done->khotbah->id_khotbah) }}" class="text-decoration-none text-dark">
                                        {{ $done->khotbah->judul }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
                                        <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"/>
                                        <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
                                    </svg>
                                    Selesai {{ optional($done->selesai ?? $done->mulai)->diffForHumans() ?? 'baru saja' }}
                                </small>
                                @if(($done->khotbah->topiks ?? collect())->isNotEmpty())
                                    <div class="mt-2">
                                        @foreach($done->khotbah->topiks->take(3) as $topik)
                                            <span class="badge bg-light text-dark me-1">{{ $topik->nama_topik }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada khotbah yang diselesaikan</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Kesaksian Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <ul class="nav nav-tabs card-header-tabs" id="kesaksianTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="my-kesaksian-tab" data-bs-toggle="tab" data-bs-target="#my-kesaksian" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/>
                            </svg>
                            Kesaksian Saya ({{ $stats['total_kesaksian_ditulis'] }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="liked-kesaksian-tab" data-bs-toggle="tab" data-bs-target="#liked-kesaksian" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-heart-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
                            </svg>
                            Disukai ({{ $stats['total_kesaksian_disukai'] }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reported-kesaksian-tab" data-bs-toggle="tab" data-bs-target="#reported-kesaksian" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-flag-fill" viewBox="0 0 16 16">
                                <path d="M14.778.085A.5.5 0 0 1 15 .5V8a.5.5 0 0 1-.314.464L14.5 8l.186.464-.003.001-.006.003-.023.009a12 12 0 0 1-.397.15c-.264.095-.631.223-1.047.35-.816.252-1.879.523-2.71.523-.847 0-1.548-.28-2.158-.525l-.028-.01C7.68 8.71 7.14 8.5 6.5 8.5c-.7 0-1.638.23-2.437.477A20 20 0 0 0 3 9.342V15.5a.5.5 0 0 1-1 0V.5a.5.5 0 0 1 1 0v.282c.226-.079.496-.17.79-.26C4.606.272 5.67 0 6.5 0c.84 0 1.524.277 2.121.519l.043.018C9.286.788 9.828 1 10.5 1c.7 0 1.638-.23 2.437-.477a20 20 0 0 0 1.349-.476l.019-.007.004-.002h.001"/>
                            </svg>
                            Dilaporkan ({{ $stats['total_kesaksian_dilaporkan'] }})
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="kesaksianTabsContent">
                    <!-- My Kesaksian -->
                    <div class="tab-pane fade show active" id="my-kesaksian" role="tabpanel">
                        @forelse(($user->kesaksians ?? collect()) as $kesaksian)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <a href="{{ route('kesaksian.show', $kesaksian->id_kesaksian) }}" class="text-decoration-none text-dark">
                                                {{ Str::limit($kesaksian->isi_kesaksian, 100) }}
                                            </a>
                                        </h6>
                                        <small class="text-muted">
                                            <span class="badge bg-light text-dark">{{ $kesaksian->kategoriKesaksian->nama_kategori ?? '-' }}</span>
                                            <span class="badge bg-{{ $kesaksian->statusKesaksian->nama_status == 'Disetujui' ? 'success' : 'warning' }}">
                                                {{ $kesaksian->statusKesaksian->nama_status ?? '-' }}
                                            </span>
                                            • {{ $kesaksian->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada kesaksian yang ditulis</p>
                        @endforelse
                    </div>

                    <!-- Liked Kesaksian -->
                    <div class="tab-pane fade" id="liked-kesaksian" role="tabpanel">
                        @forelse(($user->likeKesaksians ?? collect()) as $like)
                            <div class="border-bottom pb-3 mb-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('kesaksian.show', $like->kesaksian->id_kesaksian) }}" class="text-decoration-none text-dark">
                                        {{ Str::limit($like->kesaksian->isi_kesaksian, 100) }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <span class="badge bg-light text-dark">{{ $like->kesaksian->kategoriKesaksian->nama_kategori ?? '-' }}</span>
                                    • Oleh {{ $like->kesaksian->user->nama ?? 'Anonim' }}
                                    • {{ $like->created_at->diffForHumans() }}
                                </small>
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada kesaksian yang disukai</p>
                        @endforelse
                    </div>

                    <!-- Reported Kesaksian -->
                    <div class="tab-pane fade" id="reported-kesaksian" role="tabpanel">
                        @forelse(($user->laporanKesaksians ?? collect()) as $laporan)
                            <div class="border-bottom pb-3 mb-3">
                                <h6 class="mb-1">
                                    {{ Str::limit($laporan->kesaksian->isi_kesaksian, 100) }}
                                </h6>
                                <small class="text-muted">
                                    <span class="badge bg-danger">{{ $laporan->report }}</span>
                                    • {{ $laporan->created_at->diffForHumans() }}
                                </small>
                                @if($laporan->komentar)
                                    <p class="mt-2 mb-0 text-muted small">
                                        <em>"{{ $laporan->komentar }}"</em>
                                    </p>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada kesaksian yang dilaporkan</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ $user->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_telp" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" value="{{ $user->no_telp }}">
                    </div>
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Lama (kosongkan jika tidak ingin mengubah password)</label>
                        <input type="password" class="form-control" id="current_password" name="current_password">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Show toast notifications
    @if(session('success'))
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 p-3';
        toast.style.zIndex = '11';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <strong class="me-auto">Berhasil</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    @endif

    @if(session('error'))
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 p-3';
        toast.style.zIndex = '11';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header bg-danger text-white">
                    <strong class="me-auto">Error</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    @endif
</script>
@endpush
