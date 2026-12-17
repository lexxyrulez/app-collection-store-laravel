@extends('layouts.store')

@section('content')
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <p class="kicker">Programu za kila siku · Apps for every day</p>
            <h1>Useful apps for Tanzania, free and ready on any phone.</h1>
            <p class="lead">Open an app straight from your browser and install it on your home screen in one tap. No Play Store, no big downloads, works on cheap phones too.</p>
            <div class="row hero-actions">
                <a class="btn-main" href="#apps">Browse apps</a>
                <button type="button" class="btn-ghost" data-install-store hidden>Install the store</button>
                <a class="btn-ghost" href="#how" data-hide-when-installable>How it works</a>
            </div>
            @if ($totalInstalls > 0)
                <p class="hero-stat"><strong>{{ number_format($totalInstalls) }}</strong> installs so far</p>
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
        <input type="search" name="q" value="{{ $q }}" placeholder="Search apps" aria-label="Search apps">
        <div class="chips">
            <a href="{{ route('store.index', array_filter(['q' => $q])) }}#apps" class="chip {{ $category === '' ? 'on' : '' }}">All</a>
            @foreach ($categories as $c)
                <a href="{{ route('store.index', array_filter(['q' => $q, 'category' => $c])) }}#apps" class="chip {{ $category === $c ? 'on' : '' }}">{{ $c }}</a>
            @endforeach
        </div>
    </form>

    <div class="app-cards">
        @forelse ($apps as $a)
            <article class="app-card" style="--c: {{ $a->color }}">
                <a class="app-card-hit" href="{{ route('apps.show', $a) }}" aria-label="About {{ $a->name }}"></a>
                <img src="{{ $a->iconUrl() }}" alt="" class="logo-md">
                <div class="app-card-body">
                    <h2>{{ $a->name }} @if ($a->created_at?->gt(now()->subDays(30)))<span class="badge">New</span>@endif</h2>
                    <p class="meta">{{ $a->category }} · Free</p>
                    <p>{{ $a->tagline }}</p>
                    <p class="meta card-stats">
                        @if ($a->rating_count)
                            <span>★ {{ number_format($a->rating_avg, 1) }}</span>
                        @endif
                        <span>{{ $a->installsLabel() }} installs</span>
                    </p>
                </div>
                <a class="btn-open" href="{{ route('apps.show', $a) }}">Get</a>
            </article>
        @empty
            <p class="meta">{{ $q || $category ? 'No apps match that search yet.' : 'No apps yet. New apps are on their way.' }}</p>
        @endforelse
    </div>
</main>

<section class="how" id="how">
    <div class="wrap">
        <h2>How it works</h2>
        <ol class="steps">
            <li><strong>Pick an app</strong><span>Browse {{ config('store.name') }} and open any app. It runs right away in your browser.</span></li>
            <li><strong>Tap Install</strong><span>The app gets its own icon on your home screen and opens like any other app.</span></li>
            <li><strong>Rate it</strong><span>Leave stars and a comment so others know which apps are worth trying.</span></li>
        </ol>
    </div>
</section>
@endsection
