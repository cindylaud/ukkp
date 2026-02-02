<!-- Komentar Terbaru -->
<div class="card soft-card mb-4">
  <div class="card-header soft-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">💬 Komentar Terbaru Kesaksian</h5>
    <a href="{{ route('admin.review-kesaksian.index') }}" class="btn btn-sm" style="background-color: #2d6b63; color: white; border-radius: 8px; padding: 0.4rem 0.9rem; transition: all 0.2s;">
      <i class="bi bi-eye"></i> Lihat Semua
    </a>
  </div>

  <div class="card-body p-0">
    @if(isset($latestComments) && $latestComments->count() > 0)
      <!-- Desktop View -->
      <div class="table-responsive d-none d-lg-block">
        <table class="table table-sm align-middle mb-0 table-modern">
          <thead class="table-light">
            <tr>
              <th>Nama</th>
              <th>Kesaksian</th>
              <th>Komentar</th>
              <th class="text-center">Tanggal</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($latestComments as $comment)
              <tr>
                <td>
                  <div class="fw-semibold text-dark">{{ $comment['user_name'] ?? 'User' }}</div>
                </td>
                <td>
                  @if(isset($comment['kesaksian_id']) && $comment['kesaksian_id'])
                    <a href="{{ route('admin.kesaksian.show', $comment['kesaksian_id']) }}" 
                       class="text-decoration-none" 
                       style="color: #2d6b63; font-weight: 500; transition: all 0.2s;"
                       onmouseover="this.style.textDecoration='underline'"
                       onmouseout="this.style.textDecoration='none'">
                      {{ Str::limit($comment['kesaksian_title'] ?? 'Kesaksian', 50) }}
                    </a>
                  @else
                    <span class="text-muted">{{ $comment['kesaksian_title'] ?? 'Tidak tersedia' }}</span>
                  @endif
                </td>
                <td>
                  <small class="text-muted">{{ Str::limit($comment['comment'] ?? '', 80) }}</small>
                </td>
                <td class="text-center">
                  <small class="text-muted">{{ $comment['tanggal_formatted'] ?? '-' }}</small>
                </td>
                <td class="text-center">
                  <a href="{{ $comment['detail_route'] ?? '#' }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px;">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="p-3 d-lg-none">
        @foreach($latestComments as $comment)
          <div class="card shadow-sm mb-2">
            <div class="card-body p-3">
              <div class="d-flex align-items-start gap-2 mb-2">
                <div>
                  <i class="bi bi-chat-heart" style="color: #2d6b63;"></i>
                </div>
                <div class="flex-grow-1">
                  <div class="fw-bold">{{ $comment['user_name'] ?? 'User' }}</div>
                  <small class="text-muted">
                    {{ $comment['kesaksian_title'] ?? 'Kesaksian tidak tersedia' }}
                  </small>
                </div>
              </div>
              <p class="small mb-2">{{ Str::limit($comment['comment'] ?? '', 100) }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">{{ $comment['tanggal_formatted'] ?? '-' }}</small>
                <a href="{{ $comment['detail_route'] ?? '#' }}" class="btn btn-sm btn-outline-secondary">
                  <i class="bi bi-eye"></i> Detail
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="p-4 text-center text-muted">
        <p class="mb-0">Belum ada komentar terbaru</p>
      </div>
    @endif
  </div>
</div>

