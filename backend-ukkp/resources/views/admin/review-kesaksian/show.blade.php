@extends('layouts.admin')

@section('title', 'Detail Review Kesaksian - UKKP')

@section('content')
<div class="card soft-card mb-4">
  <div class="card-body d-flex flex-column flex-md-row align-items-md-center gap-3">
    <div class="hero-icon">💬</div>
    <div class="flex-grow-1">
      <h1 class="h4 fw-bold mb-1">Detail Review Kesaksian</h1>
      <p class="mb-0 text-muted">{{ $review->isKomentar() ? 'Komentar' : 'Laporan' }} oleh {{ $review->user?->nama ?? 'Anonymous' }}</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="row">
  <div class="col-lg-8">
    <div class="card soft-card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Informasi Review</h5>
      </div>
      <div class="card-body">
        <table class="table table-borderless">
          <tr>
            <th width="30%">Nama</th>
            <td>
              <span class="fw-semibold">{{ $review->user?->nama ?? 'User' }}</span>
              <br>
              <small class="text-muted">{{ $review->user?->email ?? '-' }}</small>
            </td>
          </tr>
          <tr>
            <th>Kesaksian</th>
            <td>
              @if($review->kesaksian)
                <a href="{{ route('admin.kesaksian.show', $review->kesaksian->id_kesaksian) }}" 
                   target="_blank"
                   class="text-decoration-none"
                   style="color: #2d6b63; font-weight: 500; padding: 0.3rem 0.6rem; background-color: #e0f2f1; border-radius: 6px; display: inline-block; transition: all 0.2s;"
                   onmouseover="this.style.backgroundColor='#b2dfdb'; this.style.transform='translateY(-1px)'"
                   onmouseout="this.style.backgroundColor='#e0f2f1'; this.style.transform='translateY(0)'">
                  <i class="bi bi-chat-heart"></i> {{ Str::limit($review->kesaksian->judul, 80) }}
                </a>
              @else
                <span class="text-muted">Kesaksian tidak ditemukan</span>
              @endif
            </td>
          </tr>
          <tr>
            <th>Tanggal</th>
            <td>{{ $review->created_at->format('d M Y, H:i') }}</td>
          </tr>
          <tr>
            <th>Status</th>
            <td>
              @if($review->trashed())
                <span class="badge bg-danger">Dihapus</span>
              @else
                <span class="badge bg-success">Aktif</span>
              @endif
            </td>
          </tr>
        </table>
      </div>
    </div>

    <div class="card soft-card">
      <div class="card-header">
        <h5 class="mb-0">{{ $review->isKomentar() ? 'Isi Komentar' : 'Isi Laporan' }}</h5>
      </div>
      <div class="card-body">
        <div class="p-4 bg-light rounded" style="border-left: 4px solid #2d6b63; line-height: 1.7; font-size: 0.95rem;">
          {{ $review->isKomentar() ? $review->komentar : $review->laporan }}
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card soft-card">
      <div class="card-header">
        <h5 class="mb-0">Aksi Moderasi</h5>
      </div>
      <div class="card-body">
        @if($review->trashed())
          <form action="{{ route('admin.review-kesaksian.restore', $review->id_review) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success w-100 mb-2">
              <i class="bi bi-arrow-counterclockwise"></i> Pulihkan Review
            </button>
          </form>
          <p class="small text-muted mb-0">Review telah dihapus. Klik "Pulihkan" untuk menampilkannya kembali.</p>
        @else
          <form action="{{ route('admin.review-kesaksian.destroy', $review->id_review) }}" method="POST" 
                onsubmit="return confirm('Yakin ingin menghapus review ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger w-100 mb-2">
              <i class="bi bi-trash"></i> Hapus Review
            </button>
          </form>
          <p class="small text-muted mb-0">Soft delete: review disembunyikan dari publik, bisa dipulihkan.</p>
        @endif
      </div>
    </div>
  </div>
</div>

@endsection
