<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('store.name').' · Apps for every day in Tanzania')</title>
    <meta name="description" content="@yield('description', 'Free everyday apps for Tanzania. Open in your browser and install on your phone in one tap.')">
    <meta name="theme-color" content="#0b5d3b">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/store.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/store-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}?v={{ filemtime(public_path('css/store.css')) }}">
</head>
<body>
<header class="store-top">
    <div class="wrap row">
        <a class="store-brand" href="{{ route('store.index') }}">
            <img src="{{ asset('icons/store.svg') }}" alt=""> {{ config('store.name') }}
        </a>
        <nav class="row">
            <a href="{{ route('store.index') }}#apps">Apps</a>
            <a href="{{ route('store.index') }}#how">How it works</a>
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.apps.index') }}">Admin</a>
                @endif
            @endauth
            <button type="button" class="btn-install-store" data-install-store hidden>Install store</button>
        </nav>
    </div>
</header>

@yield('content')

<footer class="store-foot">
    <div class="wrap row">
        <span>© {{ date('Y') }} {{ config('store.name') }}. Made in Tanzania.</span>
    </div>
</footer>

<div class="ios-tip" data-ios-tip hidden>
    <p><strong>Install on iPhone:</strong> tap the Share button in Safari, then <em>Add to Home Screen</em>.</p>
    <button type="button" data-close-tip aria-label="Close">×</button>
</div>

<script src="{{ asset('js/store.js') }}?v={{ filemtime(public_path('js/store.js')) }}" defer></script>
</body>
</html>
