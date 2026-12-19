@extends('layouts.admin')
@section('title', 'Create super admin')
@section('content')
{{-- TEMPORARY: first-admin sign-up. Remove this view, its routes and controller methods once the admin exists. --}}
<form method="post" action="{{ route('admin.register') }}" class="panel narrow">
    @csrf
    <h1>Create the super admin</h1>
    <label>Name <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"></label>
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
    <label>Password <input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
    <label>Confirm password <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
    @if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
    <button class="btn-main" type="submit">Create account</button>
    <p><a href="{{ route('login') }}">Back to sign in</a></p>
</form>
@endsection
