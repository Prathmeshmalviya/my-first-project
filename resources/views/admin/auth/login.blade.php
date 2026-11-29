<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin sign in · G2G Tech Hub</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="admin-login-body">
<main class="admin-login-card">
    <a class="admin-brand admin-login-brand" href="{{ route('admin.login') }}">
        <img
            src="{{ asset('storage/' . config('branding.fallback_logo')) }}"
            alt="G2G Tech Hub logo"
            onerror="this.hidden = true; this.nextElementSibling.hidden = false;"
        >
        <span class="admin-brand-wordmark" hidden>G2G <span>Tech Hub</span></span>
    </a>
    <p class="admin-eyebrow">Goregaon to Global</p>
    <h1>Admin sign in</h1>
    <p class="admin-login-copy">Sign in with an administrator account to continue.</p>
    <form method="POST" action="{{ route('admin.login.store') }}" class="admin-login-form">
        @csrf
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        @error('email')<p class="admin-field-error">{{ $message }}</p>@enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        @error('password')<p class="admin-field-error">{{ $message }}</p>@enderror

        <button class="admin-primary-button" type="submit">Sign in</button>
    </form>
</main>
</body>
</html>
