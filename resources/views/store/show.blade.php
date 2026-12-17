@extends('layouts.store')

@section('title', $app->name.' · '.config('store.name'))
@section('description', $app->tagline)

@section('content')
<section class="app-hero" style="--c: {{ $app->color }}">
    <div class="wrap">
        <a class="crumb" href="{{ route('store.index') }}">‹ {{ __('store.all_apps') }}</a>
        <div class="app-head">
            <img src="{{ $app->iconUrl() }}" alt="" class="logo-xl">
            <div class="app-head-text">
                <h1>{{ $app->name }}</h1>
                <p class="lead-sm">{{ $app->tagline }}</p>
                <div class="facts">
                    <div><strong>{{ $app->rating_count ? number_format($app->rating_avg, 1).' ★' : __('store.new') }}</strong><span>{{ $app->rating_count }} {{ trans_choice('store.reviews_label', $app->rating_count) }}</span></div>
                    <div><strong data-install-count>{{ $app->installsLabel() }}</strong><span>{{ __('store.installs') }}</span></div>
                    <div><strong>{{ $app->categoryLabel($app->category) }}</strong><span>{{ __('store.category') }}</span></div>
                    <div><strong>{{ __('store.free') }}</strong><span>{{ __('store.price') }}</span></div>
                </div>
            </div>
        </div>
        <div class="row app-actions">
            <a class="btn-main btn-big" href="{{ route('apps.install', $app) }}" data-install-app="{{ route('apps.install', $app) }}" data-url="{{ $app->url }}" data-opening="{{ __('store.opening') }}">{{ __('store.install') }}</a>
            <a class="btn-ghost" href="{{ $app->url }}" rel="noopener">{{ __('store.open_in_browser') }}</a>
        </div>
        <p class="hint">{{ __('store.install_hint') }}</p>
    </div>
</section>

<main class="wrap app-body">
    <section>
        <h2>{{ __('store.about_app') }}</h2>
        <div class="prose">{!! nl2br(e($app->description)) !!}</div>
        @if ($app->featureList())
            <h3>{{ __('store.what_it_does') }}</h3>
            <ul class="ticks">
                @foreach ($app->featureList() as $f)<li>{{ $f }}</li>@endforeach
            </ul>
        @endif
    </section>

    <section id="reviews">
        <h2>{{ __('store.ratings') }}</h2>
        <div class="rating-summary">
            <div class="rating-big">
                <strong>{{ $app->rating_count ? number_format($app->rating_avg, 1) : '–' }}</strong>
                @include('store._stars', ['rating' => $app->rating_avg])
                <span class="meta">{{ $app->rating_count }} {{ trans_choice('store.reviews_label', $app->rating_count) }}</span>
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
            <h3>{{ $alreadyReviewed ? __('store.update_review') : __('store.rate_app') }}</h3>
            <fieldset class="star-input">
                <legend class="sr-only">{{ __('store.your_rating') }}</legend>
                @for ($s = 5; $s >= 1; $s--)
                    <input type="radio" id="star{{ $s }}" name="rating" value="{{ $s }}" @checked(old('rating') == $s)>
                    <label for="star{{ $s }}" title="{{ trans_choice('store.stars', $s) }}"><span class="sr-only">{{ trans_choice('store.stars', $s) }}</span><span aria-hidden="true">★</span></label>
                @endfor
            </fieldset>
            <label>{{ __('store.your_name') }} <input name="name" value="{{ old('name') }}" maxlength="60" required></label>
            <label>{{ __('store.comment') }} <textarea name="comment" rows="3" maxlength="1000" placeholder="{{ __('store.comment_hint') }}">{{ old('comment') }}</textarea></label>
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            @if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
            <button class="btn-main" type="submit">{{ __('store.post_review') }}</button>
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
                <li class="meta">{{ __('store.no_reviews', ['app' => $app->name]) }}</li>
            @endforelse
        </ul>
        {{ $reviews->fragment('reviews')->links('store._pager') }}
    </section>
</main>
@endsection
