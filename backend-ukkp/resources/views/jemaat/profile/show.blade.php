@extends('layouts.jemaat')

@section('title', 'Profile')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <div class="icon-box" style="width: 64px; height: 64px; border-radius: 20px; background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(255, 217, 61, 0.3);">
            <span style="font-size: 2rem;">👤</span>
        </div>
        <div>
            <h2 class="fw-bold mb-1" style="background: linear-gradient(135deg, #2D3436 0%, #636e72 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Profile Saya</h2>
            <p class="text-muted mb-0">Kelola informasi profil dan aktivitas Anda</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Biodata Section -->
    <div class="col-lg-4">
        <div class="card border-0 h-100" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
            <!-- Card Header with gradient -->
            <div class="text-center pt-4 pb-3" style="background: linear-gradient(135deg, #FFD93D 0%, #FF6B9D 100%);">
                <div class="position-relative d-inline-block">
                    <div class="rounded-circle text-white d-inline-flex align-items-center justify-content-center" 
                        style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: 600; background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </div>
                    <div class="position-absolute bottom-0 end-0" style="width: 32px; height: 32px; border-radius: 50%; background: #4ECDC4; border: 3px solid #fff; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-check-lg text-white" style="font-size: 1rem;"></i>
                    </div>
                </div>
            </div>
            
            <div class="card-body px-4">
                <!-- Name & Role -->
                <div class="text-center mb-4 mt-3">
                    <h4 class="fw-bold mb-2">{{ $user->nama }}</h4>
                    <span class="badge" style="background: linear-gradient(135deg, rgba(255, 217, 61, 0.2), rgba(255, 107, 157, 0.2)); color: #2D3436; border: 1px solid rgba(255, 217, 61, 0.3); border-radius: 12px; padding: 0.5rem 1rem; font-weight: 500;">
                        <i class="bi bi-person-badge me-1"></i>
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-top: 2px solid #F8F9FA;">

                <!-- User Info -->
                <div class="mb-4">
                    <div class="d-flex align-items-start mb-3 p-3" style="background: linear-gradient(135deg, rgba(255, 217, 61, 0.1), rgba(255, 217, 61, 0.05)); border-radius: 12px; border-left: 3px solid #FFD93D;">
                        <div class="d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; border-radius: 10px; background: rgba(255, 217, 61, 0.2);">
                            <i class="bi bi-person" style="font-size: 1rem; color: #F39C12;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted d-block mb-1" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Username</small>
                            <p class="mb-0 fw-bold" style="color: #2D3436;">{{ $user->username ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-3 p-3" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.1), rgba(255, 107, 157, 0.05)); border-radius: 12px; border-left: 3px solid #FF6B9D;">
                        <div class="d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; border-radius: 10px; background: rgba(255, 107, 157, 0.2);">
                            <i class="bi bi-envelope" style="font-size: 1rem; color: #FF6B9D;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted d-block mb-1" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Email</small>
                            <p class="mb-0 fw-bold" style="color: #2D3436; word-break: break-word;">{{ $user->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-3 p-3" style="background: linear-gradient(135deg, rgba(78, 205, 196, 0.1), rgba(78, 205, 196, 0.05)); border-radius: 12px; border-left: 3px solid #4ECDC4;">
                        <div class="d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; border-radius: 10px; background: rgba(78, 205, 196, 0.2);">
                            <i class="bi bi-telephone" style="font-size: 1rem; color: #4ECDC4;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted d-block mb-1" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">No. Telepon</small>
                            <p class="mb-0 fw-bold" style="color: #2D3436;">{{ $user->no_telp ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start p-3" style="background: linear-gradient(135deg, rgba(108, 92, 231, 0.1), rgba(108, 92, 231, 0.05)); border-radius: 12px; border-left: 3px solid #6C5CE7;">
                        <div class="d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; border-radius: 10px; background: rgba(108, 92, 231, 0.2);">
                            <i class="bi bi-calendar-check" style="font-size: 1rem; color: #6C5CE7;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted d-block mb-1" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Bergabung</small>
                            <p class="mb-0 fw-bold" style="color: #2D3436;">
                                @if($user->tanggal_join)
                                    {{ \Carbon\Carbon::parse($user->tanggal_join)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Edit Button -->
                <button type="button" class="btn btn-ukkp w-100" data-bs-toggle="modal" data-bs-target="#editProfileModal" style="border-radius: 12px; padding: 0.75rem; font-weight: 600;">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Profile
                </button>
            </div>
        </div>
    </div>

    <!-- Activity Sections -->
    <div class="col-lg-8">
        <!-- Khotbah Section -->
        <div class="card border-0 mb-4" style="border-radius: 20px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);">
            <div class="card-body p-4">
                <!-- Section Header -->
                <div class="d-flex align-items-center mb-4">
                    <div class="me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, rgba(255, 217, 61, 0.2), rgba(255, 107, 157, 0.2));">
                        <i class="bi bi-mic-fill" style="font-size: 1.5rem; color: #FF6B9D;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1" style="color: #2D3436;">Aktivitas Khotbah</h5>
                        <small class="text-muted">Riwayat interaksi dengan khotbah</small>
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
                            <div class="p-3 mb-3 border ukkp-border-accent rounded-3 hover-shadow" style="transition: all 0.2s;">
                                <a href="{{ route('khotbah.show', $like->khotbah->id_khotbah) }}" class="text-decoration-none">
                                    <h6 class="fw-bold text-dark mb-2">{{ $like->khotbah->judul }}</h6>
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
                            <div class="text-center py-5">
                                <i class="bi bi-heart text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada khotbah yang disukai</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Bookmark Khotbah -->
                    <div class="tab-pane fade" id="bookmark-khotbah" role="tabpanel">
                        @forelse(($user->bookmarkKhotbahs ?? collect()) as $bookmark)
                            <div class="p-3 mb-3 border ukkp-border-accent rounded-3 hover-shadow" style="transition: all 0.2s;">
                                <a href="{{ route('khotbah.show', $bookmark->khotbah->id_khotbah) }}" class="text-decoration-none">
                                    <h6 class="fw-bold text-dark mb-2">{{ $bookmark->khotbah->judul }}</h6>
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
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <!-- Section Header -->
                <div class="d-flex align-items-center mb-4">
                    <div class="me-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                        <i class="bi bi-chat-heart-fill ukkp-text-secondary" style="font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Aktivitas Kesaksian</h5>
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
                                        {{ $like->kesaksian->display_nama }}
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
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
        transform: translateY(-2px);
    }
    
    .nav-pills .nav-link {
        border-radius: 0.5rem;
        padding: 0.6rem 1rem;
        font-weight: 500;
        color: #6c757d;
        border: 1px solid transparent;
        transition: all 0.2s;
    }
    
    .nav-pills .nav-link:hover {
        background-color: #f8f9fa;
        color: #212529;
    }
    
    .nav-pills .nav-link.active {
        background-color: #212529;
        color: white;
        border-color: #212529;
    }
    
    .nav-pills .nav-link .badge {
        font-weight: 500;
    }
    
    .nav-pills .nav-link.active .badge {
        background-color: rgba(255, 255, 255, 0.2) !important;
        color: white !important;
    }
    
    .card {
        transition: all 0.2s;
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
