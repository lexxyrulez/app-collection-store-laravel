<!doctype html>
<html lang="{{ app()->getLocale() }}" data-season="{{ $theme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('store.name').' · '.__('store.meta_title'))</title>
    <meta name="description" content="@yield('description', __('store.meta_description'))">
    <meta name="theme-color" content="{{ config("store.themes.{$theme}.color") }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/store.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/store-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}?v={{ filemtime(public_path('css/store.css')) }}">
</head>
<body>
<div class="prefs-bar">
    <form class="wrap prefs" method="post" action="{{ route('preferences.update') }}" autocomplete="off" data-prefs>
        @csrf
        @method('PUT')
        <label><span>{{ __('store.language') }}</span>
            <select name="locale">
                @foreach (config('store.locales') as $code => $language)
                    <option value="{{ $code }}" lang="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $language }}</option>
                @endforeach
            </select>
        </label>
        <label><span>{{ __('store.theme') }}</span>
            <select name="theme">
                <option value="auto" @selected($themeChoice === 'auto')>{{ __('store.automatic', ['theme' => __('store.themes.'.$automaticTheme)]) }}</option>
                @foreach (__('store.themes') as $key => $label)
                    <option value="{{ $key }}" @selected($themeChoice === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <noscript><button type="submit">{{ __('store.save') }}</button></noscript>
    </form>
</div>
<header class="store-top">
    <div class="wrap row">
        <a class="store-brand" href="{{ route('store.index') }}">
            <img src="{{ asset('icons/store.svg') }}" alt=""> {{ config('store.name') }}
        </a>
        <nav class="row">
            <a href="{{ route('store.index') }}#apps">{{ __('store.nav_apps') }}</a>
            <a href="{{ route('store.index') }}#how">{{ __('store.how_it_works') }}</a>
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.apps.index') }}">Admin</a>
                @endif
            @endauth
            <button type="button" class="btn-install-store" data-install-store hidden>{{ __('store.install_store') }}</button>
        </nav>
    </div>
</header>

@yield('content')

<footer class="store-foot">
    <div class="wrap row">
        <span>© {{ date('Y') }} {{ config('store.name') }}. {{ __('store.made_in') }}</span>
    </div>
</footer>

<div class="ios-tip" data-ios-tip hidden>
    <p><strong>{{ __('store.ios_title') }}</strong> {{ __('store.ios_tip') }}</p>
    <button type="button" data-close-tip aria-label="{{ __('store.close') }}">×</button>
</div>

<script src="{{ asset('js/store.js') }}?v={{ filemtime(public_path('js/store.js')) }}" defer></script>
</body>
</html>
