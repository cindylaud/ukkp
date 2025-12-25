{{-- 
  CONTOH BLADE YANG BENAR UNTUK AKTIVITAS TERBARU
  
  File: resources/views/jemaat/dashboard.blade.php (bagian aktivitas)
  
  Key Points:
  - Struktur item: $a['type'], $a['title'], $a['khotbah'], $a['kesaksian'], $a['created_at']
  - Time: parse created_at ke Carbon, gunakan diffForHumans()
  - No undefined variables, all keys checked
  - Simple loop, no complex logic
--}}

{{-- AKTIVITAS TERBARU SECTION --}}
<div class="card surface-card mt-4 mb-3">
  <div class="card-header surface-header d-flex align-items-center gap-2">
    <div class="header-icon icon-purple"><i class="bi bi-clock-history"></i></div>
    <div>
      <h5 class="section-title mb-0">Aktivitas Terbaru</h5>
    </div>
  </div>

  <div class="list-group list-group-flush">
    @forelse(($recentActivities ?? []) as $a)
      {{-- Safe URL routing --}}
      @php
        $url = '#';
        if (isset($a['khotbah']) && $a['khotbah']) {
          $url = route('khotbah.show', $a['khotbah']->id_khotbah ?? $a['khotbah']->id);
        } elseif (isset($a['kesaksian']) && $a['kesaksian']) {
          if (\Illuminate\Support\Facades\Route::has('kesaksian.show')) {
            $url = route('kesaksian.show', $a['kesaksian']->id_kesaksian ?? $a['kesaksian']->id);
          }
        }
      @endphp

      <a href="{{ $url }}" class="list-group-item list-group-item-action list-item-clean activity-item">
        <div class="activity-content">
          <span class="item-text">
            {{-- Icon berdasarkan type --}}
            @switch($a['type'] ?? 'unknown')
              @case('refleksi')
                <i class="bi bi-pen me-1 text-purple"></i>
                @break
              @case('like')
                <i class="bi bi-heart-fill me-1 text-secondary"></i>
                @break
              @case('like_kesaksian')
                <i class="bi bi-heart-fill me-1 text-secondary"></i>
                @break
              @case('bookmark')
                <i class="bi bi-bookmark-fill me-1 text-primary"></i>
                @break
              @case('done')
                <i class="bi bi-check-circle-fill me-1 text-accent"></i>
                @break
              @case('start')
                <i class="bi bi-play-circle-fill me-1 text-dark"></i>
                @break
              @case('report_kesaksian')
                <i class="bi bi-flag-fill me-1 text-dark"></i>
                @break
              @case('save_kesaksian')
                <i class="bi bi-bookmark-fill me-1 text-primary"></i>
                @break
              @default
                <i class="bi bi-dot me-1 text-dark"></i>
            @endswitch

            {{-- Activity title --}}
            {{ $a['title'] ?? '–' }}
            
            {{-- Target khotbah atau kesaksian --}}
            @if(isset($a['khotbah']) && $a['khotbah'])
              <strong>{{ $a['khotbah']->judul ?? 'Khotbah' }}</strong>
            @elseif(isset($a['kesaksian']) && $a['kesaksian'])
              <strong>{{ $a['kesaksian']->judul ?? 'Kesaksian' }}</strong>
            @endif
          </span>

          {{-- Time relative (accurate) --}}
          @php
            $createdAt = ($a['created_at'] instanceof \Carbon\Carbon) 
              ? $a['created_at'] 
              : \Carbon\Carbon::parse($a['created_at']);
          @endphp
          <small class="item-meta activity-time">
            {{ $createdAt->diffForHumans() }}
          </small>
        </div>
      </a>

    @empty
      {{-- Empty state --}}
      <div class="list-group-item text-center py-4 list-empty">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
        <p class="mb-0">Belum ada aktivitas. Mulai jelajahi!</p>
      </div>
    @endforelse
  </div>
</div>

{{-- 
  =====================================================================
  STYLING
  =====================================================================
  
  .activity-item {
    transition: background-color 0.15s;
  }
  
  .activity-item:hover {
    background-color: #f9f9f9;
  }
  
  .activity-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
  }
  
  .item-text {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  
  .item-meta {
    color: #6B7280;
    font-size: 0.85rem;
    flex-shrink: 0;
  }
  
  .activity-time {
    color: #9CA3AF;
    white-space: nowrap;
  }
  
  @media (max-width: 576px) {
    .activity-item {
      padding: 10px 12px !important;
    }
    
    .activity-content {
      flex-direction: column;
      align-items: flex-start;
    }
    
    .item-meta {
      width: 100%;
    }
  }
--}}

{{-- 
  =====================================================================
  COMMON ISSUES & FIXES
  =====================================================================
  
  ❌ WRONG: Undefined variable error
  ```
  {{ $a['created_at']->diffForHumans() }}  // created_at bisa null atau string
  ```
  
  ✅ CORRECT: Safe parsing
  ```
  @php
    $createdAt = ($a['created_at'] instanceof \Carbon\Carbon) 
      ? $a['created_at'] 
      : \Carbon\Carbon::parse($a['created_at']);
  @endphp
  {{ $createdAt->diffForHumans() }}
  ```
  
  ---
  
  ❌ WRONG: Hard-code keys tanpa cek
  ```
  {{ $a->type }}  // $a adalah array, bukan object
  {{ $item['title'] }}  // variable $item tidak ada
  ```
  
  ✅ CORRECT: Array access dengan null coalesce
  ```
  {{ $a['type'] ?? 'unknown' }}
  {{ $a['title'] ?? '–' }}
  ```
  
  ---
  
  ❌ WRONG: Kompleks logic di blade
  ```
  @if($a['created_at'] instanceof Carbon)
    {{ $a['created_at']->diffForHumans() }}
  @else
    {{ \Carbon\Carbon::parse($a['created_at'])->diffForHumans() }}
  @endif
  ```
  
  ✅ CORRECT: Logic di blade, tapi simple
  ```
  @php
    $createdAt = ($a['created_at'] instanceof \Carbon\Carbon) 
      ? $a['created_at'] 
      : \Carbon\Carbon::parse($a['created_at']);
  @endphp
  {{ $createdAt->diffForHumans() }}
  ```
  
  ---
  
  ❌ WRONG: Waktu selalu "baru saja"
  ```
  {{ now()->diffInSeconds(\Carbon\Carbon::parse($a['created_at'])) < 60 ? 'baru saja' : ... }}
  // Setiap kali render, setiap detik berubah
  ```
  
  ✅ CORRECT: Gunakan diffForHumans() dari data
  ```
  {{ $createdAt->diffForHumans() }}
  // Output: "2 jam lalu", "1 menit lalu", "baru saja", dll
  ```
  
  =====================================================================
--}}
