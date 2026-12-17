@extends('layouts.store')

@section('content')
<section class="hero">
    @if ($motifs = config("store.themes.{$theme}.motifs"))
        <div class="season" aria-hidden="true">
            @for ($i = 0; $i < 12; $i++)<span>{{ $motifs[$i % count($motifs)] }}</span>@endfor
        </div>
    @endif
    <div class="wrap hero-grid">
        <div>
            <p class="kicker">{{ __('store.greetings')[$theme] ?? __('store.kicker') }}</p>
            <h1>{{ __('store.headline') }}</h1>
            <p class="lead">{{ __('store.lead') }}</p>
            <div class="row hero-actions">
                <a class="btn-main" href="#apps">{{ __('store.browse') }}</a>
                <button type="button" class="btn-ghost" data-install-store hidden>{{ __('store.install_the_store') }}</button>
                <a class="btn-ghost" href="#how" data-hide-when-installable>{{ __('store.how_it_works') }}</a>
            </div>
            @if ($totalInstalls > 0)
                <p class="hero-stat"><strong>{{ number_format($totalInstalls) }}</strong> {{ __('store.installs_so_far') }}</p>
            @endif
        </div>
        <div class="hero-phone" aria-hidden="true">
            <div class="phone">
                <div class="phone-screen">
                    @foreach ($apps->take(8) as $a)
                        <span class="phone-app"><img src="{{ $a->iconUrl() }}" alt=""><small>{{ \Illuminate\Support\Str::limit($a->name, 12) }}</small></span>
                    @endforeach
                    <span class="phone-app"><img src="{{ asset('icons/store.svg') }}" alt=""><small>{{ config('store.short_name') }}</small></span>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="wrap" id="apps">
    <form class="store-tools" method="get" action="{{ route('store.index') }}#apps">
        <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('store.search') }}" aria-label="{{ __('store.search') }}">
        <div class="chips">
            <a href="{{ route('store.index', array_filter(['q' => $q])) }}#apps" class="chip {{ $category === '' ? 'on' : '' }}">{{ __('store.all') }}</a>
            @foreach ($categories as $c)
                <a href="{{ route('store.index', array_filter(['q' => $q, 'category' => $c])) }}#apps" class="chip {{ $category === $c ? 'on' : '' }}">{{ \App\Models\App::categoryLabel($c) }}</a>
            @endforeach
        </div>
    </form>

    <div class="app-cards">
        @forelse ($apps as $a)
            <article class="app-card" style="--c: {{ $a->color }}">
                <a class="app-card-hit" href="{{ route('apps.show', $a) }}" aria-label="{{ __('store.about', ['app' => $a->name]) }}"></a>
                <img src="{{ $a->iconUrl() }}" alt="" class="logo-md">
                <div class="app-card-body">
                    <h2>{{ $a->name }} @if ($a->created_at?->gt(now()->subDays(30)))<span class="badge">{{ __('store.new') }}</span>@endif</h2>
                    <p class="meta">{{ $a->categoryLabel($a->category) }} · {{ __('store.free') }}</p>
                    <p>{{ $a->tagline }}</p>
                    <p class="meta card-stats">
                        @if ($a->rating_count)
                            <span>★ {{ number_format($a->rating_avg, 1) }}</span>
                        @endif
                        <span>{{ __('store.card_installs', ['count' => $a->installsLabel()]) }}</span>
                    </p>
                </div>
                <a class="btn-open" href="{{ route('apps.show', $a) }}">{{ __('store.get') }}</a>
            </article>
        @empty
            <p class="meta">{{ $q || $category ? __('store.no_match') : __('store.no_apps') }}</p>
        @endforelse
    </div>
</main>

<section class="how" id="how">
    <div class="wrap">
        <h2>{{ __('store.how_it_works') }}</h2>
        <ol class="steps">
            <li><strong>{{ __('store.step1') }}</strong><span>{{ __('store.step1_text', ['store' => config('store.name')]) }}</span></li>
            <li><strong>{{ __('store.step2') }}</strong><span>{{ __('store.step2_text') }}</span></li>
            <li><strong>{{ __('store.step3') }}</strong><span>{{ __('store.step3_text') }}</span></li>
        </ol>
    </div>
</section>
@endsection
