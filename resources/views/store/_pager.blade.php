@if ($paginator->hasPages())
    <nav class="row pager">
        @if ($paginator->previousPageUrl())<a class="chip" href="{{ $paginator->previousPageUrl() }}">‹ Newer</a>@endif
        @if ($paginator->nextPageUrl())<a class="chip" href="{{ $paginator->nextPageUrl() }}">Older ›</a>@endif
    </nav>
@endif
