{{-- ACTION BAR FOR KESAKSIAN --}}
<div class="action-bar mt-4 pt-3" style="border-top: 2px solid #f1f3f5;">
    <div class="d-flex flex-wrap gap-2 align-items-center">
        @auth
            @php
                $isLiked = auth()->user()->likeKesaksians()->where('id_kesaksian', $kesaksian->id_kesaksian)->exists();
                $likesCount = $kesaksian->likes_count ?? 0;
                $reportsCount = $kesaksian->reports_count ?? 0;
            @endphp
            
            {{-- LIKE BUTTON --}}
            <button 
                class="btn btn-action-kesaksian" 
                data-action="like" 
                data-kesaksian-id="{{ $kesaksian->id_kesaksian }}"
                data-active="{{ $isLiked ? 'true' : 'false' }}"
            >
                <i class="bi bi-heart{{ $isLiked ? '-fill text-danger' : '' }}"></i>
                <span id="likeCount">{{ $likesCount }}</span>
            </button>

            {{-- REPORT BUTTON --}}
            <button 
                id="btnReport" 
                class="btn btn-action-kesaksian" 
                data-kesaksian-id="{{ $kesaksian->id_kesaksian }}"
            >
                <i class="bi bi-flag"></i>
                <span id="reportCount">{{ $reportsCount }}</span>
            </button>

            {{-- SHARE BUTTON --}}
            <button 
                id="btnShare" 
                class="btn btn-action-kesaksian" 
                data-kesaksian-id="{{ $kesaksian->id_kesaksian }}"
            >
                <i class="bi bi-share"></i>
                <span class="d-none d-md-inline">Bagikan</span>
            </button>
        @else
            @php
                $likesCount = $kesaksian->likes_count ?? 0;
                $reportsCount = $kesaksian->reports_count ?? 0;
            @endphp
            
            {{-- LIKE BUTTON (GUEST) --}}
            <button 
                class="btn btn-action-kesaksian" 
                data-auth-required="1"
            >
                <i class="bi bi-heart"></i>
                <span>{{ $likesCount }}</span>
            </button>

            {{-- REPORT BUTTON (GUEST) --}}
            <button 
                class="btn btn-action-kesaksian" 
                data-auth-required="1"
            >
                <i class="bi bi-flag"></i>
                <span>{{ $reportsCount }}</span>
            </button>

            {{-- SHARE BUTTON (GUEST) --}}
            <button 
                class="btn btn-action-kesaksian" 
                data-auth-required="1"
            >
                <i class="bi bi-share"></i>
                <span class="d-none d-md-inline">Bagikan</span>
            </button>
        @endauth
    </div>
</div>

<style>
    .btn-action-kesaksian {
        background: #fff;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        color: #2D3436;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-action-kesaksian:hover {
        background: #f8f9fa;
        border-color: #FFD93D;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    }

    .btn-action-kesaksian i {
        font-size: 1.1rem;
    }

    .btn-action-kesaksian[data-active="true"] {
        background: linear-gradient(135deg, rgba(255, 217, 61, 0.1) 0%, rgba(255, 160, 122, 0.1) 100%);
        border-color: #FFD93D;
    }

    @media (max-width: 576px) {
        .btn-action-kesaksian {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>
