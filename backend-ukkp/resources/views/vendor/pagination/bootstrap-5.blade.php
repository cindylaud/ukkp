@if ($paginator->hasPages())
<nav class="d-flex justify-content-center justify-content-sm-between">

    {{-- ================= MOBILE ================= --}}
    <div class="d-flex justify-content-between flex-fill d-sm-none">
        <ul class="pagination mb-0">

            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">Sebelumnya</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        Sebelumnya
                    </a>
                </li>
            @endif

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        Berikutnya
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Berikutnya</span>
                </li>
            @endif

        </ul>
    </div>

    {{-- ================= DESKTOP ================= --}}
    <div class="d-none d-sm-flex align-items-center justify-content-between flex-fill">

        {{-- Info --}}
        <div>
            <p class="small text-muted mb-0">
                Menampilkan
                <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
                –
                <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
                dari
                <span class="fw-semibold">{{ $paginator->total() }}</span>
                data
            </p>
        </div>

        {{-- Pagination --}}
        <div>
            <ul class="pagination mb-0">

                {{-- Sebelumnya --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">Sebelumnya</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                            Sebelumnya
                        </a>
                    </li>
                @endif

                {{-- Angka --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled">
                            <span class="page-link">{{ $element }}</span>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Berikutnya --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                            Berikutnya
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">Berikutnya</span>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</nav>
@endif
