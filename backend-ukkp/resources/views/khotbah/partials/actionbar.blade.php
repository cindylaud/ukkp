{{-- ACTION BAR FOR KHOTBAH --}}
<div class="action-bar mt-3">
    @auth
        @php
            $isLiked = auth()->user()->likeKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
            $isBookmarked = auth()->user()->bookmarkKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->exists();
            $doneRecord = auth()->user()->doneKhotbahs()->where('id_khotbah', $khotbah->id_khotbah)->orderBy('mulai', 'desc')->first();
            $isDone = (bool) $doneRecord;
        @endphp

        {{-- LIKE BUTTON --}}
        <button 
            type="button" 
            class="btn-action-khotbah" 
            data-action="like" 
            data-khotbah-id="{{ $khotbah->id_khotbah }}"
            data-active="{{ $isLiked ? 'true' : 'false' }}"
        >
            <i class="bi bi-heart{{ $isLiked ? '-fill text-danger' : '' }}"></i>
            <span>Suka</span>
        </button>

        {{-- BOOKMARK BUTTON --}}
        <button 
            type="button" 
            class="btn-action-khotbah" 
            data-action="bookmark" 
            data-khotbah-id="{{ $khotbah->id_khotbah }}"
            data-active="{{ $isBookmarked ? 'true' : 'false' }}"
        >
            <i class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }}"></i>
            <span>Simpan</span>
        </button>

        {{-- DONE BUTTON --}}
        <button 
            type="button" 
            class="btn-action-khotbah" 
            data-action="done" 
            data-khotbah-id="{{ $khotbah->id_khotbah }}"
            data-active="{{ $isDone ? 'true' : 'false' }}"
        >
            <i class="bi bi-check-circle{{ $isDone ? '-fill text-success' : '' }}"></i>
            <span>Selesai</span>
        </button>

        {{-- SHARE BUTTON --}}
        <button 
            type="button" 
            class="btn-action-khotbah" 
            id="shareBtn" 
            data-khotbah-id="{{ $khotbah->id_khotbah }}"
        >
            <i class="bi bi-share"></i>
            <span>Bagikan</span>
        </button>
    @else
        {{-- GUEST BUTTONS - ALL REQUIRE AUTH --}}
        <button 
            type="button" 
            class="btn-action-khotbah" 
            data-auth-required="1"
        >
            <i class="bi bi-heart"></i>
            <span>Suka</span>
        </button>

        <button 
            type="button" 
            class="btn-action-khotbah" 
            data-auth-required="1"
        >
            <i class="bi bi-bookmark"></i>
            <span>Simpan</span>
        </button>

        <button 
            type="button" 
            class="btn-action-khotbah" 
            data-auth-required="1"
        >
            <i class="bi bi-check-circle"></i>
            <span>Selesai</span>
        </button>

        <button 
            type="button" 
            class="btn-action-khotbah" 
            data-auth-required="1"
        >
            <i class="bi bi-share"></i>
            <span>Bagikan</span>
        </button>
    @endauth
</div>

<style>
    .action-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }

    .btn-action-khotbah {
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
        cursor: pointer;
    }

    .btn-action-khotbah:hover {
        background: #f8f9fa;
        border-color: #FFD93D;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    }

    .btn-action-khotbah i {
        font-size: 1.1rem;
    }

    .btn-action-khotbah[data-active="true"] {
        background: linear-gradient(135deg, rgba(255, 217, 61, 0.15) 0%, rgba(255, 160, 122, 0.15) 100%);
        border-color: #FFD93D;
    }

    @media (max-width: 576px) {
        .btn-action-khotbah {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .btn-action-khotbah span {
            display: none;
        }

        .btn-action-khotbah i {
            margin: 0;
        }
    }
</style>
