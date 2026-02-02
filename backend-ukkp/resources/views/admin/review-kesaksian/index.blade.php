@extends('layouts.admin')

@section('title', 'Review Kesaksian - UKKP')

@section('content')
<div class="card soft-card mb-4">
  <div class="card-header soft-header d-flex justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h5 fw-bold mb-1">💬 Moderasi Review Kesaksian</h1>
      <p class="small text-muted mb-0">Kelola komentar & laporan dari kesaksian yang dibagikan</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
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

<div class="card soft-card">
  <div class="card-header soft-header">
    <h5 class="mb-0 fw-semibold">Daftar Review Kesaksian</h5>
  </div>
  <div class="card-body p-0">
    @if($reviews->count() > 0)
      <!-- Desktop View -->
      <div class="table-responsive d-none d-lg-block">
        <table class="table table-sm align-middle mb-0">
          <thead>
            <tr style="border-bottom: 1px solid #e0e0e0; background-color: #f8fafb;">
              <th width="20%" class="fw-semibold text-uppercase small text-muted ps-3" style="padding: 14px 12px;">Jemaat</th>
              <th width="50%" class="fw-semibold text-uppercase small text-muted" style="padding: 14px 12px;">Komentar & Kesaksian</th>
              <th width="18%" class="fw-semibold text-uppercase small text-muted" style="padding: 14px 12px;">Tanggal</th>
              <th width="12%" class="fw-semibold text-uppercase small text-muted text-center" style="padding: 14px 12px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($reviews as $review)
              <tr class="align-middle" style="border-bottom: 1px solid #f0f0f0; transition: background-color 0.15s ease; padding: 0;" onmouseover="this.style.backgroundColor='#fafbfc'" onmouseout="this.style.backgroundColor=''">
                <td class="ps-3" style="padding: 14px 12px;">
                  <div>
                    <strong class="d-block {{ $review->trashed() ? 'text-muted' : 'text-dark' }}">
                      {{ $review->user?->nama ?? 'Anonymous' }}
                    </strong>
                    <small class="text-muted">{{ $review->user?->email ?? '-' }}</small>
                  </div>
                </td>
                <td style="padding: 14px 12px;">
                  @if($review->kesaksian)
                    <div>
                      <a href="{{ route('admin.kesaksian.show', $review->kesaksian->id_kesaksian) }}" 
                         class="text-decoration-none fw-500 d-inline-block" 
                         style="color: #2d6b63; transition: all 0.2s;"
                         onmouseover="this.style.textDecoration='underline'; this.style.fontWeight='600'"
                         onmouseout="this.style.textDecoration='none'; this.style.fontWeight='500'">
                        {{ Str::limit($review->kesaksian->judul, 50) }}
                      </a>
                      <br>
                      <small class="text-muted d-block mt-1">
                        {{ Str::limit($review->komentar ?? '', 100) }}
                      </small>
                    </div>
                  @else
                    <span class="text-muted">Kesaksian tidak ditemukan</span>
                  @endif
                </td>
                <td style="padding: 14px 12px;">
                  <small class="text-nowrap">
                    {{ $review->created_at->format('d M Y, H:i') }}
                  </small>
                </td>
                <td class="text-center" style="padding: 14px 12px;">
                  <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('admin.review-kesaksian.show', $review->id_review) }}" 
                       class="btn btn-sm" 
                       style="border: 1px solid #d0d0d0; color: #2d6b63; border-radius: 6px 0 0 6px; background-color: white; transition: all 0.2s;"
                       onmouseover="this.style.backgroundColor='#e0f2f1'; this.style.borderColor='#2d6b63'"
                       onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#d0d0d0'"
                       title="Lihat Detail">
                      <i class="bi bi-eye"></i>
                    </a>
                    @if($review->trashed())
                      <form action="{{ route('admin.review-kesaksian.restore', $review->id_review) }}" 
                            method="POST" 
                            style="display: inline;">
                        @csrf
                        <button type="submit" 
                                class="btn btn-sm" 
                                style="border: 1px solid #d0d0d0; color: #2d6b63; border-radius: 0 6px 6px 0; background-color: white; transition: all 0.2s; margin-left: -1px;"
                                onmouseover="this.style.backgroundColor='#e0f2f1'; this.style.borderColor='#2d6b63'"
                                onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#d0d0d0'"
                                title="Pulihkan">
                          <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                      </form>
                    @else
                      <form action="{{ route('admin.review-kesaksian.destroy', $review->id_review) }}" 
                            method="POST" 
                            style="display: inline;"
                            onsubmit="return confirm('Yakin ingin menghapus komentar ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-sm" 
                                style="border: 1px solid #d0d0d0; color: #d32f2f; border-radius: 0 6px 6px 0; background-color: white; transition: all 0.2s; margin-left: -1px;"
                                onmouseover="this.style.backgroundColor='#ffebee'; this.style.borderColor='#d32f2f'"
                                onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#d0d0d0'"
                                title="Hapus">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Mobile View -->
      <div class="d-lg-none">
        @foreach($reviews as $review)
          <div class="p-3" style="border-bottom: 1px solid #f0f0f0; background-color: {{ $review->trashed() ? '#fafafa' : 'white' }};">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
              <div class="flex-grow-1">
                <h6 class="mb-1 fw-semibold {{ $review->trashed() ? 'text-muted' : 'text-dark' }}">
                  {{ $review->user?->nama ?? 'Anonymous' }}
                </h6>
                <small class="text-muted d-block">{{ $review->user?->email ?? '-' }}</small>
              </div>
              @if($review->trashed())
                <small class="badge" style="background-color: #f5f5f5; color: #999; border-radius: 4px; padding: 0.3rem 0.5rem;">Dihapus</small>
              @endif
            </div>
            
            @if($review->kesaksian)
              <p class="mb-2 small fw-semibold" style="color: #2d6b63;">
                {{ Str::limit($review->kesaksian->judul, 50) }}
              </p>
            @endif
            
            <p class="mb-3 small text-muted">
              {{ Str::limit($review->komentar ?? '', 120) }}
            </p>
            
            <div class="d-flex justify-content-between align-items-center">
              <small class="text-muted">
                {{ $review->created_at->format('d M Y, H:i') }}
              </small>
              <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('admin.review-kesaksian.show', $review->id_review) }}" 
                   class="btn btn-sm"
                   style="border: 1px solid #d0d0d0; color: #2d6b63; border-radius: 6px 0 0 6px; background-color: white; transition: all 0.2s;"
                   onmouseover="this.style.backgroundColor='#e0f2f1'; this.style.borderColor='#2d6b63'"
                   onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#d0d0d0'">
                  <i class="bi bi-eye"></i>
                </a>
                @if($review->trashed())
                  <form action="{{ route('admin.review-kesaksian.restore', $review->id_review) }}" 
                        method="POST" 
                        style="display: inline;">
                    @csrf
                    <button type="submit" 
                            class="btn btn-sm"
                            style="border: 1px solid #d0d0d0; color: #2d6b63; border-radius: 0 6px 6px 0; background-color: white; transition: all 0.2s; margin-left: -1px;"
                            onmouseover="this.style.backgroundColor='#e0f2f1'; this.style.borderColor='#2d6b63'"
                            onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#d0d0d0'">
                      <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                  </form>
                @else
                  <form action="{{ route('admin.review-kesaksian.destroy', $review->id_review) }}" 
                        method="POST" 
                        style="display: inline;"
                        onsubmit="return confirm('Yakin ingin menghapus komentar ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-sm"
                            style="border: 1px solid #d0d0d0; color: #d32f2f; border-radius: 0 6px 6px 0; background-color: white; transition: all 0.2s; margin-left: -1px;"
                            onmouseover="this.style.backgroundColor='#ffebee'; this.style.borderColor='#d32f2f'"
                            onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#d0d0d0'">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center p-3">
        {{ $reviews->links() }}
      </div>
    @else
      <div class="p-5 text-center text-muted">
        <p class="mb-0">
          <i class="bi bi-inbox" style="font-size: 2rem;"></i>
        </p>
        <p class="mt-2">Belum ada komentar kesaksian</p>
      </div>
    @endif
  </div>
</div>

@endsection
