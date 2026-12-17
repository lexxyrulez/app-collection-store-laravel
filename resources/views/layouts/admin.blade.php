<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') · {{ config('store.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/store.svg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}?v={{ filemtime(public_path('css/store.css')) }}">
</head>
<body class="admin">
<header class="store-top">
    <div class="wrap row">
        <a class="store-brand" href="{{ route('admin.apps.index') }}"><img src="{{ asset('icons/store.svg') }}" alt=""> Admin</a>
        @auth
        <nav class="row">
            <a href="{{ route('admin.apps.index') }}">Apps</a>
            <a href="{{ route('admin.reviews.index') }}">Reviews</a>
            <a href="{{ route('store.index') }}" target="_blank">View store ↗</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="linkish">Sign out</button></form>
        </nav>
        @endauth
    </div>
</header>
<main class="wrap admin-main">
    @if (session('status'))<p class="flash">{{ session('status') }}</p>@endif
    @yield('content')
</main>
</body>
</html>
