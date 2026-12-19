@extends('layouts.admin')
@section('title', 'Sign in')
@section('content')
<form method="post" action="{{ route('login') }}" class="panel narrow">
    @csrf
    <h1>Super admin sign in</h1>
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
    <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
    <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
    @if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
    <button class="btn-main" type="submit">Sign in</button>
    @if ($canRegisterAdmin ?? false)<p><a href="{{ route('admin.register') }}">No admin yet? Create the super admin account</a></p>@endif
</form>
@endsection
