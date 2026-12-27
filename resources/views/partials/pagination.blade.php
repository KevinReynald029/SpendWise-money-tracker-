@if ($paginator->hasPages())
    <nav class="page-nav" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span></span>
        @else
            <a class="btn btn-outline-secondary" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif
        <p>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>
        @if ($paginator->hasMorePages())
            <a class="btn btn-outline-secondary" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
