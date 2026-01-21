@extends('layouts.jemaat')

@section('title', 'Profile')

@section('content')
<!-- Page Header -->
<div class="profile-header">
    <div class="profile-header-icon">
        <span>👤</span>
    </div>
    <div>
        <h2>Profile Saya</h2>
        <p>Kelola informasi profil dan aktivitas Anda</p>
    </div>
</div>

<div class="row g-4">
    <!-- Biodata Section -->
    <div class="col-lg-4">
        <div class="biodata-card position-relative">
            <div class="biodata-header">
                <div class="position-relative d-inline-block">
                    <div class="user-avatar">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </div>
                    <div class="user-badge-wrapper">
                        <i class="bi bi-check-lg" style="font-size:0.95rem;"></i>
                    </div>
                </div>
            </div>
            
            <div class="card-body px-4">
                <!-- Name & Role -->
                <div class="text-center mb-4 mt-3">
                    <h4 class="fw-bold mb-2">{{ $user->nama }}</h4>
                    <span class="user-role-badge">
                        <i class="bi bi-person-badge me-1"></i>
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-top:1px solid var(--jemaat-border-soft);">

                <!-- User Info -->
                <div class="mb-4">
                    <div class="user-info-item">
                        <div class="user-info-icon username">
                            <i class="bi bi-person"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="user-info-label">Username</small>
                            <p class="user-info-value">{{ $user->username ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="user-info-item">
                        <div class="user-info-icon email">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="user-info-label">Email</small>
                            <p class="user-info-value" style="word-break: break-word;">{{ $user->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="user-info-item">
                        <div class="user-info-icon phone">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="user-info-label">No. Telepon</small>
                            <p class="user-info-value">{{ $user->no_telp ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="user-info-item">
                        <div class="user-info-icon date">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="user-info-label">Bergabung</small>
                            <p class="user-info-value">
                                @if($user->tanggal_join)
                                    {{ \Carbon\Carbon::parse($user->tanggal_join)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-ukkp w-100" data-bs-toggle="modal" data-bs-target="#editProfileModal" style="border-radius:var(--jemaat-radius-md); padding:12px; font-weight:600;">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Profile
                </button>
            </div>
        </div>
    </div>

    <!-- Activity Sections -->
    <div class="col-lg-8">
        <!-- Khotbah Section -->
        <div class="activity-card">
            <div class="card-body p-4">
                <!-- Section Header -->
                <div class="activity-header p-0 mb-4">
                    <div class="activity-icon">
                        <i class="bi bi-mic-fill"></i>
                    </div>
                    <div>
                        <h5 class="activity-title">Aktivitas Khotbah</h5>
                        <small class="activity-subtitle">Riwayat interaksi dengan khotbah</small>
                    </div>
                </div>

                <!-- Tabs -->
                <ul class="nav nav-pills mb-4" id="khotbahTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="liked-khotbah-tab" data-bs-toggle="tab" data-bs-target="#liked-khotbah" type="button">
                            <i class="bi bi-heart-fill me-1"></i>
                            Disukai
                            <span class="badge bg-white text-dark ms-1">{{ $stats['total_khotbah_disukai'] }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="bookmark-khotbah-tab" data-bs-toggle="tab" data-bs-target="#bookmark-khotbah" type="button">
                            <i class="bi bi-bookmark-fill me-1"></i>
                            Bookmark
                            <span class="badge bg-white text-dark ms-1">{{ $stats['total_khotbah_bookmark'] }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="done-khotbah-tab" data-bs-toggle="tab" data-bs-target="#done-khotbah" type="button">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Selesai
                            <span class="badge bg-white text-dark ms-1">{{ $stats['total_khotbah_selesai'] }}</span>
                        </button>
                    </li>
                </ul>
                <!-- Tab Content -->
                <div class="tab-content" id="khotbahTabsContent">
                    <!-- Liked Khotbah -->
                    <div class="tab-pane fade show active" id="liked-khotbah" role="tabpanel">
                        @forelse(($user->likeKhotbahs ?? collect()) as $like)
                            <div class="item-card">
                                <a href="{{ route('khotbah.show', $like->khotbah->id_khotbah) }}">
                                    <h6>{{ $like->khotbah->judul }}</h6>
                                </a>
                                <div class="d-flex align-items-center text-muted small mb-2">
                                    <i class="bi bi-clock me-1"></i>
                                    <span>{{ $like->created_at->diffForHumans() }}</span>
                                </div>
                                @if(($like->khotbah->topiks ?? collect())->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($like->khotbah->topiks->take(3) as $topik)
                                            <span class="badge bg-light text-dark">{{ $topik->nama_topik }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="bi bi-heart"></i>
                                <p>Belum ada khotbah yang disukai</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Bookmark Khotbah -->
                    <div class="tab-pane fade" id="bookmark-khotbah" role="tabpanel">
                        @forelse(($user->bookmarkKhotbahs ?? collect()) as $bookmark)
                            <div class="item-card">
                                <a href="{{ route('khotbah.show', $bookmark->khotbah->id_khotbah) }}">
                                    <h6>{{ $bookmark->khotbah->judul }}</h6>
                                </a>
                                <div class="d-flex align-items-center text-muted small mb-2">
                                    <i class="bi bi-clock me-1"></i>
                                    <span>{{ $bookmark->created_at->diffForHumans() }}</span>
                                </div>
                                @if(($bookmark->khotbah->topiks ?? collect())->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($bookmark->khotbah->topiks->take(3) as $topik)
                                            <span class="badge bg-light text-dark">{{ $topik->nama_topik }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-bookmark text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada khotbah yang di-bookmark</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Done Khotbah -->
                    <div class="tab-pane fade" id="done-khotbah" role="tabpanel">
                        @forelse(($user->doneKhotbahs ?? collect()) as $done)
                            <div class="p-3 mb-3 border ukkp-border-accent rounded-3 hover-shadow" style="transition: all 0.2s;">
                                <a href="{{ route('khotbah.show', $done->khotbah->id_khotbah) }}" class="text-decoration-none">
                                    <h6 class="fw-bold text-dark mb-2">{{ $done->khotbah->judul }}</h6>
                                </a>
                                <div class="d-flex align-items-center text-muted small mb-2">
                                    <i class="bi bi-clock me-1"></i>
                                    <span>{{ optional($done->selesai ?? $done->mulai)->diffForHumans() ?? 'baru saja' }}</span>
                                </div>
                                @if(($done->khotbah->topiks ?? collect())->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($done->khotbah->topiks->take(3) as $topik)
                                            <span class="badge bg-light text-dark">{{ $topik->nama_topik }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-check-circle text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada khotbah yang diselesaikan</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Kesaksian Section -->
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-body">
                <!-- Section Header -->
                <div class="d-flex align-items-center mb-4">
                    <div class="me-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;border-radius:12px;background:#E7F0EC;">
                        <i class="bi bi-chat-heart-fill" style="font-size:1.1rem;color:#6B9080;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color:#2D2D2D;">Aktivitas Kesaksian</h5>
                        <small class="text-muted">Riwayat kesaksian dan interaksi</small>
                    </div>
                </div>

                <!-- Tabs -->
                <ul class="nav nav-pills mb-4" id="kesaksianTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="my-kesaksian-tab" data-bs-toggle="tab" data-bs-target="#my-kesaksian" type="button">
                            <i class="bi bi-pen me-1"></i>
                            Saya Tulis
                            <span class="badge bg-white text-dark ms-1">{{ $stats['total_kesaksian_ditulis'] }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="liked-kesaksian-tab" data-bs-toggle="tab" data-bs-target="#liked-kesaksian" type="button">
                            <i class="bi bi-heart-fill me-1"></i>
                            Disukai
                            <span class="badge bg-white text-dark ms-1">{{ $stats['total_kesaksian_disukai'] }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reported-kesaksian-tab" data-bs-toggle="tab" data-bs-target="#reported-kesaksian" type="button">
                            <i class="bi bi-flag-fill me-1"></i>
                            Dilaporkan
                            <span class="badge bg-white text-dark ms-1">{{ $stats['total_kesaksian_dilaporkan'] }}</span>
                        </button>
                    </li>
                </ul>
                <!-- Tab Content -->
                <div class="tab-content" id="kesaksianTabsContent">
                    <!-- My Kesaksian -->
                    <div class="tab-pane fade show active" id="my-kesaksian" role="tabpanel">
                        @forelse(($user->kesaksians ?? collect()) as $kesaksian)
                            <div class="p-3 mb-3 border rounded-3 hover-shadow" style="transition: all 0.2s;">
                                <a href="{{ route('kesaksian.show', $kesaksian->id_kesaksian) }}" class="text-decoration-none">
                                    <p class="text-dark mb-2">{{ Str::limit($kesaksian->isi_kesaksian, 120) }}</p>
                                </a>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge bg-light text-dark">{{ $kesaksian->kategoriKesaksian->nama_kategori ?? '-' }}</span>
                                    <span class="badge bg-{{ $kesaksian->statusKesaksian->nama_status == 'Disetujui' ? 'success' : 'warning' }}">
                                        {{ $kesaksian->statusKesaksian->nama_status ?? '-' }}
                                    </span>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $kesaksian->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-pen text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada kesaksian yang ditulis</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Liked Kesaksian -->
                    <div class="tab-pane fade" id="liked-kesaksian" role="tabpanel">
                        @forelse(($user->likeKesaksians ?? collect()) as $like)
                            <div class="p-3 mb-3 border rounded-3 hover-shadow" style="transition: all 0.2s;">
                                <a href="{{ route('kesaksian.show', $like->kesaksian->id_kesaksian) }}" class="text-decoration-none">
                                    <p class="text-dark mb-2">{{ Str::limit($like->kesaksian->isi_kesaksian, 120) }}</p>
                                </a>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge bg-light text-dark">{{ $like->kesaksian->kategoriKesaksian->nama_kategori ?? '-' }}</span>
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>
                                        {{ $like->kesaksian->display_author }}
                                    </small>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $like->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-heart text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada kesaksian yang disukai</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Reported Kesaksian -->
                    <div class="tab-pane fade" id="reported-kesaksian" role="tabpanel">
                        @forelse(($user->laporanKesaksians ?? collect()) as $laporan)
                            <div class="p-3 mb-3 border rounded-3 bg-light">
                                <p class="text-dark mb-2">{{ Str::limit($laporan->kesaksian->isi_kesaksian, 120) }}</p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-danger">{{ $laporan->report }}</span>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $laporan->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                @if($laporan->komentar)
                                    <div class="p-2 bg-white rounded-2 border">
                                        <small class="text-muted d-block mb-1">Alasan:</small>
                                        <p class="mb-0 small"><em>"{{ $laporan->komentar }}"</em></p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-flag text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada kesaksian yang dilaporkan</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="editProfileModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Profile
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-medium">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ $user->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="no_telp" class="form-label fw-medium">No. Telepon</label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" value="{{ $user->no_telp }}">
                    </div>

                    <hr class="my-4">
                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Kosongkan bagian password jika tidak ingin mengubah
                    </p>

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-medium">Password Lama</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Masukkan password lama">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium">Password Baru</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password baru">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-ukkp">
                        <i class="bi bi-check-lg me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========== PROFILE PAGE - MODERN CARD DESIGN ========== */
    
    /* Page Header */
    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }

    .profile-header-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--jemaat-radius-card);
        background: linear-gradient(135deg, var(--jemaat-primary), #FFE9A8);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--jemaat-shadow-primary);
    }

    .profile-header-icon span {
        font-size: 1.75rem;
    }

    .profile-header h2 {
        font-weight: 700;
        color: var(--jemaat-text-main);
        margin-bottom: 4px;
    }

    .profile-header p {
        color: var(--jemaat-text-muted);
        margin: 0;
    }

    /* Biodata Card */
    .biodata-card {
        background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
        border: 1px solid var(--jemaat-border-light);
        border-radius: var(--jemaat-radius-lg);
        box-shadow: var(--jemaat-shadow-card);
        overflow: hidden;
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .biodata-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--jemaat-shadow-card-hover);
    }

    .biodata-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--jemaat-primary), #FFE9A8);
    }

    .biodata-header {
        background: linear-gradient(180deg, #FFFFFF 0%, rgba(253, 252, 246, 0.5) 100%);
        border-bottom: 1px solid var(--jemaat-border-soft);
        padding-top: 24px;
        padding-bottom: 20px;
        text-align: center;
    }

    .user-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        font-size: 2.25rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--jemaat-primary), #FFE9A8);
        color: var(--jemaat-text-main);
        box-shadow: 0 6px 18px rgba(244, 196, 48, 0.35);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .user-badge-wrapper {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--jemaat-accent);
        border: 3px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .user-role-badge {
        background: linear-gradient(135deg, rgba(244, 196, 48, 0.15), rgba(244, 196, 48, 0.08));
        color: var(--jemaat-primary-dark);
        border: 1px solid rgba(244, 196, 48, 0.3);
        border-radius: var(--jemaat-radius-md);
        padding: 8px 16px;
        font-weight: 600;
    }

    .user-info-item {
        background: linear-gradient(135deg, rgba(250, 248, 243, 0.8), rgba(253, 252, 246, 0.6));
        border-radius: var(--jemaat-radius-md);
        border: 1px solid var(--jemaat-border-soft);
        padding: 16px;
        display: flex;
        align-items: start;
        gap: 12px;
        margin-bottom: 12px;
        transition: all 0.2s ease;
    }

    .user-info-item:hover {
        background: linear-gradient(135deg, rgba(244, 196, 48, 0.05), rgba(244, 196, 48, 0.02));
        border-color: rgba(244, 196, 48, 0.2);
    }

    .user-info-icon {
        width: 36px;
        height: 36px;
        border-radius: var(--jemaat-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .user-info-icon.email {
        background: linear-gradient(135deg, rgba(78, 205, 196, 0.15), rgba(78, 205, 196, 0.08));
        color: var(--jemaat-accent);
    }

    .user-info-icon.phone {
        background: linear-gradient(135deg, rgba(78, 205, 196, 0.2), rgba(78, 205, 196, 0.1));
        color: #4A7A65;
    }

    .user-info-icon.date {
        background: linear-gradient(135deg, rgba(75, 85, 99, 0.12), rgba(75, 85, 99, 0.06));
        color: #4B5563;
    }

    .user-info-icon.username {
        background: linear-gradient(135deg, rgba(244, 196, 48, 0.15), rgba(244, 196, 48, 0.08));
        color: var(--jemaat-primary-dark);
    }

    .user-info-label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--jemaat-text-muted);
        margin-bottom: 4px;
    }

    .user-info-value {
        font-weight: 700;
        color: var(--jemaat-text-main);
        margin: 0;
        word-break: break-word;
    }

    /* Activity Cards */
    .activity-card {
        background: linear-gradient(180deg, #FFFFFF 0%, var(--jemaat-surface-warm) 100%);
        border: 1px solid var(--jemaat-border-light);
        border-radius: var(--jemaat-radius-lg);
        box-shadow: var(--jemaat-shadow-card);
        overflow: hidden;
        margin-bottom: 24px;
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .activity-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--jemaat-shadow-card-hover);
    }

    .activity-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--jemaat-accent), #44A08D);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .activity-card:hover::before {
        opacity: 1;
    }

    .activity-header {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 24px;
    }

    .activity-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--jemaat-radius-md);
        background: linear-gradient(135deg, rgba(78, 205, 196, 0.15), rgba(78, 205, 196, 0.08));
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .activity-icon i {
        font-size: 1.4rem;
        color: var(--jemaat-accent);
    }

    .activity-title {
        font-weight: 700;
        color: var(--jemaat-text-main);
        margin-bottom: 4px;
        font-size: 1.1rem;
    }

    .activity-subtitle {
        color: var(--jemaat-text-muted);
        font-size: 0.9rem;
    }

    /* Item Cards */
    .item-card {
        background: linear-gradient(135deg, #FFFFFF 0%, #FFFDF6 100%);
        border: 1px solid var(--jemaat-border-light);
        border-left: 3px solid var(--jemaat-accent);
        border-radius: var(--jemaat-radius-md);
        padding: 16px;
        margin-bottom: 12px;
        transition: all 0.2s ease;
    }

    .item-card:hover {
        transform: translateX(3px);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        border-left-color: var(--jemaat-primary);
    }

    .item-card h6 {
        font-weight: 700;
        color: var(--jemaat-text-main);
        margin-bottom: 8px;
    }

    .item-card a {
        text-decoration: none;
    }

    .item-card a:hover h6 {
        color: var(--jemaat-primary);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 48px 24px;
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--jemaat-primary);
        opacity: 0.3;
        filter: drop-shadow(0 2px 8px rgba(244, 196, 48, 0.2));
        margin-bottom: 16px;
    }

    .empty-state p {
        color: var(--jemaat-text-muted);
        margin: 0;
    }

    /* Nav Pills */
    .nav-pills {
        gap: 8px;
        margin-bottom: 24px;
    }

    .nav-pills .nav-link {
        border-radius: var(--jemaat-radius-md);
        padding: 12px 18px;
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--jemaat-text-muted);
        border: 1px solid var(--jemaat-border-light);
        background: white;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .nav-pills .nav-link:hover {
        background: var(--jemaat-primary-soft);
        color: var(--jemaat-primary-dark);
        border-color: rgba(244, 196, 48, 0.3);
    }

    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, var(--jemaat-primary), #F39C12);
        color: var(--jemaat-text-main);
        border: none;
        box-shadow: 0 4px 14px rgba(244, 196, 48, 0.3);
    }

    .nav-pills .nav-link .badge {
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 8px;
    }

    .nav-pills .nav-link:not(.active) .badge {
        background: var(--jemaat-border-soft) !important;
        color: var(--jemaat-text-main) !important;
    }

    .nav-pills .nav-link.active .badge {
        background: rgba(45, 52, 54, 0.2) !important;
        color: var(--jemaat-text-main) !important;
    }

    /* Badges */
    .badge.bg-light {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.12), rgba(139, 92, 246, 0.06)) !important;
        color: var(--jemaat-purple) !important;
        border: 1px solid rgba(139, 92, 246, 0.15);
    }

    /* Modal */
    .modal-content {
        border-radius: var(--jemaat-radius-lg);
        border: none;
    }

    .modal-header {
        background: linear-gradient(180deg, #FFFFFF 0%, rgba(253, 252, 246, 0.5) 100%);
        border-bottom: 1px solid var(--jemaat-border-soft);
    }

    .modal-title {
        color: var(--jemaat-text-main);
    }

    .form-label {
        font-weight: 600;
        color: var(--jemaat-text-main);
        margin-bottom: 8px;
    }

    .form-control {
        border: 1px solid var(--jemaat-border);
        border-radius: var(--jemaat-radius-sm);
        padding: 10px 14px;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: var(--jemaat-primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(244, 196, 48, 0.1);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
        }

        .nav-pills {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .nav-pills .nav-link {
            white-space: nowrap;
        }
    }
</style>
@endpush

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
