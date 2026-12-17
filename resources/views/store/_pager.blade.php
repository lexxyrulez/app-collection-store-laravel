@if ($paginator->hasPages())
    <nav class="row pager">
        @if ($paginator->previousPageUrl())<a class="chip" href="{{ $paginator->previousPageUrl() }}">‹ {{ __('store.newer') }}</a>@endif
        @if ($paginator->nextPageUrl())<a class="chip" href="{{ $paginator->nextPageUrl() }}">{{ __('store.older') }} ›</a>@endif
    </nav>
@endif
