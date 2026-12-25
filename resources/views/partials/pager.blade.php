@if ($paginator->hasPages())
<nav class="pager" aria-label="Pages">
    @if ($paginator->previousPageUrl())<a class="btn line" href="{{ $paginator->previousPageUrl() }}">Previous</a>@endif
    <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
    @if ($paginator->nextPageUrl())<a class="btn line" href="{{ $paginator->nextPageUrl() }}">Next</a>@endif
</nav>
@endif
