@extends('layouts.store')

@section('title', $app->name.' · '.config('store.name'))
@section('description', $app->tagline)

@section('content')
<section class="app-hero" style="--c: {{ $app->color }}">
    <div class="wrap">
        <a class="crumb" href="{{ route('store.index') }}">‹ All apps</a>
        <div class="app-head">
            <img src="{{ $app->iconUrl() }}" alt="" class="logo-xl">
            <div class="app-head-text">
                <h1>{{ $app->name }}</h1>
                <p class="lead-sm">{{ $app->tagline }}</p>
                <div class="facts">
                    <div><strong>{{ $app->rating_count ? number_format($app->rating_avg, 1).' ★' : 'New' }}</strong><span>{{ $app->rating_count }} {{ \Illuminate\Support\Str::plural('review', $app->rating_count) }}</span></div>
                    <div><strong data-install-count>{{ $app->installsLabel() }}</strong><span>Installs</span></div>
                    <div><strong>{{ $app->category }}</strong><span>Category</span></div>
                    <div><strong>Free</strong><span>Price</span></div>
                </div>
            </div>
        </div>
        <div class="row app-actions">
            <a class="btn-main btn-big" href="{{ route('apps.install', $app) }}" data-install-app="{{ route('apps.install', $app) }}" data-url="{{ $app->url }}">Install</a>
            <a class="btn-ghost" href="{{ $app->url }}" rel="noopener">Open in browser</a>
        </div>
        <p class="hint">Install opens the app. Your phone then offers <em>Install app</em> or <em>Add to Home Screen</em>. On iPhone, tap Share, then <em>Add to Home Screen</em>.</p>
    </div>
</section>

<main class="wrap app-body">
    <section>
        <h2>About this app</h2>
        <div class="prose">{!! nl2br(e($app->description)) !!}</div>
        @if ($app->featureList())
            <h3>What it does</h3>
            <ul class="ticks">
                @foreach ($app->featureList() as $f)<li>{{ $f }}</li>@endforeach
            </ul>
        @endif
    </section>

    <section id="reviews">
        <h2>Ratings and reviews</h2>
        <div class="rating-summary">
            <div class="rating-big">
                <strong>{{ $app->rating_count ? number_format($app->rating_avg, 1) : '–' }}</strong>
                @include('store._stars', ['rating' => $app->rating_avg])
                <span class="meta">{{ $app->rating_count }} {{ \Illuminate\Support\Str::plural('review', $app->rating_count) }}</span>
            </div>
            <ul class="rating-bars">
                @for ($s = 5; $s >= 1; $s--)
                    @php($n = $breakdown[$s] ?? 0)
                    <li><span>{{ $s }}</span><span class="track"><span style="width: {{ $app->rating_count ? round($n / $app->rating_count * 100) : 0 }}%"></span></span></li>
                @endfor
            </ul>
        </div>

        @if (session('status'))<p class="flash">{{ session('status') }}</p>@endif

        <form class="review-form" method="post" action="{{ route('apps.review', $app) }}">
            @csrf
            <h3>{{ $alreadyReviewed ? 'Update your review' : 'Rate this app' }}</h3>
            <fieldset class="star-input">
                <legend class="sr-only">Your rating</legend>
                @for ($s = 5; $s >= 1; $s--)
                    <input type="radio" id="star{{ $s }}" name="rating" value="{{ $s }}" @checked(old('rating') == $s)>
                    <label for="star{{ $s }}" title="{{ $s }} {{ \Illuminate\Support\Str::plural('star', $s) }}">★</label>
                @endfor
            </fieldset>
            <label>Your name <input name="name" value="{{ old('name') }}" maxlength="60" required></label>
            <label>Comment (optional) <textarea name="comment" rows="3" maxlength="1000" placeholder="What did you like? What could be better?">{{ old('comment') }}</textarea></label>
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            @if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
            <button class="btn-main" type="submit">Post review</button>
        </form>

        <ul class="reviews">
            @forelse ($reviews as $r)
                <li>
                    <div class="row review-head">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($r->name, 0, 1)) }}</span>
                        <strong>{{ $r->name }}</strong>
                        @include('store._stars', ['rating' => $r->rating])
                        <span class="meta">{{ $r->created_at->diffForHumans() }}</span>
                    </div>
                    @if ($r->comment)<p>{{ $r->comment }}</p>@endif
                </li>
            @empty
                <li class="meta">No reviews yet. Be the first to rate {{ $app->name }}.</li>
            @endforelse
        </ul>
        {{ $reviews->fragment('reviews')->links('store._pager') }}
    </section>
</main>
@endsection
